<div class="bg-emerald-50 rounded-2xl">
    <div class="flex flex-col p-3 gap-3">
        <div class="flex gap-3 items-center">
            <div class="text-2xl bg-emerald-800 text-green-400 size-12 p-6 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-bed"></i>
            </div>
            <div class="flex flex-col items-start justify-center">
                <h1 class="text-lg font-bold font-poppins text-emerald-800">
                    <span>Kamar - </span>
                    <span>B10</span>
                </h1>
                <p class="text-sm text-gray-500">Detail kamar</p>
            </div>
        </div>

        <div class="grid grid-rows-2">
            <div class="w-full h-full overflow-hidden">
                <img src="{{ asset('img/hero.jpg') }}" alt="gambar-detail"
                    class="w-full h-full object-cover object-center rounded-2xl">
            </div>

            <div class="w-full h-full flex flex-col gap-2 p-3">
                <h1 class="text-lg font-poppins font-bold">Spesifikasi tipe kamar</h1>

                <div class="flex items-center gap-3 text-sm text-gray-600 font-poppins font-light">
                    <i class="fa-solid fa-cube"></i>
                    <p>3.5 x 3</p>
                </div>

                <div class="flex items-center gap-3 text-sm text-gray-600 font-poppins font-light">
                    <span class="material-icons">
                        flash_off
                    </span>
                    <p>Tidak Termasuk Listrik</p>
                </div>

                <h1 class="text-lg font-poppins font-bold">Spesifikasi tipe kamar</h1>

                <div class="flex items-center justify-center gap-5">
                    <div
                        class="flex flex-col items-center justify-center gap-2 text-sm text-gray-600 font-poppins font-light">
                        <div class="flex items-center justify-center size-10 text-lg bg-gray-300 rounded-full">
                            <i class="fa-solid fa-fan"></i>
                        </div>
                        <p>Kipas</p>
                    </div>
                    <div
                        class="flex flex-col items-center justify-center gap-2 text-sm text-gray-600 font-poppins font-light">
                        <div class="flex items-center justify-center size-10 text-lg bg-gray-300 rounded-full">
                            <span class="material-icons">
                                wifi
                            </span>
                        </div>
                        <p>WiFi</p>
                    </div>
                    <div
                        class="flex flex-col items-center justify-center gap-2 text-sm text-gray-600 font-poppins font-light">
                        <div class="flex items-center justify-center size-10 text-lg bg-gray-300 rounded-full">
                            <span class="material-icons">
                                table_restaurant
                            </span>
                        </div>
                        <p>Meja</p>
                    </div>
                    <div
                        class="flex flex-col items-center justify-center gap-2 text-sm text-gray-600 font-poppins font-light">
                        <div class="flex items-center justify-center size-10 text-lg bg-gray-300 rounded-full">
                            <span class="material-icons">
                                chair
                            </span>
                        </div>
                        <p>Kursi</p>
                    </div>
                    <div
                        class="flex flex-col items-center justify-center gap-2 text-sm text-gray-600 font-poppins font-light">
                        <div class="flex items-center justify-center size-10 text-lg bg-gray-300 rounded-full">
                            <span class="material-icons">
                                checkroom
                            </span>
                        </div>
                        <p>Lemari</p>
                    </div>
                </div>
            </div>
        </div>
        <button
            class="bg-gray-800 text-gray-100 cursor-pointer hover:bg-gray-700 transition-all duration-300 ease-in-out w-full h-12 flex items-center justify-center gap-3 text-lg font-poppins rounded-2xl">
            <i class="fa-solid fa-bed"></i>
            <span>Booking Sekarang</span>
        </button>
    </div>
</div>
