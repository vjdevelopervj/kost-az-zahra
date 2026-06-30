<section id="booking" class="w-full h-screen bg-gray-800 px-40 gap-10 py-40 flex flex-col items-center">
    <div class="flex flex-col gap-5">
        <h1 class="font-noto-serif-display text-center text-emerald-100 font-bold text-6xl">Booking <span
                class="text-green-400">Kamar</span> & Lihat <br> <span class="text-green-400">Status</span> Booking Anda</h1>
        <p class="text-center text-lg font-poppins font-light text-gray-300">Klik kamar pada denah untuk melihat detail,
            lalu pesan jika tersedia</p>
    </div>

    <div class="flex items-center justify-center gap-10">
        <button
            class="bg-green-400 border-2 border-emerald-400 text-gray-800 hover:bg-green-400 hover:text-gray-800 transition-all duration-300 ease-in-out py-2 px-10 rounded-full text-lg font-poppins flex items-center justify-center gap-3 cursor-pointer">
            <i class="fa-solid fa-stairs"></i>
            <span>Lantai 1</span>
        </button>
        <button
            class="bg-transparent border-2 border-emerald-400 text-emerald-400 hover:bg-green-400 hover:text-gray-800 transition-all duration-300 ease-in-out py-2 px-10 rounded-full text-lg font-poppins flex items-center justify-center gap-3 cursor-pointer">
            <i class="fa-solid fa-stairs"></i>
            <span>Lantai 2</span>
        </button>
    </div>

    <div class="grid grid-cols-2 gap-5">
        @include('components.landing-page.denah-lantai-1')
        {{-- @include('components.landing-page.denah-lantai-2') --}}
        <div class="grid grid-cols-2 gap-5">
            @include('components.landing-page.rooms-view-card')
            @include('components.landing-page.lihat-status')
        </div>
    </div>
</section>
