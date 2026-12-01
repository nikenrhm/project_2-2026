
<x-filament-panels::page>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                Riwayat Pekerjaan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Daftar seluruh tugas towing yang telah Anda selesaikan.
            </p>
        </div>


        {{-- SUMMARY --}}
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-6 shadow-sm">

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-success-100 dark:bg-success-900/30">
                    <x-filament::icon
                        icon="heroicon-o-check-circle"
                        class="h-8 w-8 text-success-600"
                    />
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Total Tugas Selesai
                    </p>

                    <p class="text-3xl font-bold text-gray-900 dark:text-white">
                        {{ $totalCompleted }}
                    </p>
                </div>

            </div>

        </div>


        {{-- HISTORY LIST --}}
        <div class="space-y-4">

            <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                Daftar Riwayat Towing
            </h3>

            @forelse ($tasks as $task)

                <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm overflow-hidden">

                    {{-- CUSTOMER --}}
                    <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <p class="text-xs font-semibold tracking-wider text-gray-500">
                                CUSTOMER
                            </p>

                            <h4 class="mt-1 text-xl font-bold text-gray-900 dark:text-white">
                                {{ $task->customer_name }}
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $task->phone }}
                            </p>
                        </div>

                        <x-filament::badge
                            color="success"
                            size="lg"
                        >
                            COMPLETED
                        </x-filament::badge>

                    </div>


                    <div class="border-t border-gray-200 dark:border-gray-700"></div>


                    {{-- DETAILS --}}
                    <div class="p-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <p class="text-xs text-gray-500 uppercase">
                                    Lokasi Penjemputan
                                </p>

                                <p class="mt-1 font-semibold">
                                    {{ $task->location }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500 uppercase">
                                    Tujuan
                                </p>

                                <p class="mt-1 font-semibold">
                                    {{ $task->destination ?? '-' }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500 uppercase">
                                    Kendaraan Customer
                                </p>

                                <p class="mt-1 font-semibold">
                                    {{ $task->car?->name ?? '-' }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500 uppercase">
                                    Layanan Towing
                                </p>

                                <p class="mt-1 font-semibold">
                                    {{ $task->towingService?->name ?? '-' }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500 uppercase">
                                    Biaya Layanan
                                </p>

                                <p class="mt-1 font-semibold">
                                    Rp {{ number_format((float) $task->price, 0, ',', '.') }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500 uppercase">
                                    ID Penugasan
                                </p>

                                <p class="mt-1 font-semibold">
                                    #{{ $task->id }}
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500 uppercase">
                                    Tanggal Penyelesaian
                                </p>

                                <p class="mt-1 font-semibold">
                                    {{ $task->updated_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>

                        </div>


                        {{-- DESCRIPTION --}}
                        @if ($task->description)

                            <div class="mt-6 rounded-lg bg-gray-50 dark:bg-gray-800 p-4">

                                <p class="text-xs font-semibold text-gray-500 uppercase">
                                    Keterangan Customer
                                </p>

                                <p class="mt-2 text-sm">
                                    {{ $task->description }}
                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            @empty

                <div class="rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 p-12 text-center">

                    <div class="mb-4 flex justify-center">
                        <x-filament::icon
                            icon="heroicon-o-clock"
                            class="h-12 w-12 text-gray-400"
                        />
                    </div>

                    <h4 class="text-lg font-bold text-gray-900 dark:text-white">
                        Belum Ada Riwayat Tugas
                    </h4>

                    <p class="mt-2 text-sm text-gray-500">
                        Tugas towing yang telah diselesaikan akan muncul di sini.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-filament-panels::page>
