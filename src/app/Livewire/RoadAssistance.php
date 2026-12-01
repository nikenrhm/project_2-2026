<?php

namespace App\Livewire;

use App\Models\TowingService;
use App\Models\TowingRequest;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class RoadAssistance extends Component
{
    public $customer_name = '';

    public $phone = '';

    public $vehicle_name = '';

    public $towing_service_id = '';

    public $location = '';

    public $destination = '';

    public $description = '';

    protected $rules = [
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:50',
        'vehicle_name' => 'required|string|max:255',
        'towing_service_id' => 'required|exists:towing_services,id',
        'location' => 'required|string',
        'destination' => 'nullable|string',
        'description' => 'nullable|string',
    ];

    public function submit(): void
    {
        if (!Auth::check()) {
            $this->redirectRoute('login');
            return;
        }

        $validated = $this->validate();

        $service = TowingService::findOrFail(
            $validated['towing_service_id']
        );

        TowingRequest::create([

            'user_id' => Auth::id(),

            'customer_name' => trim($validated['customer_name']),

            'phone' => trim($validated['phone']),

            'vehicle_name' => trim($validated['vehicle_name']),

            'car_id' => null,

            'towing_service_id' => $service->id,

            'service_type' => $service->name,

            'location' => $validated['location'],

            'destination' => $validated['destination'] ?? null,

            'description' => $validated['description'] ?? null,

            'status' => 'pending',

            'price' => $service->price,

        ]);

        session()->flash(
            'success',
            'Request towing berhasil dikirim. Tim kami akan segera menghubungi Anda.'
        );

        $this->reset([
            'customer_name',
            'phone',
            'vehicle_name',
            'towing_service_id',
            'location',
            'destination',
            'description',
        ]);
    }

    public function render()
    {
        return view('livewire.road-assistance', [
            'services' => TowingService::where('status', 'active')->get(),
        ]);
    }
}