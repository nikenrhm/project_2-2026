<div class="min-h-screen bg-[#f8f4ec] text-[#242932]">

    {{-- HERO --}}
    <section class="px-6 sm:px-8 lg:px-12 pt-16 pb-12">
        <div class="max-w-6xl mx-auto text-center">

            <p class="text-sm font-semibold tracking-[0.35em] uppercase text-[#c58b16] mb-3">
                Perbandingan Kendaraan
            </p>

            <h1 class="font-serif text-4xl md:text-5xl font-normal leading-tight text-[#242932]">
                Bandingkan Mobil Pilihan Anda
            </h1>

            <p class="mt-4 text-base md:text-lg text-[#5f6875] max-w-2xl mx-auto leading-relaxed">
                Lihat perbedaan spesifikasi, harga, dan fitur sebelum menentukan pilihan kendaraan Anda.
            </p>

        </div>
    </section>


    {{-- SELECT VEHICLES --}}
    <section class="px-6 sm:px-8 lg:px-12 pb-12">
        <div class="max-w-6xl mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- CAR ONE --}}
                <div class="bg-white rounded-2xl border border-[#e5dfd3] p-6 shadow-[0_10px_35px_rgba(36,41,50,0.06)]">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 rounded-full bg-[#fff7e8] flex items-center justify-center">
                            <span class="text-[#c58b16] font-semibold text-sm">
                                01
                            </span>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-[#c58b16] font-semibold">
                                Kendaraan Pertama
                            </p>

                            <h2 class="text-xl font-semibold text-[#242932] mt-1">
                                Pilih Mobil
                            </h2>
                        </div>
                    </div>

                    <select
                        wire:model.live="carOne"
                        class="w-full h-14 rounded-xl border border-[#d7dbe0] bg-white px-4 text-base text-[#242932] outline-none transition focus:border-[#c58b16] focus:ring-2 focus:ring-[#c58b16]/10"
                    >
                        <option value="">
                            Pilih kendaraan
                        </option>

                        @foreach ($cars as $car)
                            <option value="{{ $car->id }}">
                                {{ $car->brand?->name ?? 'Brand' }} {{ $car->name }}
                                @if ($car->year)
                                    - {{ $car->year }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                </div>


                {{-- CAR TWO --}}
                <div class="bg-white rounded-2xl border border-[#e5dfd3] p-6 shadow-[0_10px_35px_rgba(36,41,50,0.06)]">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 rounded-full bg-[#fff7e8] flex items-center justify-center">
                            <span class="text-[#c58b16] font-semibold text-sm">
                                02
                            </span>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-[#c58b16] font-semibold">
                                Kendaraan Kedua
                            </p>

                            <h2 class="text-xl font-semibold text-[#242932] mt-1">
                                Pilih Mobil
                            </h2>
                        </div>
                    </div>

                    <select
                        wire:model.live="carTwo"
                        class="w-full h-14 rounded-xl border border-[#d7dbe0] bg-white px-4 text-base text-[#242932] outline-none transition focus:border-[#c58b16] focus:ring-2 focus:ring-[#c58b16]/10"
                    >
                        <option value="">
                            Pilih kendaraan
                        </option>

                        @foreach ($cars as $car)
                            <option value="{{ $car->id }}">
                                {{ $car->brand?->name ?? 'Brand' }} {{ $car->name }}
                                @if ($car->year)
                                    - {{ $car->year }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                </div>

            </div>

        </div>
    </section>


    {{-- COMPARISON RESULT --}}
    @if ($carOneData || $carTwoData)

        <section class="px-6 sm:px-8 lg:px-12 pb-16">
            <div class="max-w-6xl mx-auto">

                {{-- SECTION HEADER --}}
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">

                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-[#c58b16] font-semibold mb-2">
                            Detail Perbandingan
                        </p>

                        <h2 class="font-serif text-3xl md:text-4xl font-normal text-[#242932]">
                            Spesifikasi Kendaraan
                        </h2>
                    </div>

                    <p class="text-sm text-[#68717e]">
                        Bandingkan setiap detail kendaraan dengan mudah.
                    </p>

                </div>


                {{-- VEHICLE CARDS --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    {{-- CAR ONE --}}
                    <div class="bg-white rounded-2xl border border-[#e5dfd3] overflow-hidden shadow-[0_10px_35px_rgba(36,41,50,0.06)]">

                        @if ($carOneData)

                            <div class="h-64 bg-[#f5f1e9] overflow-hidden">

                                @if ($carOneData->thumbnail)
                                    <img
                                        src="{{ asset('storage/' . $carOneData->thumbnail) }}"
                                        alt="{{ $carOneData->name }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-16 h-16 text-[#c58b16]"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M5 17h14l1-5H4l1 5Zm2 0v2m10-2v2M7 12l1.5-4h7L17 12M6 17h.01M18 17h.01"
                                            />
                                        </svg>
                                    </div>
                                @endif

                            </div>


                            <div class="p-6">

                                <p class="text-xs uppercase tracking-[0.2em] text-[#c58b16] font-semibold">
                                    Kendaraan 01
                                </p>

                                <h3 class="font-serif text-3xl text-[#242932] mt-2">
                                    {{ $carOneData->name }}
                                </h3>

                                @if ($carOneData->brand)
                                    <p class="text-sm text-[#68717e] mt-1">
                                        {{ $carOneData->brand->name }}
                                    </p>
                                @endif

                                <div class="mt-5 pt-5 border-t border-[#eee8dd]">

                                    <p class="text-xs uppercase tracking-wider text-[#68717e]">
                                        Harga
                                    </p>

                                    <p class="text-2xl font-semibold text-[#c58b16] mt-1">
                                        Rp {{ number_format($carOneData->price, 0, ',', '.') }}
                                    </p>

                                </div>

                            </div>

                        @else

                            <div class="h-full min-h-[360px] flex flex-col items-center justify-center p-8 text-center">

                                <div class="w-14 h-14 rounded-full bg-[#fff7e8] flex items-center justify-center mb-4">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-7 h-7 text-[#c58b16]"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 9v3m0 4h.01M10.29 3.86 2.82 17a2 2 0 0 0 1.74 3h14.88a2 2 0 0 0 1.74-3L13.71 3.86a2 2 0 0 0-3.42 0Z"
                                        />
                                    </svg>
                                </div>

                                <h3 class="text-lg font-semibold text-[#242932]">
                                    Pilih kendaraan pertama
                                </h3>

                                <p class="text-sm text-[#68717e] mt-2">
                                    Pilih mobil di atas untuk melihat detailnya.
                                </p>

                            </div>

                        @endif

                    </div>


                    {{-- CAR TWO --}}
                    <div class="bg-white rounded-2xl border border-[#e5dfd3] overflow-hidden shadow-[0_10px_35px_rgba(36,41,50,0.06)]">

                        @if ($carTwoData)

                            <div class="h-64 bg-[#f5f1e9] overflow-hidden">

                                @if ($carTwoData->thumbnail)
                                    <img
                                        src="{{ asset('storage/' . $carTwoData->thumbnail) }}"
                                        alt="{{ $carTwoData->name }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-16 h-16 text-[#c58b16]"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M5 17h14l1-5H4l1 5Zm2 0v2m10-2v2M7 12l1.5-4h7L17 12M6 17h.01M18 17h.01"
                                            />
                                        </svg>
                                    </div>
                                @endif

                            </div>


                            <div class="p-6">

                                <p class="text-xs uppercase tracking-[0.2em] text-[#c58b16] font-semibold">
                                    Kendaraan 02
                                </p>

                                <h3 class="font-serif text-3xl text-[#242932] mt-2">
                                    {{ $carTwoData->name }}
                                </h3>

                                @if ($carTwoData->brand)
                                    <p class="text-sm text-[#68717e] mt-1">
                                        {{ $carTwoData->brand->name }}
                                    </p>
                                @endif

                                <div class="mt-5 pt-5 border-t border-[#eee8dd]">

                                    <p class="text-xs uppercase tracking-wider text-[#68717e]">
                                        Harga
                                    </p>

                                    <p class="text-2xl font-semibold text-[#c58b16] mt-1">
                                        Rp {{ number_format($carTwoData->price, 0, ',', '.') }}
                                    </p>

                                </div>

                            </div>

                        @else

                            <div class="h-full min-h-[360px] flex flex-col items-center justify-center p-8 text-center">

                                <div class="w-14 h-14 rounded-full bg-[#fff7e8] flex items-center justify-center mb-4">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-7 h-7 text-[#c58b16]"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 9v3m0 4h.01M10.29 3.86 2.82 17a2 2 0 0 0 1.74 3h14.88a2 2 0 0 0 1.74-3L13.71 3.86a2 2 0 0 0-3.42 0Z"
                                        />
                                    </svg>
                                </div>

                                <h3 class="text-lg font-semibold text-[#242932]">
                                    Pilih kendaraan kedua
                                </h3>

                                <p class="text-sm text-[#68717e] mt-2">
                                    Pilih mobil di atas untuk melihat detailnya.
                                </p>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- SPECIFICATION TABLE --}}
                @if ($carOneData && $carTwoData)

                    <div class="bg-white rounded-2xl border border-[#e5dfd3] overflow-hidden shadow-[0_10px_35px_rgba(36,41,50,0.06)]">

                        <div class="px-6 py-5 border-b border-[#eee8dd]">
                            <h3 class="text-xl font-semibold text-[#242932]">
                                Perbandingan Spesifikasi
                            </h3>

                            <p class="text-sm text-[#68717e] mt-1">
                                Detail utama dari kedua kendaraan.
                            </p>
                        </div>


                        <div class="overflow-x-auto">

                            <table class="w-full min-w-[700px]">

                                <thead>
                                    <tr class="bg-[#faf7f1]">

                                        <th class="text-left px-6 py-4 text-xs uppercase tracking-wider font-semibold text-[#68717e] w-1/4">
                                            Spesifikasi
                                        </th>

                                        <th class="text-left px-6 py-4 text-sm font-semibold text-[#242932]">
                                            {{ $carOneData->name }}
                                        </th>

                                        <th class="text-left px-6 py-4 text-sm font-semibold text-[#242932]">
                                            {{ $carTwoData->name }}
                                        </th>

                                    </tr>
                                </thead>


                                <tbody class="divide-y divide-[#eee8dd]">

                                    {{-- BRAND --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Brand
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carOneData->brand?->name ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carTwoData->brand?->name ?? '-' }}
                                        </td>
                                    </tr>


                                    {{-- TYPE --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Tipe
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carOneData->type ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carTwoData->type ?? '-' }}
                                        </td>
                                    </tr>


                                    {{-- YEAR --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Tahun
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carOneData->year ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carTwoData->year ?? '-' }}
                                        </td>
                                    </tr>


                                    {{-- PRICE --}}
                                    <tr class="bg-[#fffaf0]">

                                        <td class="px-6 py-4 text-sm font-semibold text-[#68717e]">
                                            Harga
                                        </td>

                                        <td class="px-6 py-4 text-base font-semibold text-[#c58b16]">
                                            Rp {{ number_format($carOneData->price ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td class="px-6 py-4 text-base font-semibold text-[#c58b16]">
                                            Rp {{ number_format($carTwoData->price ?? 0, 0, ',', '.') }}
                                        </td>

                                    </tr>


                                    {{-- MILEAGE --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Kilometer
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carOneData->mileage !== null ? number_format($carOneData->mileage, 0, ',', '.') . ' km' : '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carTwoData->mileage !== null ? number_format($carTwoData->mileage, 0, ',', '.') . ' km' : '-' }}
                                        </td>
                                    </tr>


                                    {{-- TRANSMISSION --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Transmisi
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carOneData->transmission ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carTwoData->transmission ?? '-' }}
                                        </td>
                                    </tr>


                                    {{-- FUEL --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Bahan Bakar
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carOneData->fuel_type ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carTwoData->fuel_type ?? '-' }}
                                        </td>
                                    </tr>


                                    {{-- COLOR --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Warna
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carOneData->color ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#242932]">
                                            {{ $carTwoData->color ?? '-' }}
                                        </td>
                                    </tr>


                                    {{-- STATUS --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e]">
                                            Status
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#fff7e8] text-[#a8710d]">
                                                {{ ucfirst($carOneData->status ?? '-') }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#fff7e8] text-[#a8710d]">
                                                {{ ucfirst($carTwoData->status ?? '-') }}
                                            </span>
                                        </td>
                                    </tr>


                                    {{-- DESCRIPTION --}}
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-[#68717e] align-top">
                                            Deskripsi
                                        </td>

                                        <td class="px-6 py-4 text-sm leading-relaxed text-[#4f5865]">
                                            {{ $carOneData->description ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm leading-relaxed text-[#4f5865]">
                                            {{ $carTwoData->description ?? '-' }}
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                @elseif ($carOneData || $carTwoData)

                    {{-- ONE CAR SELECTED --}}
                    <div class="bg-white rounded-2xl border border-[#e5dfd3] p-8 text-center shadow-[0_10px_35px_rgba(36,41,50,0.06)]">

                        <div class="w-12 h-12 mx-auto rounded-full bg-[#fff7e8] flex items-center justify-center mb-4">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6 text-[#c58b16]"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 7h8m-8 4h8m-8 4h5m5-12H6a2 2 0 0 0-2 2v14l4-3h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z"
                                />
                            </svg>

                        </div>

                        <h3 class="text-lg font-semibold text-[#242932]">
                            Pilih satu kendaraan lagi
                        </h3>

                        <p class="text-sm text-[#68717e] mt-2">
                            Pilih kendaraan kedua untuk menampilkan perbandingan lengkap.
                        </p>

                    </div>

                @endif

            </div>
        </section>

    @else

        {{-- EMPTY STATE --}}
        <section class="px-6 sm:px-8 lg:px-12 pb-20">

            <div class="max-w-6xl mx-auto">

                <div class="border border-dashed border-[#d8cdbb] rounded-2xl bg-white/60 py-16 px-6 text-center">

                    <div class="w-16 h-16 mx-auto rounded-full bg-[#fff7e8] flex items-center justify-center mb-5">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-8 h-8 text-[#c58b16]"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 17H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-1m-5 0a3 3 0 1 0 6 0m-6 0H5m10 0h2a2 2 0 0 0 2-2v-2h2l-2-5h-4"
                            />
                        </svg>

                    </div>

                    <h2 class="font-serif text-2xl text-[#242932]">
                        Mulai Perbandingan
                    </h2>

                    <p class="max-w-lg mx-auto mt-2 text-sm text-[#68717e] leading-relaxed">
                        Pilih dua kendaraan dari daftar di atas untuk melihat perbandingan spesifikasi,
                        harga, transmisi, bahan bakar, dan detail lainnya.
                    </p>

                </div>

            </div>

        </section>

    @endif


    {{-- CTA --}}
    <section class="px-6 sm:px-8 lg:px-12 pb-16">

        <div class="max-w-6xl mx-auto">

            <div class="rounded-2xl bg-[#242932] px-8 py-10 md:px-12 md:py-12">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8">

                    <div>

                        <p class="text-xs uppercase tracking-[0.25em] text-[#d6a447] font-semibold mb-3">
                            Dream Culture
                        </p>

                        <h2 class="font-serif text-3xl md:text-4xl text-white">
                            Temukan kendaraan yang tepat.
                        </h2>

                        <p class="mt-3 text-sm md:text-base text-[#d7dbe0] max-w-xl leading-relaxed">
                            Bandingkan kendaraan pilihan Anda sebelum mengambil keputusan pembelian.
                        </p>

                    </div>

                    <a
                        href="{{ route('cars.new') }}"
                        class="inline-flex items-center justify-center gap-3 px-6 py-3 rounded-lg bg-[#c58b16] text-white font-semibold text-sm hover:bg-[#a8710d] transition whitespace-nowrap"
                    >
                        Lihat Koleksi Mobil
                        <span>→</span>
                    </a>

                </div>

            </div>

        </div>

    </section>

</div>