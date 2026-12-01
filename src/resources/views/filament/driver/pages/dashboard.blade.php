
<x-filament-panels::page>

    <div class="space-y-6">

        {{-- WELCOME --}}
        <div class="rounded-xl bg-white dark:bg-gray-900 p-6 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">

            <p class="text-sm text-gray-500">
                DREAM CULTURE DRIVER PORTAL
            </p>

            <h1 class="mt-2 text-2xl font-bold">
                Selamat datang, {{ $driver->name }}!
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Kelola tugas towing dan pantau pekerjaan Anda di sini.
            </p>

        </div>


        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="rounded-xl bg-white dark:bg-gray-900 p-6 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">

                <p class="text-sm text-gray-500">
                    Tugas Aktif
                </p>

                <h2 class="mt-2 text-3xl font-bold text-primary-600">
                    {{ $activeRequests->count() }}
                </h2>

            </div>


            <div class="rounded-xl bg-white dark:bg-gray-900 p-6 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">

                <p class="text-sm text-gray-500">
                    Tugas Selesai
                </p>

                <h2 class="mt-2 text-3xl font-bold text-success-600">
                    {{ $completedCount }}
                </h2>

            </div>


            <div class="rounded-xl bg-white dark:bg-gray-900 p-6 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">

                <p class="text-sm text-gray-500">
                    Total Penugasan
                </p>

                <h2 class="mt-2 text-3xl font-bold">
                    {{ $totalCount }}
                </h2>

            </div>

        </div>


        {{-- DRIVER INFORMATION --}}
        <div class="rounded-xl bg-white dark:bg-gray-900 p-6 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">

            <h2 class="text-lg font-bold">
                Informasi Kendaraan
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">

                <div>
                    <p class="text-sm text-gray-500">
                        Nama Driver
                    </p>

                    <p class="font-semibold">
                        {{ $driver->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Nomor Telepon
                    </p>

                    <p class="font-semibold">
                        {{ $driver->phone ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Nomor Kendaraan
                    </p>

                    <p class="font-semibold">
                        {{ $driver->vehicle_number ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Jenis Kendaraan
                    </p>

                    <p class="font-semibold">
                        {{ $driver->vehicle_type ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Status Driver
                    </p>

                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                        {{ $driver->status === 'available'
                            ? 'bg-success-50 text-success-700'
                            : ($driver->status === 'busy'
                                ? 'bg-warning-50 text-warning-700'
                                : 'bg-danger-50 text-danger-700') }}">

                        {{ strtoupper($driver->status) }}

                    </span>
                </div>

            </div>

        </div>


        {{-- ACTIVE TASKS --}}
        <div class="rounded-xl bg-white dark:bg-gray-900 p-6 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">

            <h2 class="text-lg font-bold">
                Tugas Towing Saya
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Daftar tugas yang diberikan oleh Admin.
            </p>

            <div class="mt-5 space-y-4">

                @forelse ($activeRequests as $request)

                    <div class="rounded-lg border border-gray-200 dark:border-gray-700 p-5">

                        <div class="flex flex-col justify-between gap-3 md:flex-row">

                            <div>

                                <p class="text-xs text-gray-500">
                                    CUSTOMER
                                </p>

                                <h3 class="mt-1 text-lg font-bold">
                                    {{ $request->customer_name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    {{ $request->phone }}
                                </p>

                            </div>


                            <div>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $request->status === 'assigned'
                                        ? 'bg-info-50 text-info-700'
                                        : ($request->status === 'on_the_way'
                                            ? 'bg-warning-50 text-warning-700'
                                            : 'bg-success-50 text-success-700') }}">

                                    {{ strtoupper(str_replace('_', ' ', $request->status)) }}

                                </span>

                            </div>

                        </div>


                        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">

                            <div>
                                <p class="text-xs text-gray-500">
                                    LOKASI PENJEMPUTAN
                                </p>

                                <p class="mt-1 text-sm font-medium">
                                    {{ $request->location }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500">
                                    TUJUAN
                                </p>

                                <p class="mt-1 text-sm font-medium">
                                    {{ $request->destination ?? '-' }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500">
                                    KENDARAAN CUSTOMER
                                </p>

                                <p class="mt-1 text-sm font-medium">
                                    {{ $request->car?->name ?? '-' }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500">
                                    LAYANAN
                                </p>

                                <p class="mt-1 text-sm font-medium">
                                    {{ $request->towingService?->name ?? $request->service_type }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500">
                                    HARGA
                                </p>

                                <p class="mt-1 text-sm font-medium">
                                    Rp {{ number_format((float) $request->price, 0, ',', '.') }}
                                </p>
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="rounded-lg border border-dashed border-gray-300 p-10 text-center">

                        <div class="text-4xl">
                            🚛
                        </div>

                        <h3 class="mt-3 font-semibold">
                            Belum Ada Tugas Towing
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Tugas yang diberikan Admin akan muncul di sini.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-filament-panels::page>
