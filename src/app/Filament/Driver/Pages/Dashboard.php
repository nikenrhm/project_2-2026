<?php

namespace App\Filament\Driver\Pages;

use App\Models\TowingDriver;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Dashboard Driver';

    protected static string $view = 'filament.driver.pages.dashboard';

    protected function getViewData(): array
    {
        $driver = TowingDriver::where(
            'user_id',
            auth()->id()
        )->firstOrFail();

        $requests = $driver->towingRequests()
            ->with(['car', 'towingService'])
            ->latest()
            ->get();

        $activeRequests = $requests->whereIn('status', [
            'assigned',
            'on_the_way',
            'arrived',
        ]);

        return [
            'driver' => $driver,

            'activeRequests' => $activeRequests,

            'completedCount' => $requests
                ->where('status', 'completed')
                ->count(),

            'totalCount' => $requests->count(),
        ];
    }
}
