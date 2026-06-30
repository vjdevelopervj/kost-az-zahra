<section id="booking-form"
    class="w-full h-full fixed inset-0 bg-gray-800/50 backdrop-blur-sm z-50 flex items-center justify-center p-5 hidden">

    <div class="bg-pink-400 w-full max-w-lg rounded-2xl shadow-2xl p-8 relative flex flex-col gap-6">

        <button id="close-booking-form-btn" type="button"
            class="absolute top-5 right-5 text-gray-200 hover:text-pink-300 transition-all duration-300 ease-in-out cursor-pointer">
            <span class="material-icons">close</span>
        </button>

        <div class="text-center mb-2">
            <span class="material-icons text-5xl! text-pink-400 mb-2 bg-pink-200 rounded-2xl p-3">event_available</span>
            <h2 class="font-noto-serif-display font-bold text-3xl text-white">Booking Kamar</h2>
            <p class="font-poppins font-light text-sm text-gray-200 mt-1">Silakan lengkapi data penyewa di bawah ini.</p>
        </div>

        <div class="flex flex-col gap-2">
            <label for="nama" class="font-poppins font-medium text-gray-200 text-sm">Nama Lengkap</label>
            <div class="relative flex items-center">
                <span class="material-icons absolute left-4 text-gray-500">person</span>
                <input type="text" id="input-nama" name="nama" placeholder="Masukkan nama lengkap..."
                    class="w-full bg-pink-50 border border-white rounded-2xl py-3 pl-12 pr-4 font-poppins text-gray-500 focus:outline-none focus:border-pink-300 focus:ring-1 focus:ring-pink-300 transition-all duration-300 shadow-sm">
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <label for="nohp" class="font-poppins font-medium text-gray-200 text-sm">Nomor Handphone</label>
            <div class="relative flex items-center">
                <span class="material-icons absolute left-4 text-gray-500">phone</span>
                <input type="tel" id="input-nohp" name="nohp" placeholder="Contoh: 081234567890"
                    class="w-full bg-pink-50 border border-white rounded-2xl py-3 pl-12 pr-4 font-poppins text-gray-500 focus:outline-none focus:border-pink-300 focus:ring-1 focus:ring-pink-300 transition-all duration-300 shadow-sm">
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <label for="alamat" class="font-poppins font-medium text-gray-200 text-sm">Alamat Lengkap</label>
            <div class="relative flex items-start">
                <span class="material-icons absolute left-4 top-3 text-gray-500">location_on</span>
                <textarea id="input-alamat" name="alamat" rows="3" placeholder="Masukkan alamat asal penyewa..."
                    class="w-full bg-pink-50 border border-white rounded-2xl py-3 pl-12 pr-4 font-poppins text-gray-500 focus:outline-none focus:border-pink-300 focus:ring-1 focus:ring-pink-300 transition-all duration-300 shadow-sm resize-none"></textarea>
            </div>
        </div>

        <p id="booking-form-error" class="text-red-300 text-xs font-poppins hidden"></p>

        <div class="flex items-center justify-end gap-4 mt-4">
            <button id="cancel-booking-btn" type="button"
                class="px-6 py-2 border-2 border-white rounded-lg font-poppins font-medium text-white hover:bg-white hover:text-red-800 flex items-center gap-2 transition-all duration-300 cursor-pointer">
                <span class="material-icons text-sm">cancel</span> Batal
            </button>
            <button id="next-booking-btn" type="button"
                class="px-6 py-2 border-2 border-white rounded-lg font-poppins font-medium text-pink-400 bg-white hover:bg-pink-50 hover:border-white flex items-center gap-2 transition-all duration-300 shadow-md cursor-pointer">
                <span class="material-icons text-sm">keyboard_double_arrow_right</span> Next
            </button>
        </div>

    </div>
</section>
