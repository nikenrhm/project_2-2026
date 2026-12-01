<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

use App\Livewire\HomePage;
use App\Livewire\NewCarsPage;
use App\Livewire\UsedCarsPage;
use App\Livewire\CarDetailPage;
use App\Livewire\SpecialRequestPage;
use App\Livewire\SellYourCarPage;
use App\Livewire\ServiceCenterPage;
use App\Livewire\RoadAssistance;
use App\Livewire\CustomerTowing;
use App\Livewire\CarComparison;
use App\Livewire\NegotiationPage;


use App\Models\User;
use App\Models\ServiceAppointment;
use App\Models\SpecialRequest;
use App\Models\SellCarRequest;
use App\Models\TowingRequest;
use App\Models\TowingService;


/*
|--------------------------------------------------------------------------
| Livewire Asset Handling
|--------------------------------------------------------------------------
*/

Livewire::setUpdateRoute(function ($handle) {

    return Route::post(
        config('app.asset_prefix') . '/livewire/update',
        $handle
    );

});

Livewire::setScriptRoute(function ($handle) {

    return Route::get(
        config('app.asset_prefix') . '/livewire/livewire.js',
        $handle
    );

});


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');


    Route::post('/login', function (Request $request) {

        $credentials = $request->validate([

            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
            ],

        ]);

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            return back()
                ->withErrors([
                    'email' => 'Email atau password salah',
                ])
                ->onlyInput('email');

        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Driver langsung masuk Dashboard Driver
        if ($user->hasRole('driver')) {
            return redirect()->route('driver.dashboard');
        }

        // Customer dan pengguna lainnya
        return redirect()->intended(route('home'));

    })->name('login.store');


    Route::get('/register', function () {

        return view('auth.register');

    })->name('register');


    Route::post('/register', function (Request $request) {

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
            ],

            'email' => [
                'required',
                'email',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                'min:8',
            ],

        ]);

        $user = User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make(
                $validated['password']
            ),

        ]);

        Auth::login($user);

        return redirect()->route('home');

    })->name('register.store');

});


/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('home');

})
    ->middleware('auth')
    ->name('logout');



/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class)
    ->name('home');

Route::get('/cars/new', NewCarsPage::class)
    ->name('cars.new');

Route::get('/cars/used', UsedCarsPage::class)
    ->name('cars.used');

Route::get('/cars/{slug}', CarDetailPage::class)
    ->name('cars.show');

Route::get('/special-request', SpecialRequestPage::class)
    ->name('special-request');

Route::get('/sell-your-car', SellYourCarPage::class)
    ->name('sell-your-car');

Route::get('/service-center', ServiceCenterPage::class)
    ->name('service-center');

Route::get('/road-assistance', RoadAssistance::class)
    ->middleware('auth')
    ->name('road-assistance');

Route::view('/contact', 'livewire.contact')
    ->name('contact');


