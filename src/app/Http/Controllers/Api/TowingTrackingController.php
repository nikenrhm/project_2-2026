<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TowingDriver;
use App\Models\TowingRequest;
use App\Models\TowingTrackingLocation;
use Illuminate\Http\Request;

class TowingTrackingController extends Controller
{
    /**
     * Driver mengirim koordinat GPS.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'towing_request_id' => [
                'required',
                'integer',
                'exists:towing_requests,id',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'accuracy' => [
                'nullable',
                'numeric',
                'min:0',
                'max:10000',
            ],

            'speed' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'heading' => [
                'nullable',
                'numeric',
                'between:0,360',
            ],
        ]);

        // Cari profil Driver berdasarkan akun login
        $driver = TowingDriver::where(
            'user_id',
            $request->user()->id
        )->firstOrFail();

        // Pastikan request memang milik Driver ini
        // dan perjalanan sedang berlangsung
        $towingRequest = TowingRequest::where(
            'id',
            $validated['towing_request_id']
        )
            ->where('towing_driver_id', $driver->id)
            ->where('status', 'on_the_way')
            ->firstOrFail();

        // Simpan koordinat GPS
        $location = TowingTrackingLocation::create([
            'towing_request_id' => $towingRequest->id,
            'towing_driver_id' => $driver->id,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'accuracy' => $validated['accuracy'] ?? null,
            'speed' => $validated['speed'] ?? null,
            'heading' => $validated['heading'] ?? null,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lokasi Driver berhasil diperbarui.',
            'data' => [
                'tracking_id' => $location->id,
                'towing_request_id' => $towingRequest->id,
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'recorded_at' => $location->recorded_at,
            ],
        ]);
    }

    /**
     * Customer mengambil lokasi terbaru Driver.
     */
    public function show(
        Request $request,
        TowingRequest $towingRequest
    ) {
        // Pastikan request adalah milik Customer login.
        // Gunakan 404 agar ID request milik orang lain
        // tidak dapat digunakan untuk melihat data tracking.
        abort_unless(
            (int) $towingRequest->user_id ===
            (int) $request->user()->id,
            404
        );

        $towingRequest->load('towingDriver');

        $location = $towingRequest
            ->trackingLocations()
            ->latest('recorded_at')
            ->first();

        $driver = $towingRequest->towingDriver;

        return response()->json([
            'success' => true,
            'message' => 'Data tracking berhasil diambil.',
            'data' => [
                'request_id' => $towingRequest->id,

                'status' => $towingRequest->status,

                'driver' => $driver ? [
                    'name' => $driver->name,
                    'phone' => $driver->phone,
                    'vehicle_number' => $driver->vehicle_number,
                    'vehicle_type' => $driver->vehicle_type,
                ] : null,

                'location' => $location ? [
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                    'accuracy' => $location->accuracy,
                    'speed' => $location->speed,
                    'heading' => $location->heading,
                    'recorded_at' => $location->recorded_at,
                ] : null,
            ],
        ]);
    }
}
