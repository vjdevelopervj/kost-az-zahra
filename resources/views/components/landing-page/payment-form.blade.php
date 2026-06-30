<section id="payment-form"
    class="w-full h-full fixed inset-0 bg-gray-800/50 backdrop-blur-sm z-50 flex items-center justify-center p-5 hidden">

    <form id="form-data-payment" action="{{ route('booking.payment') }}" method="POST"
        class="w-full max-w-4xl bg-pink-50 rounded-2xl shadow-2xl overflow-hidden grid grid-cols-2 relative">
        @csrf

        {{-- Data penyewa (diisi JS dari booking form) --}}
        <input type="hidden" name="nama"    id="pay_nama_input">
        <input type="hidden" name="nohp"    id="pay_nohp_input">
        <input type="hidden" name="alamat"  id="pay_alamat_input">
        <input type="hidden" name="id_kamar" id="pay_id_kamar">

        {{-- Kolom Kiri: Detail Tagihan --}}
        <div class="p-8 flex flex-col justify-between h-full">
            <div>
                <h2 class="font-noto-serif-display font-bold text-2xl text-pink-400 mb-6 flex items-center gap-2">
                    <span class="material-icons">receipt_long</span> Detail Tagihan
                </h2>

                {{-- Data Penyewa --}}
                <div class="flex flex-col gap-3 mb-6">
                    <h3 class="font-poppins font-semibold text-pink-400 text-sm border-b border-gray-300 pb-1">Data Penyewa</h3>
                    <div class="flex items-start gap-3 mt-2">
                        <span class="material-icons text-gray-500 text-lg">person</span>
                        <p id="pay_nama_display" class="font-poppins text-gray-500 text-sm">-</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-icons text-gray-500 text-lg">phone</span>
                        <p id="pay_nohp_display" class="font-poppins text-gray-500 text-sm">-</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-icons text-gray-500 text-lg">location_on</span>
                        <p id="pay_alamat_display" class="font-poppins text-gray-500 text-sm">-</p>
                    </div>
                </div>

                {{-- Rincian Pembayaran --}}
                <div class="flex flex-col gap-3">
                    <h3 class="font-poppins font-semibold text-pink-400 text-sm border-b border-gray-300 pb-1">Rincian Pembayaran</h3>
                    <div class="flex justify-between items-center mt-2">
                        <p class="font-poppins text-gray-500 text-sm">Kamar</p>
                        <p id="pay_nomor_kamar" class="font-poppins text-gray-500 text-sm font-medium">-</p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="font-poppins text-gray-500 text-sm">Harga per Bulan</p>
                        <p class="font-poppins text-gray-500 text-sm font-medium">Rp <span id="pay_harga_display">-</span></p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="font-poppins text-gray-500 text-sm">DP (30%)</p>
                        <p class="font-poppins text-gray-500 text-sm font-medium">Rp <span id="pay_dp_display">-</span></p>
                    </div>
                    <div class="border-t border-dashed border-gray-400 my-2"></div>
                    <div class="flex justify-between items-center">
                        <p class="font-poppins text-pink-400 text-base font-bold">Total DP Dibayar</p>
                        <p class="font-poppins text-pink-400 text-base font-bold">Rp <span id="pay_total_display">-</span></p>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-5">
                <button id="back-payment-btn" type="button"
                    class="w-full py-2.5 rounded-lg font-poppins font-medium text-pink-50 bg-pink-400 border-2 border-pink-400 hover:bg-pink-500 hover:border-pink-500 transition-all duration-300 cursor-pointer flex items-center justify-center gap-2">
                    <span class="material-icons text-sm">arrow_back</span> Kembali
                </button>
                <button id="cancel-payment-btn" type="button"
                    class="w-full py-2.5 rounded-lg font-poppins font-medium text-red-800 bg-transparent border-2 border-red-800 hover:bg-red-800 hover:text-red-50 transition-all duration-300 cursor-pointer flex items-center justify-center gap-2">
                    <span class="material-icons text-sm">close</span> Batal
                </button>
            </div>
        </div>

        {{-- Kolom Kanan: QRIS --}}
        <div class="bg-pink-400 p-8 flex flex-col items-center justify-center text-center relative">
            <button id="close-payment-form-btn" type="button"
                class="absolute top-4 right-4 text-pink-50/70 hover:text-white transition-all duration-300 cursor-pointer">
                <span class="material-icons">close</span>
            </button>

            <h2 class="font-noto-serif-display font-bold text-2xl text-pink-50 mb-2">Scan QRIS</h2>
            <p class="font-poppins text-pink-50/80 text-sm mb-6 font-light">Gunakan aplikasi M-Banking atau e-Wallet untuk menyelesaikan pembayaran.</p>

            <div class="bg-white p-4 rounded-xl shadow-lg mb-6">
                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg"
                    alt="QRIS Code" class="w-48 h-48 object-cover">
            </div>

            <div class="flex items-center gap-2 text-pink-50 mb-8">
                <span class="material-icons animate-pulse text-yellow-300">hourglass_empty</span>
                <p class="font-poppins text-sm font-light">Menunggu pembayaran...</p>
            </div>

            <button id="confirm-payment-btn" type="submit"
                class="w-full py-2.5 rounded-lg font-poppins font-medium text-pink-400 bg-pink-50 hover:bg-white transition-all duration-300 shadow-md cursor-pointer flex items-center justify-center gap-2">
                <span class="material-icons text-sm">verified</span> Konfirmasi Pembayaran
            </button>
        </div>

    </form>
</section>
