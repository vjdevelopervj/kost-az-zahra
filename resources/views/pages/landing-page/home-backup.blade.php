<section id="home" class="w-full h-screen bg-cover bg-center flex flex-col justify-center gap-10 p-40"
    style="background-image: url('{{ asset('img/hero.png') }}')">
    <h1 class="font-noto-serif-display text-7xl font-bold text-white">
        <span>Temukan Kamar <br> Kost</span>
        <span class="text-pink-400">Nyaman <br></span>
        <span>Untuk Kamu</span>
    </h1>

    <p class="font-poppins font-light text-gray-200 text-2xl">
        Booking kamar kost jadi lebih mudah, cepat, dan aman <br>
        bersama Kost Az-Zahra
    </p>

    <div class="flex items-center justify-start gap-10 text-lg font-poppins">
        <button
            class="bg-pink-400 px-10 py-3 rounded-full cursor-pointer hover:bg-pink-500 text-gray-800 transition-all duration-300 ease-in-out">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>Cari Kamar Sekarang</span>
        </button>
        <button
            class="border-2 border-white text-white px-10 py-3 rounded-full cursor-pointer hover:bg-white hover:text-gray-800 transition-all duration-300 ease-in-out">
            <span>Pelajari Tentang Kost</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>

    <div class="grid grid-cols-3 w-fit gap-20">
        <div>
            <h1 class="text-3xl font-bold text-pink-400">29+</h1>
            <p class="text-gray-200 text-sm">Total Kamar</p>
        </div>
        <div>
            <h1 class="text-3xl font-bold text-pink-400">150+</h1>
            <p class="text-gray-200 text-sm">Penyewa</p>
        </div>
        <div>
            <h1 class="text-3xl font-bold text-pink-400">100%</h1>
            <p class="text-gray-200 text-sm">Kenyamanan</p>
        </div>
    </div>

    <div class="flex items-center justify-start gap-10 text-lg">
        <div class="flex items-center justify-start gap-3 bg-white p-3 rounded-2xl shadow-lg shadow-white">
            <div class="bg-pink-200 text-white rounded-lg size-10 flex items-center justify-center">
                <i class="fa-solid fa-person-dress text-pink-800"></i>
            </div>
            <h1>Khusus Putri</h1>
        </div>
        <div class="flex items-center justify-start gap-3 bg-white p-3 rounded-2xl shadow-lg shadow-white">
            <div class="bg-pink-200 text-white rounded-lg size-10 flex items-center justify-center">
                <i class="fa-solid fa-map-pin text-pink-800"></i>
            </div>
            <h1>Lokasi Dekat Kampus</h1>
        </div>
        <div class="flex items-center justify-start gap-3 bg-white p-3 rounded-2xl shadow-lg shadow-white">
            <div class="bg-pink-200 text-white rounded-lg size-10 flex items-center justify-center">
                <i class="fa-solid fa-money-bill text-pink-800"></i>
            </div>
            <h1>Mulai 500k/bulan</h1>
        </div>
    </div>
</section>
