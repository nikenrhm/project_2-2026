<?php

namespace App\Filament\Driver\Pages;

use App\Models\TowingDriver;
use Filament\Pages\Page;

class TowingHistory extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Riwayat Tugas';

    protected static ?string $navigationGroup = 'Driver Management';

    protected static ?string $title = 'Riwayat Tugas Saya';

    protected static ?string $slug = 'towing-history';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.driver.pages.towing-history';

    protected function getViewData(): array
    {
        $driver = TowingDriver::where(
            'user_id',
            auth()->id()
        )->firstOrFail();

        $tasks = $driver->towingRequests()
            ->with(['car', 'towingService'])
            ->where('status', 'completed')
            ->latest('updated_at')
            ->get();

        return [
            'driver' => $driver,
            'tasks' => $tasks,
            'totalCompleted' => $tasks->count(),
        ];
    }
}