/*
|--------------------------------------------------------------------------
| Protected Submission
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
     // CUSTOMER TOWING TRACKING
    Route::get('/my-towing', CustomerTowing::class) 
        ->name('customer.towing');
    /*
    |--------------------------------------------------------------------------
    | Service Center
    |--------------------------------------------------------------------------
    */

    Route::post('/service-center', function (Request $request) {

        $validated = $request->validate([

            'service_type_id' => 'required|exists:service_types,id',

            'full_name' => 'required|string',

            'email' => 'nullable|email',

            'phone' => 'nullable',

            'brand' => 'nullable',

            'appointment_date' => 'nullable|date',

            'notes' => 'nullable',

        ]);

        ServiceAppointment::create([

            'service_type_id' => $validated['service_type_id'],

            'full_name' => $validated['full_name'],

            'email' => $validated['email']
                ?? $request->user()->email,

            'phone' => $validated['phone'] ?? null,

            'brand' => $validated['brand'] ?? null,

            'appointment_date' => $validated['appointment_date'] ?? null,

            'notes' => $validated['notes'] ?? null,

            'status' => 'pending',

        ]);

        return back()->with(
            'success',
            'Booking service berhasil dikirim'
        );

    })->name('service-center.store');


    /*
    |--------------------------------------------------------------------------
    | Special Request
    |--------------------------------------------------------------------------
    */

    Route::post('/special-request', function (Request $request) {

        $validated = $request->validate([

            'full_name' => 'required|string',

            'email' => 'nullable|email',

            'phone' => 'nullable',

            'brand' => 'nullable',

            'model' => 'nullable',

            'year' => 'nullable',

            'budget' => 'nullable',

            'description' => 'nullable',

        ]);

        SpecialRequest::create([

            'full_name' => $validated['full_name'],

            'email' => $validated['email']
                ?? $request->user()->email,

            'phone' => $validated['phone'] ?? null,

            'brand' => $validated['brand'] ?? null,

            'model' => $validated['model'] ?? null,

            'year' => $validated['year'] ?? null,

            'budget' => $validated['budget'] ?? null,

            'description' => $validated['description'] ?? null,

            'status' => 'pending',

        ]);

        return back()->with(
            'success',
            'Special request berhasil dikirim'
        );

    })->name('special-request.store');


    /*
    |--------------------------------------------------------------------------
    | Sell Your Car
    |--------------------------------------------------------------------------
    */

    Route::post('/sell-your-car', function (Request $request) {

        $validated = $request->validate([

            'full_name' => 'required|string',

            'email' => 'nullable|email',

            'phone' => 'nullable',

            'brand' => 'nullable',

            'model' => 'nullable',

            'year' => 'nullable',

            'mileage' => 'nullable',

            'expected_price' => 'nullable',

            'description' => 'nullable',

            'photos' => 'nullable|array',

            'photos.*' => 'image|max:10240',

        ]);

        $photos = [];

        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $photos[] = $photo->store(
                    'sell-car',
                    'public'
                );

            }

        }

        SellCarRequest::create([

            'full_name' => $validated['full_name'],

            'email' => $validated['email']
                ?? $request->user()->email,

            'phone' => $validated['phone'] ?? null,

            'brand' => $validated['brand'] ?? null,

            'model' => $validated['model'] ?? null,

            'year' => $validated['year'] ?? null,

            'mileage' => $validated['mileage'] ?? null,

            'expected_price' => $validated['expected_price'] ?? null,

            'photos' => $photos,

            'description' => $validated['description'] ?? null,

            'status' => 'pending',

        ]);

        return back()->with(
            'success',
            'Data mobil berhasil dikirim'
        );

    })->name('sell-your-car.store');


    /*
    |--------------------------------------------------------------------------
    | Road Assistance / Towing
    |--------------------------------------------------------------------------
    */

    Route::post('/road-assistance', function (Request $request) {

        $validated = $request->validate([

            'customer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:50',
            ],

            'car_id' => [
                'nullable',
                'exists:cars,id',
            ],

            'towing_service_id' => [
                'required',
                'exists:towing_services,id',
            ],

            'location' => [
                'required',
                'string',
            ],

            'destination' => [
                'nullable',
                'string',
            ],

            'description' => [
                'nullable',
                'string',
            ],

        ]);

        // Ambil layanan towing yang dipilih
        $service = TowingService::query()
            ->whereKey($validated['towing_service_id'])
            ->where('status', 'active')
            ->firstOrFail();

        // Pastikan layanan mempunyai nama
        if (blank($service->name)) {

            return back()
                ->withErrors([
                    'towing_service_id' =>
                        'Layanan towing belum memiliki nama. Silakan hubungi admin.',
                ])
                ->withInput();

        }

        // Simpan pengajuan towing
        TowingRequest::create([

            'user_id' => $request->user()->id,

            'customer_name' => trim($validated['customer_name']),

            'phone' => trim($validated['phone']),

            'car_id' => $validated['car_id'] ?? null,

            'towing_service_id' => $service->id,

            'service_type' => $service->name,

            'location' => $validated['location'],

            'destination' => $validated['destination'] ?? null,

            'description' => $validated['description'] ?? null,

            'status' => 'pending',

            'price' => $service->price,

        ]);

        return back()->with(
            'success',
            'Request towing berhasil dikirim. Tim kami akan segera menghubungi Anda.'
        );

    })->name('road-assistance.store');


    /*
    |--------------------------------------------------------------------------
    | Car Comparison
    |--------------------------------------------------------------------------
    */

    Route::get('/compare', CarComparison::class)
        ->name('car.compare');


    /*
    |--------------------------------------------------------------------------
    | Negotiation
    |--------------------------------------------------------------------------
    */

    Route::get('/negotiation', function () {

        return view('pages.negotiation');

    })->name('negotiation');

});
