<?php

namespace App\Livewire;

use App\Models\TowingRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CustomerTowing extends Component
{
    public function mount(): void
    {
        $user = Auth::user();

        abort_unless($user, 403);

        // Driver tidak boleh mengakses halaman Customer
        abort_if($user->hasRole('driver'), 403);
    }

    public function render()
    {
        // Ambil hanya pesanan milik Customer yang login
        $towingRequests = TowingRequest::query()
            ->where('user_id', Auth::id())
            ->with([
                'car',
                'towingService',
                'towingDriver',
            ])
            ->latest()
            ->get();

        // Ambil lokasi GPS terbaru setiap pesanan
        $towingRequests->each(function ($request) {

            $latestLocation = $request
                ->trackingLocations()
                ->latest('recorded_at')
                ->first();

            $request->setAttribute(
                'latest_tracking_location',
                $latestLocation
            );

        });

        return view('livewire.customer-towing', [
            'towingRequests' => $towingRequests,
        ])->layout('components.layouts.app');
    }
}
