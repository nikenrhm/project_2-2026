
<div wire:poll.5s class="min-h-screen bg-[#f8f6f1] py-10">

    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        {{-- HEADER --}}
        <div class="mb-8">
            <p class="text-sm font-semibold tracking-widest text-amber-700 uppercase">
                Dream Culture
            </p>

            <h1 class="text-3xl font-bold text-gray-900 mt-2">
                Pesanan Saya
            </h1>

            <p class="text-gray-500 mt-2">
                Pantau status dan perjalanan layanan towing kamu.
            </p>
        </div>

        {{-- DAFTAR PESANAN --}}
        @forelse($towingRequests as $request)

            @php
                $status = $request->status;

                $statusLabel = match($status) {
                    'pending' => 'Menunggu Konfirmasi',
                    'assigned' => 'Driver Ditugaskan',
                    'on_the_way' => 'Driver Sedang Menuju Lokasi',
                    'arrived' => 'Driver Sudah Tiba',
                    'completed' => 'Pesanan Selesai',
                    'cancelled' => 'Pesanan Dibatalkan',
                    default => ucfirst(str_replace('_', ' ', $status)),
                };

                $statusColor = match($status) {
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'assigned' => 'bg-blue-100 text-blue-800',
                    'on_the_way' => 'bg-green-100 text-green-800',
                    'arrived' => 'bg-purple-100 text-purple-800',
                    'completed' => 'bg-gray-100 text-gray-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                    default => 'bg-gray-100 text-gray-700',
                };

                $location = $request->latest_tracking_location;
                $driver = $request->towingDriver;

                $mapUrl = null;
                $googleMapsUrl = null;

                if ($location) {
                    $latitude = (float) $location->latitude;
                    $longitude = (float) $location->longitude;

                    // Batas peta di sekitar posisi Driver
                    $south = max(-90, $latitude - 0.008);
                    $north = min(90, $latitude + 0.008);
                    $west = max(-180, $longitude - 0.012);
                    $east = min(180, $longitude + 0.012);

                    $mapUrl = 'https://www.openstreetmap.org/export/embed.html?bbox='
                        . number_format($west, 7, '.', '') . ','
                        . number_format($south, 7, '.', '') . ','
                        . number_format($east, 7, '.', '') . ','
                        . number_format($north, 7, '.', '')
                        . '&layer=mapnik&marker='
                        . number_format($latitude, 7, '.', '') . ','
                        . number_format($longitude, 7, '.', '');

                    $googleMapsUrl = 'https://www.google.com/maps?q='
                        . $latitude . ',' . $longitude;
                }
            @endphp

            <div
                wire:key="customer-towing-{{ $request->id }}"
                class="bg-white rounded-2xl shadow-sm border border-gray-200 mb-6 overflow-hidden"
            >

                {{-- INFORMASI PESANAN --}}
                <div class="p-6">

                    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

                        <div>
                            <p class="text-sm text-gray-500">
                                Nomor Pesanan
                            </p>

                            <h2 class="text-xl font-bold text-gray-900">
                                #{{ $request->id }}
                            </h2>
                        </div>

                        <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>

                    </div>

                    <div class="border-t border-gray-100 pt-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <p class="text-sm text-gray-500 mb-1">
                                Layanan
                            </p>

                            <p class="font-semibold text-gray-800">
                                {{ $request->service_type }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 mb-1">
                                Biaya Layanan
                            </p>

                            <p class="font-semibold text-gray-800">
                                Rp {{ number_format((float) $request->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 mb-1">
                                Lokasi Penjemputan
                            </p>

                            <p class="font-medium text-gray-800">
                                {{ $request->location }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 mb-1">
                                Tujuan
                            </p>

                            <p class="font-medium text-gray-800">
                                {{ $request->destination ?: 'Belum ditentukan' }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- INFORMASI DRIVER --}}
                @if($driver)

                    <div class="bg-gray-50 border-t border-gray-100 p-6">

                        <h3 class="font-bold text-gray-900 text-lg mb-5">
                            Informasi Driver
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <p class="text-sm text-gray-500">
                                    Nama Driver
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $driver->name ?: 'Belum tersedia' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Nomor Telepon
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $driver->phone ?: 'Belum tersedia' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Kendaraan
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $driver->vehicle_type ?: 'Belum tersedia' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">
                                    Nomor Kendaraan
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $driver->vehicle_number ?: 'Belum tersedia' }}
                                </p>
                            </div>

                        </div>

                    </div>

                @endif

                {{-- LIVE GPS TRACKING --}}
                @if(in_array($status, ['on_the_way', 'arrived']))

                    <div class="p-6 border-t border-gray-100">

                        {{-- TRACKING HEADER --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

                            <div>
                                <h3 class="font-bold text-gray-900 text-xl">
                                    Live Tracking Driver
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Pantau posisi Driver menuju lokasi penjemputan.
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    ID Pesanan: #{{ $request->id }}
                                </p>
                            </div>

                            @if($location)

                                <span class="px-4 py-2 rounded-full bg-green-100 text-green-800 text-xs font-bold">
                                    GPS TERHUBUNG
                                </span>

                            @else

                                <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-800 text-xs font-bold">
                                    MENUNGGU GPS
                                </span>

                            @endif

                        </div>

                        {{-- MAP --}}
                        @if($location)

                            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">

                                <div class="bg-gray-50 border-b border-gray-200 px-4 py-3">

                                    <p class="font-semibold text-gray-800">
                                        Lokasi Driver
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Peta diperbarui berdasarkan koordinat GPS terbaru.
                                    </p>

                                </div>

                                <iframe
                                    wire:key="driver-map-{{ $request->id }}-{{ $location->id }}"
                                    src="{{ $mapUrl }}"
                                    width="100%"
                                    height="400"
                                    style="border:0; display:block;"
                                    loading="lazy"
                                    allowfullscreen
                                    referrerpolicy="no-referrer-when-downgrade"
                                    title="Peta Live Tracking Driver Dream Culture"
                                ></iframe>

                                <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">

                                    <p class="text-xs text-gray-500">
                                        Peta menggunakan OpenStreetMap.
                                    </p>

                                </div>

                            </div>

                            {{-- INFORMASI GPS --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">

                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-sm text-gray-500">
                                        Latitude
                                    </p>

                                    <p class="font-semibold text-gray-900 mt-1 break-all">
                                        {{ $location->latitude }}
                                    </p>

                                </div>

                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-sm text-gray-500">
                                        Longitude
                                    </p>

                                    <p class="font-semibold text-gray-900 mt-1 break-all">
                                        {{ $location->longitude }}
                                    </p>

                                </div>

                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-sm text-gray-500">
                                        Akurasi GPS
                                    </p>

                                    <p class="font-semibold text-gray-900 mt-1">
                                        {{ $location->accuracy !== null
                                            ? number_format((float) $location->accuracy, 1) . ' meter'
                                            : 'Tidak tersedia' }}
                                    </p>

                                </div>

                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-sm text-gray-500">
                                        Pembaruan Terakhir
                                    </p>

                                    <p class="font-semibold text-gray-900 mt-1">
                                        {{ \Illuminate\Support\Carbon::parse($location->recorded_at)->timezone('Asia/Jakarta')->format('d-m-Y H:i:s') }}
                                    </p>

                                </div>

                            </div>

                            {{-- GOOGLE MAPS EXTERNAL --}}
                            <a
                                href="{{ $googleMapsUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center mt-5 w-full sm:w-auto bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-3 rounded-xl transition"
                            >
                                Buka Lokasi Driver di Google Maps ↗
                            </a>

                            <p class="text-xs text-gray-500 mt-3">
                                Data lokasi diperiksa otomatis setiap 5 detik.
                            </p>

                        @else

                            {{-- WAITING GPS --}}
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                        <span class="text-yellow-700 text-xl">📍</span>
                                    </div>

                                    <div>
                                        <p class="font-semibold text-yellow-800">
                                            Menunggu koordinat GPS Driver.
                                        </p>

                                        <p class="text-sm text-yellow-700 mt-1">
                                            Peta akan muncul setelah koordinat untuk pesanan #{{ $request->id }} diterima.
                                        </p>
                                    </div>

                                </div>

                            </div>

                        @endif

                    </div>

                @endif

                {{-- FEEDBACK STATUS --}}
                <div class="px-6 pb-6">

                    @if($status === 'pending')

                        <p class="text-sm text-yellow-700 bg-yellow-50 p-4 rounded-xl">
                            Pengajuan kamu sudah diterima. Mohon tunggu konfirmasi dari tim kami.
                        </p>

                    @elseif($status === 'assigned')

                        <p class="text-sm text-blue-700 bg-blue-50 p-4 rounded-xl">
                            Driver sudah ditugaskan. Tunggu hingga Driver memulai perjalanan.
                        </p>

                    @elseif($status === 'on_the_way')

                        <p class="text-sm text-green-700 bg-green-50 p-4 rounded-xl">
                            Driver sedang menuju lokasi penjemputan kamu.
                        </p>

                    @elseif($status === 'arrived')

                        <p class="text-sm text-purple-700 bg-purple-50 p-4 rounded-xl">
                            Driver sudah tiba di lokasi penjemputan.
                        </p>

                    @elseif($status === 'completed')

                        <p class="text-sm text-gray-700 bg-gray-100 p-4 rounded-xl">
                            Pesanan towing kamu telah selesai. Terima kasih telah menggunakan Dream Culture.
                        </p>

                    @elseif($status === 'cancelled')

                        <p class="text-sm text-red-700 bg-red-50 p-4 rounded-xl">
                            Pesanan towing ini telah dibatalkan.
                        </p>

                    @endif

                </div>

            </div>

        @empty

            {{-- TIDAK ADA PESANAN --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center shadow-sm">

                <h3 class="text-xl font-bold text-gray-900">
                    Belum Ada Pesanan
                </h3>

                <p class="text-gray-500 mt-2">
                    Pesanan towing kamu akan muncul di halaman ini.
                </p>

                <a
                    href="{{ route('road-assistance') }}"
                    class="inline-block mt-5 bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-3 rounded-xl"
                >
                    Pesan Towing
                </a>

            </div>

        @endforelse

    </div>

</div>
