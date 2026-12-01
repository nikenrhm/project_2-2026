<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarApiController;
use App\Http\Controllers\Api\RequestApiController;
use App\Http\Controllers\Api\TowingTrackingController;
use Illuminate\Support\Facades\Route;

// ========================================
// PUBLIC API
// ========================================

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Dream Culture aktif.',
    ]);
});

Route::get('/cars', [CarApiController::class, 'index']);

Route::get('/cars/{slug}', [CarApiController::class, 'show']);

Route::get('/service-types', [RequestApiController::class, 'serviceTypes']);

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);


// ========================================
// AUTHENTICATED API
// ========================================

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);


    // Service Requests
    Route::post(
        '/service-appointments',
        [RequestApiController::class, 'storeServiceAppointment']
    );

    Route::post(
        '/special-requests',
        [RequestApiController::class, 'storeSpecialRequest']
    );

    Route::post(
        '/sell-car-requests',
        [RequestApiController::class, 'storeSellCarRequest']
    );


    // ====================================
    // DRIVER GPS TRACKING
    // ====================================

    Route::post(
        '/driver/tracking',
        [TowingTrackingController::class, 'store']
    )->middleware('throttle:120,1');


    // ====================================
    // CUSTOMER LIVE TRACKING
    // ====================================

    Route::get(
        '/customer/towing/{towingRequest}/tracking',
        [TowingTrackingController::class, 'show']
    )
        ->whereNumber('towingRequest')
        ->middleware('throttle:120,1');

});
