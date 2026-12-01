
<x-filament-panels::page>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                Penugasan Saya
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Kelola pekerjaan towing dan pantau perjalanan Anda.
            </p>
        </div>

        {{-- DAFTAR TUGAS --}}
        @forelse ($tasks as $task)

            <div
                wire:key="driver-towing-task-{{ $task->id }}"
                x-data='{
                    requestId: {{ (int) $task->id }},
                    initialStatus: "{{ $task->status }}",

                    gpsActive: false,
                    starting: false,
                    sending: false,
                    updatingStatus: false,

                    gpsMessage: "GPS belum aktif.",
                    gpsError: "",

                    serverMessage: "Belum ada koordinat dikirim.",
                    serverError: "",

                    watchId: null,
                    intervalId: null,
                    latestPosition: null,

                    init() {
                        if (this.initialStatus === "on_the_way") {
                            this.startGpsTracking();
                        }
                    },

                    async getCurrentPosition() {
                        if (!window.isSecureContext) {
                            throw new Error(
                                "GPS membutuhkan koneksi HTTPS yang valid."
                            );
                        }

                        if (!navigator.geolocation) {
                            throw new Error(
                                "Browser tidak mendukung GPS."
                            );
                        }

                        return await new Promise((resolve, reject) => {
                            navigator.geolocation.getCurrentPosition(
                                resolve,
                                reject,
                                {
                                    enableHighAccuracy: true,
                                    timeout: 30000,
                                    maximumAge: 0
                                }
                            );
                        });
                    },

                    async startJourney() {
                        if (this.starting || this.updatingStatus) return;

                        this.starting = true;
                        this.gpsError = "";
                        this.serverError = "";

                        try {
                            const position = await this.getCurrentPosition();

                            const result = await $wire.updateStatus(
                                this.requestId,
                                "on_the_way"
                            );

                            if (result !== true) {
                                throw new Error(
                                    "Status perjalanan gagal diperbarui."
                                );
                            }

                            this.initialStatus = "on_the_way";

                            this.startGpsTracking(position);

                        } catch (error) {
                            if (typeof error.code === "number") {
                                this.gpsError =
                                    this.geoErrorMessage(error);
                            } else {
                                this.gpsError =
                                    error.message || "Gagal memulai perjalanan.";
                            }
                        } finally {
                            this.starting = false;
                        }
                    },

                    async retryGps() {
                        if (this.starting || this.updatingStatus) return;

                        this.starting = true;
                        this.gpsError = "";
                        this.serverError = "";

                        try {
                            const position = await this.getCurrentPosition();

                            this.updatePosition(position);

                            if (this.watchId === null) {
                                this.startGpsTracking(position);
                            } else {
                                this.gpsActive = true;
                                this.gpsMessage =
                                    "GPS aktif. Koordinat berhasil dibaca.";

                                this.sendLocation();
                            }

                        } catch (error) {
                            if (typeof error.code === "number") {
                                this.gpsError =
                                    this.geoErrorMessage(error);
                            } else {
                                this.gpsError =
                                    error.message || "Gagal mengaktifkan GPS.";
                            }
                        } finally {
                            this.starting = false;
                        }
                    },

                    startGpsTracking(initialPosition = null) {
                        if (!window.isSecureContext) {
                            this.gpsError =
                                "GPS membutuhkan HTTPS yang valid.";
                            return;
                        }

                        if (!navigator.geolocation) {
                            this.gpsError = "GPS tidak tersedia.";
                            return;
                        }

                        if (initialPosition) {
                            this.updatePosition(initialPosition);
                        }

                        if (this.watchId !== null) {
                            if (initialPosition) {
                                this.sendLocation();
                            }
                            return;
                        }

                        this.gpsActive = true;
                        this.gpsError = "";
                        this.gpsMessage =
                            "Mengaktifkan pemantauan GPS...";

                        this.watchId = navigator.geolocation.watchPosition(

                            (position) => {
                                this.updatePosition(position);

                                this.gpsActive = true;
                                this.gpsError = "";
                                this.gpsMessage =
                                    "GPS aktif. Koordinat perangkat berhasil dibaca.";

                                this.sendLocation();
                            },

                            (error) => {
                                this.gpsError =
                                    this.geoErrorMessage(error);

                                if (error.code === 1) {
                                    this.stopGpsTracking();
                                }
                            },

                            {
                                enableHighAccuracy: true,
                                maximumAge: 3000,
                                timeout: 30000
                            }
                        );

                        if (this.intervalId === null) {
                            this.intervalId = window.setInterval(() => {
                                this.sendLocation();
                            }, 5000);
                        }

                        if (initialPosition) {
                            this.sendLocation();
                        }
                    },

                    updatePosition(position) {
                        const coords = position.coords;

                        this.latestPosition = {
                            latitude: coords.latitude,
                            longitude: coords.longitude,

                            accuracy:
                                Number.isFinite(coords.accuracy) &&
                                coords.accuracy <= 10000
                                    ? coords.accuracy
                                    : null,

                            speed:
                                Number.isFinite(coords.speed) &&
                                coords.speed >= 0 &&
                                coords.speed <= 100
                                    ? coords.speed
                                    : null,

                            heading:
                                Number.isFinite(coords.heading)
                                    ? coords.heading
                                    : null,

                            recordedAt: Date.now()
                        };
                    },

                    async sendLocation() {
                        if (!this.gpsActive) return;
                        if (!this.latestPosition) return;
                        if (this.sending) return;

                        this.sending = true;
                        this.serverError = "";
                        this.serverMessage =
                            "Mengirim koordinat ke server...";

                        try {
                            const xsrfCookie = document.cookie
                                .split("; ")
                                .find(row =>
                                    row.startsWith("XSRF-TOKEN=")
                                );

                            const xsrfToken = xsrfCookie
                                ? decodeURIComponent(
                                    xsrfCookie.substring(
                                        "XSRF-TOKEN=".length
                                    )
                                )
                                : "";

                            const csrfToken =
                                document.querySelector(
                                    "meta[name=csrf-token]"
                                )?.getAttribute("content") || "";

                            const response = await fetch(
                                "/api/driver/tracking",
                                {
                                    method: "POST",
                                    credentials: "same-origin",

                                    headers: {
                                        "Accept": "application/json",
                                        "Content-Type": "application/json",
                                        "X-Requested-With": "XMLHttpRequest",
                                        "X-CSRF-TOKEN": csrfToken,
                                        "X-XSRF-TOKEN": xsrfToken
                                    },

                                    body: JSON.stringify({
                                        towing_request_id: this.requestId,
                                        latitude: this.latestPosition.latitude,
                                        longitude: this.latestPosition.longitude,
                                        accuracy: this.latestPosition.accuracy,
                                        speed: this.latestPosition.speed,
                                        heading: this.latestPosition.heading
                                    })
                                }
                            );

                            const result =
                                await response.json().catch(() => ({}));

                            if (!response.ok || result.success !== true) {
                                throw new Error(
                                    result.message ||
                                    "HTTP " + response.status
                                );
                            }

                            this.serverMessage =
                                "Koordinat berhasil dikirim ke server.";

                            this.serverError = "";

                        } catch (error) {
                            this.serverError =
                                "Gagal mengirim lokasi: " + error.message;

                            this.serverMessage =
                                "Pengiriman lokasi gagal.";

                        } finally {
                            this.sending = false;
                        }
                    },

                    geoErrorMessage(error) {
                        if (error.code === 1) {
                            return "Izin lokasi ditolak. Aktifkan izin lokasi browser.";
                        }

                        if (error.code === 2) {
                            return "Lokasi tidak tersedia. Periksa GPS HP.";
                        }

                        if (error.code === 3) {
                            return "Waktu mendapatkan lokasi habis. Coba ulangi.";
                        }

                        return error.message ||
                            "Terjadi kesalahan saat mengambil lokasi GPS.";
                    },

                    stopGpsTracking() {
                        if (this.watchId !== null) {
                            navigator.geolocation.clearWatch(
                                this.watchId
                            );

                            this.watchId = null;
                        }

                        if (this.intervalId !== null) {
                            window.clearInterval(this.intervalId);
                            this.intervalId = null;
                        }

                        this.gpsActive = false;
                        this.latestPosition = null;

                        this.gpsMessage = "GPS dinonaktifkan.";
                        this.serverMessage = "Pelacakan dihentikan.";
                    },

                    async markArrived() {
                        if (this.updatingStatus) return;

                        this.updatingStatus = true;
                        this.gpsError = "";
                        this.serverError = "";

                        try {
                            const result = await $wire.updateStatus(
                                this.requestId,
                                "arrived"
                            );

                            if (result !== true) {
                                this.gpsError =
                                    "Status gagal diperbarui. GPS tetap aktif.";
                                return;
                            }

                            this.initialStatus = "arrived";

                            this.stopGpsTracking();

                        } catch (error) {
                            this.gpsError =
                                error.message ||
                                "Gagal memperbarui status kedatangan.";
                        } finally {
                            this.updatingStatus = false;
                        }
                    },

                    async completeTask() {
                        if (this.updatingStatus) return;

                        this.updatingStatus = true;
                        this.gpsError = "";

                        try {
                            const result = await $wire.updateStatus(
                                this.requestId,
                                "completed"
                            );

                            if (result !== true) {
                                this.gpsError =
                                    "Pesanan gagal diselesaikan.";
                                return;
                            }

                            this.initialStatus = "completed";

                            this.stopGpsTracking();

                        } catch (error) {
                            this.gpsError =
                                error.message ||
                                "Gagal menyelesaikan tugas.";
                        } finally {
                            this.updatingStatus = false;
                        }
                    }
                }'
                class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm overflow-hidden"
            >

                {{-- CUSTOMER HEADER --}}
                <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-500">
                            CUSTOMER
                        </p>

                        <h3 class="text-xl font-bold mt-1 text-gray-900 dark:text-white">
                            {{ $task->customer_name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $task->phone }}
                        </p>
                    </div>

                    @php
                        $statusColors = [
                            'assigned' => 'info',
                            'on_the_way' => 'warning',
                            'arrived' => 'success',
                            'completed' => 'gray',
                        ];
                    @endphp

                    <x-filament::badge
                        :color="$statusColors[$task->status] ?? 'gray'"
                        size="lg"
                    >
                        {{ strtoupper(str_replace('_', ' ', $task->status)) }}
                    </x-filament::badge>

                </div>

                <div class="border-t border-gray-200 dark:border-gray-700"></div>

                {{-- DETAIL TUGAS --}}
                <div class="p-6">

                    <h4 class="font-bold text-gray-900 dark:text-white mb-5">
                        Detail Penugasan
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-xs text-gray-500 uppercase">
                                Lokasi Penjemputan
                            </p>

                            <p class="font-semibold mt-1">
                                {{ $task->location }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500 uppercase">
                                Tujuan
                            </p>

                            <p class="font-semibold mt-1">
                                {{ $task->destination ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500 uppercase">
                                Kendaraan Customer
                            </p>

                            <p class="font-semibold mt-1">
                                {{ $task->car?->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500 uppercase">
                                Layanan Towing
                            </p>

                            <p class="font-semibold mt-1">
                                {{ $task->towingService?->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500 uppercase">
                                Biaya Layanan
                            </p>

                            <p class="font-semibold mt-1">
                                Rp {{ number_format((float) $task->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500 uppercase">
                                ID Penugasan
                            </p>

                            <p class="font-semibold mt-1">
                                #{{ $task->id }}
                            </p>
                        </div>

                    </div>

                    {{-- KETERANGAN --}}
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

                {{-- GPS TRACKING --}}
                <div
                    x-show="gpsActive || gpsError || initialStatus === 'on_the_way'"
                    x-cloak
                    class="mx-6 mb-6 rounded-xl border border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-950 p-4"
                >

                    <div class="flex items-center gap-2">

                        <span
                            class="w-3 h-3 rounded-full"
                            :class="gpsActive
                                ? 'bg-green-500 animate-pulse'
                                : 'bg-red-500'"
                        ></span>

                        <h4 class="font-bold text-green-800 dark:text-green-300">
                            GPS Tracking Driver
                        </h4>

                    </div>

                    {{-- STATUS GPS PERANGKAT --}}
                    <p
                        class="text-sm mt-3 text-gray-700 dark:text-gray-300"
                        x-text="gpsMessage"
                    ></p>

                    {{-- ERROR GPS --}}
                    <p
                        x-show="gpsError"
                        x-text="gpsError"
                        x-cloak
                        class="text-sm text-red-600 mt-2"
                    ></p>

                    {{-- STATUS SERVER --}}
                    <div class="mt-3 rounded-lg bg-white dark:bg-gray-800 p-3">

                        <p class="text-xs font-semibold text-gray-500 uppercase">
                            Status Pengiriman Server
                        </p>

                        <p
                            class="text-sm mt-1 text-green-700"
                            x-text="serverMessage"
                        ></p>

                        <p
                            x-show="serverError"
                            x-text="serverError"
                            x-cloak
                            class="text-sm text-red-600 mt-2"
                        ></p>

                    </div>

                    {{-- KOORDINAT DRIVER --}}
                    <div
                        x-show="latestPosition"
                        class="mt-3 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-4"
                    >

                        <p class="font-bold text-sm mb-2">
                            Koordinat GPS Perangkat Driver
                        </p>

                        <div class="space-y-1 text-sm">

                            <p>
                                Latitude:
                                <span
                                    class="font-semibold"
                                    x-text="latestPosition?.latitude"
                                ></span>
                            </p>

                            <p>
                                Longitude:
                                <span
                                    class="font-semibold"
                                    x-text="latestPosition?.longitude"
                                ></span>
                            </p>

                            <p>
                                Akurasi:
                                <span
                                    class="font-semibold"
                                    x-text="latestPosition?.accuracy !== null
                                        ? latestPosition?.accuracy + ' meter'
                                        : 'Tidak tersedia'"
                                ></span>
                            </p>

                        </div>

                        <a
                            x-bind:href="latestPosition
                                ? 'https://www.google.com/maps?q=' +
                                    latestPosition.latitude + ',' +
                                    latestPosition.longitude
                                : '#'"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-block mt-3 text-sm font-semibold text-blue-600"
                        >
                            Periksa Posisi Driver di Google Maps
                        </a>

                    </div>

                    {{-- TOMBOL ULANGI GPS --}}
                    <div
                        class="mt-3"
                        x-show="initialStatus === 'on_the_way'"
                    >

                        <x-filament::button
                            color="success"
                            size="sm"
                            icon="heroicon-o-map-pin"
                            x-on:click="retryGps()"
                            x-bind:disabled="starting || updatingStatus"
                        >
                            <span x-show="!starting">
                                Aktifkan / Ulangi GPS
                            </span>

                            <span x-show="starting">
                                Mengambil Lokasi...
                            </span>
                        </x-filament::button>

                    </div>

                </div>

                {{-- TOMBOL OPERASIONAL --}}
                <div class="border-t border-gray-200 dark:border-gray-700 p-6">

                    @if ($task->status === 'assigned')

                        <x-filament::button
                            color="primary"
                            icon="heroicon-o-play"
                            x-on:click="startJourney()"
                            x-bind:disabled="starting || updatingStatus"
                            class="w-full md:w-auto"
                        >

                            <span x-show="!starting">
                                Mulai Perjalanan & Aktifkan GPS
                            </span>

                            <span x-show="starting">
                                Mengaktifkan GPS...
                            </span>

                        </x-filament::button>

                    @elseif ($task->status === 'on_the_way')

                        <x-filament::button
                            color="warning"
                            icon="heroicon-o-map-pin"
                            x-on:click="markArrived()"
                            x-bind:disabled="updatingStatus"
                            class="w-full md:w-auto"
                        >

                            <span x-show="!updatingStatus">
                                Saya Sudah Tiba
                            </span>

                            <span x-show="updatingStatus">
                                Memperbarui Status...
                            </span>

                        </x-filament::button>

                    @elseif ($task->status === 'arrived')

                        <x-filament::button
                            color="success"
                            icon="heroicon-o-check-circle"
                            x-on:click="completeTask()"
                            x-bind:disabled="updatingStatus"
                            class="w-full md:w-auto"
                        >

                            <span x-show="!updatingStatus">
                                Selesaikan Tugas
                            </span>

                            <span x-show="updatingStatus">
                                Menyelesaikan Tugas...
                            </span>

                        </x-filament::button>

                    @endif

                </div>

            </div>

        @empty

            {{-- KETIKA TIDAK ADA TUGAS --}}
            <div class="rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 p-12 text-center">

                <div class="text-5xl mb-4">
                    🚛
                </div>

                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                    Tidak Ada Tugas Aktif
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Penugasan baru dari Admin akan muncul di halaman ini.
                </p>

            </div>

        @endforelse

    </div>

</x-filament-panels::page>
