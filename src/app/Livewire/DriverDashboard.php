<?php

namespace App\Livewire;

use App\Models\TowingDriver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DriverDashboard extends Component
{
    public int $driverId;

    public function mount(): void
    {
        $user = Auth::user();

        abort_unless($user && $user->hasRole('driver'), 403);

        $driver = TowingDriver::where('user_id', $user->id)
            ->firstOrFail();

        $this->driverId = $driver->id;
    }

    public function updateStatus(int $requestId, string $newStatus): void
    {
        $driver = TowingDriver::where('id', $this->driverId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $transitions = [
            'assigned' => 'on_the_way',
            'on_the_way' => 'arrived',
            'arrived' => 'completed',
        ];

        $request = $driver->towingRequests()
            ->where('id', $requestId)
            ->firstOrFail();

        if (
            !isset($transitions[$request->status]) ||
            $transitions[$request->status] !== $newStatus
        ) {
            session()->flash('error', 'Perubahan status tidak diizinkan.');
            return;
        }

        DB::transaction(function () use ($request, $driver, $newStatus) {

            $request->update([
                'status' => $newStatus,
            ]);

            if ($newStatus === 'completed') {

                $hasActiveTasks = $driver->towingRequests()
                    ->whereIn('status', [
                        'assigned',
                        'on_the_way',
                        'arrived',
                    ])
                    ->exists();

                $driver->update([
                    'status' => $hasActiveTasks ? 'busy' : 'available',
                ]);

            } else {

                $driver->update([
                    'status' => 'busy',
                ]);

            }
        });

        session()->flash(
            'success',
            'Status tugas berhasil diperbarui.'
        );
    }

    public function render()
    {
        $driver = TowingDriver::where('id', $this->driverId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $activeRequests = $driver->towingRequests()
            ->with(['car', 'towingService'])
            ->whereIn('status', [
                'assigned',
                'on_the_way',
                'arrived',
            ])
            ->latest()
            ->get();

        $completedCount = $driver->towingRequests()
            ->where('status', 'completed')
            ->count();

        $totalCount = $driver->towingRequests()->count();

        return view('livewire.driver-dashboard', [
            'driver' => $driver,
            'activeRequests' => $activeRequests,
            'completedCount' => $completedCount,
            'totalCount' => $totalCount,
        ]);
    }
}
