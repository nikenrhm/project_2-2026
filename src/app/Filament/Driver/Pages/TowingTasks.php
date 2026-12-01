<?php

namespace App\Filament\Driver\Pages;

use App\Models\TowingDriver;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class TowingTasks extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Tugas Towing';

    protected static ?string $navigationGroup = 'Driver Management';

    protected static ?string $title = 'Tugas Towing Saya';

    protected static ?string $slug = 'towing-tasks';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.driver.pages.towing-tasks';

    protected function getViewData(): array
    {
        $driver = TowingDriver::where(
            'user_id',
            auth()->id()
        )->firstOrFail();

        $tasks = $driver->towingRequests()
            ->with(['car', 'towingService'])
            ->whereIn('status', [
                'assigned',
                'on_the_way',
                'arrived',
            ])
            ->latest()
            ->get();

        return [
            'driver' => $driver,
            'tasks' => $tasks,
        ];
    }

    public function updateStatus(
        int $requestId,
        string $newStatus
    ): bool {

        $driver = TowingDriver::where(
            'user_id',
            auth()->id() 
        )->first();

        if (!$driver) {
            Notification::make()
                ->title('Profil Driver tidak ditemukan')
                ->danger()
                ->send();

            return false;
        }

        $transitions = [
            'assigned' => 'on_the_way',
            'on_the_way' => 'arrived',
            'arrived' => 'completed',
        ];

        $messages = [
            'on_the_way' => 'Perjalanan menuju lokasi dimulai.',
            'arrived' => 'Anda telah tiba di lokasi Customer.',
            'completed' => 'Tugas towing berhasil diselesaikan.',
        ];

        if (!isset($messages[$newStatus])) {
            Notification::make()
                ->title('Status tujuan tidak valid')
                ->danger()
                ->send();

            return false;
        }

        try {
            $result = DB::transaction(function () use (
                $driver,
                $requestId,
                $newStatus,
                $transitions
            ) {

                $request = $driver->towingRequests()
                    ->whereKey($requestId)
                    ->lockForUpdate()
                    ->first();

                if (!$request) {
                    return false;
                }

                if (
                    !isset($transitions[$request->status]) ||
                    $transitions[$request->status] !== $newStatus
                ) {
                    return false;
                }

                $request->status = $newStatus;

                if (!$request->save()) {
                    return false;
                }

                $request->refresh();

                if ($request->status !== $newStatus) {
                    return false;
                }

                $hasActiveTasks = $driver->towingRequests()
                    ->whereIn('status', [
                        'assigned',
                        'on_the_way',
                        'arrived',
                    ])
                    ->exists();

                $driver->update([
                    'status' => $hasActiveTasks
                        ? 'busy'
                        : 'available',
                ]);

                return true;
            });

        } catch (\Throwable $error) {

            report($error);

            Notification::make()
                ->title('Terjadi kesalahan')
                ->body('Status pesanan gagal diperbarui. Silakan coba kembali.')
                ->danger()
                ->send();

            return false;
        }

        if (!$result) {
            Notification::make()
                ->title('Status gagal diperbarui')
                ->body('Pesanan tidak ditemukan atau perubahan status tidak valid.')
                ->danger()
                ->send();

            return false;
        }

        Notification::make()
            ->title('Status Tugas Diperbarui')
            ->body($messages[$newStatus])
            ->success()
            ->send();

        return true;
    }
}
