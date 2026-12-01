<div class="min-h-screen bg-[#f8f4ec]">

    {{-- HEADER --}}
    <section class="pt-20 pb-12 text-center">

        <p class="text-xs tracking-[0.45em] uppercase text-[#c58b16] font-semibold">
            Negotiation Service
        </p>

        <h1 class="mt-4 text-4xl md:text-5xl font-serif-luxury text-[#242932] leading-tight">
            Ajukan Penawaran Kendaraan
        </h1>

        <p class="mt-5 text-[#64748b] text-base md:text-lg">
            Sampaikan penawaran terbaik Anda dan tim kami akan membantu proses negosiasi.
        </p>

    </section>



    {{-- FORM --}}
    <section class="max-w-5xl mx-auto px-6 pb-24">


        @if(session()->has('success'))

            <div class="mb-8 rounded-xl bg-green-50 border border-green-200 px-6 py-4 text-green-700">
                {{ session('success') }}
            </div>

        @endif



        <div class="bg-white rounded-3xl border border-[#c58b16]/20 shadow-[0_20px_50px_rgba(36,41,50,0.08)] p-8 md:p-12">


            <div class="grid md:grid-cols-2 gap-x-10 gap-y-8">


                {{-- CAR --}}
                <div>

                    <label class="block mb-3 text-sm tracking-wide uppercase text-[#242932] font-semibold">
                        Kendaraan
                    </label>


                    <select
                        wire:model="car_id"
                        class="w-full rounded-xl border border-[#d6d3d1] bg-[#faf9f6] px-5 py-4 text-[#242932] focus:border-[#c58b16] focus:ring-[#c58b16]"
                    >

                        <option value="">
                            Pilih kendaraan
                        </option>


                        @foreach($cars as $car)

                            <option value="{{ $car->id }}">
                                {{ $car->name }}
                            </option>

                        @endforeach


                    </select>


                </div>




                {{-- NAME --}}
                <div>

                    <label class="block mb-3 text-sm tracking-wide uppercase text-[#242932] font-semibold">
                        Nama Lengkap
                    </label>


                    <input
                        wire:model="customer_name"
                        type="text"
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-xl border border-[#d6d3d1] bg-[#faf9f6] px-5 py-4 text-[#242932] placeholder:text-gray-400 focus:border-[#c58b16] focus:ring-[#c58b16]"
                    >

                </div>




                {{-- PHONE --}}
                <div>

                    <label class="block mb-3 text-sm tracking-wide uppercase text-[#242932] font-semibold">
                        Nomor WhatsApp
                    </label>


                    <input
                        wire:model="phone"
                        type="text"
                        placeholder="0812xxxxxxx"
                        class="w-full rounded-xl border border-[#d6d3d1] bg-[#faf9f6] px-5 py-4 text-[#242932] placeholder:text-gray-400 focus:border-[#c58b16] focus:ring-[#c58b16]"
                    >

                </div>




                {{-- PRICE --}}
                <div>

                    <label class="block mb-3 text-sm tracking-wide uppercase text-[#242932] font-semibold">
                        Harga Penawaran
                    </label>


                    <input
                        wire:model="offer_price"
                        type="number"
                        placeholder="Contoh : 500000000"
                        class="w-full rounded-xl border border-[#d6d3d1] bg-[#faf9f6] px-5 py-4 text-[#242932] placeholder:text-gray-400 focus:border-[#c58b16] focus:ring-[#c58b16]"
                    >

                </div>


            </div>




            {{-- MESSAGE --}}
            <div class="mt-8">


                <label class="block mb-3 text-sm tracking-wide uppercase text-[#242932] font-semibold">
                    Pesan Negosiasi
                </label>


                <textarea
                    wire:model="reason"
                    rows="5"
                    placeholder="Tuliskan informasi tambahan mengenai penawaran Anda..."
                    class="w-full rounded-xl border border-[#d6d3d1] bg-[#faf9f6] px-5 py-4 text-[#242932] placeholder:text-gray-400 focus:border-[#c58b16] focus:ring-[#c58b16]"
                ></textarea>


            </div>




            {{-- BUTTON --}}
            <div class="mt-10 flex justify-end">


                <button
                    wire:click="submit"
                    class="px-10 py-4 rounded-xl bg-[#c58b16] text-white font-semibold tracking-wide hover:bg-[#a8710d] transition shadow-lg"
                >

                    Kirim Penawaran →

                </button>


            </div>



        </div>


    </section>


</div>