
<div class="min-h-screen bg-gray-100 py-8">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            <div>
                <p class="text-sm text-gray-500">
                    DRIVER MANAGEMENT SYSTEM
                </p>

                <h1 class="text-3xl font-bold text-gray-900 mt-1">
                    Dashboard Driver
                </h1>

                <p class="text-gray-500 mt-2">
                    Selamat datang, {{ $driver->name }}!
                </p>
            </div>

            <div class="bg-white rounded-xl px-5 py-3 shadow-sm border">
                <p class="text-xs text-gray-500">Status Driver</p>

                <p class="font-semibold mt-1
                    {{ $driver->status === 'available' ? 'text-green-600' : '' }}
                    {{ $driver->status === 'busy' ? 'text-orange-600' : '' }}
                    {{ $driver->status === 'inactive' ? 'text-red-600' : '' }}">
                    {{ strtoupper($driver->status) }}
                </p>
            </div>

        </div>


        {{-- NOTIFICATION --}}
        @if (session()->has('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif


        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white rounded-xl shadow-sm p-6 border">
                <p class="text-sm text-gray-500">
                    Tugas Aktif
                </p>

                <h2 class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $activeRequests->count() }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border">
                <p class="text-sm text-gray-500">
                    Tugas Selesai
                </p>

                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $completedCount }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border">
                <p class="text-sm text-gray-500">
                    Total Penugasan
                </p>

                <h2 class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $totalCount }}
                </h2>
            </div>

        </div>


        {{-- DRIVER INFORMATION --}}
        <div class="bg-white rounded-xl shadow-sm border p-6 mb-8">

            <h2 class="text-lg font-bold mb-4">
                Informasi Kendaraan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div>
                    <p class="text-sm text-gray-500">Nama Driver</p>
                    <p class="font-semibold">{{ $driver->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nomor Telepon</p>
                    <p class="font-semibold">{{ $driver->phone ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nomor Kendaraan</p>
                    <p class="font-semibold">{{ $driver->vehicle_number ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Jenis Kendaraan</p>
                    <p class="font-semibold">{{ $driver->vehicle_type ?? '-' }}</p>
                </div>

            </div>

        </div>


        {{-- ACTIVE TASKS --}}
        <div class="mb-5">

            <h2 class="text-xl font-bold text-gray-900">
                Tugas Towing Saya
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar tugas yang diberikan oleh Admin.
            </p>

        </div>


        @forelse ($activeRequests as $request)

            <div class="bg-white rounded-xl shadow-sm border p-6 mb-5">

                {{-- CUSTOMER --}}
                <div class="flex flex-col md:flex-row md:justify-between gap-3 mb-5">

                    <div>
                        <p class="text-xs text-gray-500">
                            CUSTOMER
                        </p>

                        <h3 class="text-xl font-bold text-gray-900">
                            {{ $request->customer_name }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $request->phone }}
                        </p>
                    </div>

                    <div>
                        <span class="inline-block px-3 py-2 rounded-lg text-sm font-semibold
                            {{ $request->status === 'assigned' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $request->status === 'on_the_way' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $request->status === 'arrived' ? 'bg-green-100 text-green-700' : '' }}">

                            @switch($request->status)
                                @case('assigned')
                                    Menunggu Keberangkatan
                                    @break

                                @case('on_the_way')
                                    Dalam Perjalanan
                                    @break

                                @case('arrived')
                                    Sudah Tiba
                                    @break
                            @endswitch

                        </span>
                    </div>

                </div>


                {{-- REQUEST DETAIL --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                    <div class="bg-gray-50 rounded-lg p-4">

                        <p class="text-xs text-gray-500 mb-2">
                            LOKASI PENJEMPUTAN
                        </p>

                        <p class="font-medium text-gray-800">
                            {{ $request->location }}
                        </p>

                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">

                        <p class="text-xs text-gray-500 mb-2">
                            TUJUAN
                        </p>

                        <p class="font-medium text-gray-800">
                            {{ $request->destination ?: 'Tidak ditentukan' }}
                        </p>

                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Kendaraan Customer</p>

                        <p class="font-medium">
                            {{ $request->car?->name ?? 'Tidak dicantumkan' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Layanan</p>

                        <p class="font-medium">
                            {{ $request->towingService?->name ?? $request->service_type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Harga Layanan</p>

                        <p class="font-medium">
                            Rp {{ number_format((float) $request->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Tanggal Pengajuan</p>

                        <p class="font-medium">
                            {{ $request->created_at?->format('d/m/Y H:i') }}
                        </p>
                    </div>

                </div>


                @if ($request->description)

                    <div class="bg-gray-50 rounded-lg p-4 mb-5">

                        <p class="text-xs text-gray-500 mb-2">
                            DESKRIPSI MASALAH
                        </p>

                        <p class="text-gray-700">
                            {{ $request->description }}
                        </p>

                    </div>

                @endif


                {{-- ACTION BUTTONS --}}
                <div class="flex flex-wrap gap-3">

                    @if ($request->status === 'assigned')

                        <button
                            wire:click="updateStatus({{ $request->id }}, 'on_the_way')"
                            wire:loading.attr="disabled"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold disabled:opacity-50">

                            Mulai Perjalanan

                        </button>

                    @elseif ($request->status === 'on_the_way')

                        <button
                            wire:click="updateStatus({{ $request->id }}, 'arrived')"
                            wire:loading.attr="disabled"
                            class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-lg font-semibold disabled:opacity-50">

                            Saya Sudah Tiba

                        </button>

                    @elseif ($request->status === 'arrived')

                        <button
                            wire:click="updateStatus({{ $request->id }}, 'completed')"
                            wire:loading.attr="disabled"
                            wire:confirm="Apakah tugas towing ini benar-benar sudah selesai?"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg font-semibold disabled:opacity-50">

                            Selesaikan Tugas

                        </button>

                    @endif

                    <a
                        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $request->phone) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-green-100 hover:bg-green-200 text-green-800 px-5 py-3 rounded-lg font-semibold">

                        Hubungi Customer

                    </a>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-xl shadow-sm border p-10 text-center">

                <div class="text-5xl mb-4">
                    🚛
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Belum Ada Tugas Towing
                </h3>

                <p class="text-gray-500 mt-2">
                    Tugas yang diberikan Admin akan muncul di halaman ini.
                </p>

            </div>

        @endforelse

    </div>

</div>
