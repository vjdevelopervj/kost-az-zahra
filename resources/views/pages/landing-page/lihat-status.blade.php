<style>
    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes float-r {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(10px);
        }
    }

    @keyframes spin-slow {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes pulse-slow {

        0%,
        100% {
            opacity: .5;
            transform: scale(1);
        }

        50% {
            opacity: .8;
            transform: scale(1.05);
        }
    }

    .anim-f1 {
        animation: float 6s ease-in-out infinite;
    }

    .anim-f2 {
        animation: float 7s ease-in-out infinite 1s;
    }

    .anim-f3 {
        animation: float 5s ease-in-out infinite 2s;
    }

    .anim-fr {
        animation: float-r 8s ease-in-out infinite;
    }

    .anim-sp {
        animation: spin-slow 15s linear infinite;
    }

    .anim-pu {
        animation: pulse-slow 5s ease-in-out infinite;
    }

    /* ── Ticket card ── */
    #result-card-inner {
        background: #fff;
        border-radius: 1.5rem;
        box-shadow: 0 20px 60px -10px rgba(236, 72, 153, .15);
        border: 1px solid #fce7f3;
        overflow: hidden;
    }

    /* Header — warna di-set via JS lewat inline style */
    #result-header {
        padding: 1.75rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        position: relative;
        overflow: hidden;
        /* default gradient */
        background: linear-gradient(135deg, #ec4899, #f43f5e);
    }

    #result-header::before {
        content: '';
        position: absolute;
        right: -3rem;
        top: -3rem;
        width: 10rem;
        height: 10rem;
        background: rgba(255, 255, 255, .1);
        border-radius: 9999px;
    }

    #result-header::after {
        content: '';
        position: absolute;
        right: 1rem;
        bottom: -2rem;
        width: 6rem;
        height: 6rem;
        background: rgba(255, 255, 255, .06);
        border-radius: 9999px;
    }

    .header-icon-wrap {
        width: 3rem;
        height: 3rem;
        flex-shrink: 0;
        background: rgba(255, 255, 255, .2);
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: .875rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
    }

    .header-kode-label {
        font-family: 'Poppins', sans-serif;
        font-size: .65rem;
        font-weight: 400;
        color: rgba(255, 255, 255, .65);
        letter-spacing: .12em;
        text-transform: uppercase;
        margin-bottom: .15rem;
    }

    .header-kode-value {
        font-family: 'Noto Serif Display', serif;
        font-size: 1.75rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: .05em;
        line-height: 1;
    }

    /* Status badge */
    #status-badge {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: .4rem;
        background: #fff;
        border-radius: 9999px;
        padding: .45rem 1rem .45rem .75rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .12);
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .78rem;
        position: relative;
        z-index: 10;
    }

    /* Ticket separator */
    .ticket-sep {
        position: relative;
        display: flex;
        align-items: center;
        padding: 0 1.5rem;
    }

    .ticket-sep::before,
    .ticket-sep::after {
        content: '';
        position: absolute;
        width: 1.5rem;
        height: 1.5rem;
        background: #fdf4ff;
        /* page bg warna */
        border-radius: 9999px;
        top: 50%;
        transform: translateY(-50%);
    }

    .ticket-sep::before {
        left: -.75rem;
    }

    .ticket-sep::after {
        right: -.75rem;
    }

    .ticket-sep-line {
        flex: 1;
        border-top: 2px dashed #fce7f3;
    }

    .ticket-sep-red .ticket-sep-line {
        border-color: #fecaca;
    }

    .ticket-sep-red::before,
    .ticket-sep-red::after {
        background: #fff1f2;
    }

    /* Body grid */
    .card-body {
        padding: 1.5rem 2rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 640px) {
        .card-body {
            grid-template-columns: 1fr;
        }

        .header-kode-value {
            font-size: 1.4rem;
        }

        #result-header {
            flex-wrap: wrap;
        }
    }

    /* Info rows */
    .info-row {
        display: flex;
        align-items: center;
        gap: .75rem;
        background: #fdf2f8;
        padding: .65rem 1rem;
        border-radius: .875rem;
    }

    .info-row .material-icons {
        color: #f472b6;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .info-row-label {
        font-family: 'Poppins', sans-serif;
        font-size: .65rem;
        color: #9ca3af;
    }

    .info-row-value {
        font-family: 'Poppins', sans-serif;
        font-size: .85rem;
        font-weight: 600;
        color: #1f2937;
    }

    /* Kamar badge */
    .kamar-badge {
        display: flex;
        align-items: center;
        gap: .875rem;
        padding: 1rem 1.25rem;
        border-radius: 1rem;
        background: linear-gradient(135deg, #ec4899, #f43f5e);
        box-shadow: 0 4px 16px rgba(236, 72, 153, .3);
    }

    .kamar-icon {
        width: 2.5rem;
        height: 2.5rem;
        flex-shrink: 0;
        background: rgba(255, 255, 255, .2);
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: .75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
    }

    /* Bill box */
    .bill-box {
        background: #f9fafb;
        border: 1px solid #f3f4f6;
        border-radius: 1rem;
        padding: 1rem 1.25rem;
    }

    .bill-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: 'Poppins', sans-serif;
    }

    .bill-row .label {
        font-size: .75rem;
        color: #6b7280;
    }

    .bill-row .value {
        font-size: .8rem;
        font-weight: 600;
        color: #1f2937;
    }

    .bill-divider {
        border-top: 2px dashed #e5e7eb;
        margin: .5rem 0;
    }

    .bill-total-label {
        font-size: .78rem;
        font-weight: 700;
        color: #374151;
    }

    .bill-total-value {
        font-size: 1.35rem;
        font-weight: 800;
        color: #ec4899;
    }

    /* Status info box */
    #status-info-box {
        display: flex;
        align-items: flex-start;
        gap: .75rem;
        border-radius: 1rem;
        padding: .875rem 1rem;
        border: 1px solid;
    }

    #status-info-box .material-icons {
        font-size: 1.1rem;
        flex-shrink: 0;
        margin-top: .1rem;
    }

    #status-info-text {
        font-family: 'Poppins', sans-serif;
        font-size: .75rem;
        line-height: 1.6;
    }

    /* Action buttons */
    .btn-wa {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .65rem 0;
        border-radius: .75rem;
        border: 2px solid #ec4899;
        color: #ec4899;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .8rem;
        transition: all .2s;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-wa:hover {
        background: #ec4899;
        color: #fff;
    }

    .btn-reset {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .65rem 0;
        border-radius: .75rem;
        background: #ec4899;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .8rem;
        box-shadow: 0 4px 12px rgba(236, 72, 153, .3);
        transition: all .2s;
        cursor: pointer;
        border: none;
    }

    .btn-reset:hover {
        background: #db2777;
    }

    /* Cancel footer */
    #cancel-section {
        display: none;
    }

    #cancel-section.visible {
        display: block;
    }

    .cancel-footer {
        padding: 1.25rem 2rem 1.5rem;
        background: #fff5f5;
    }

    .cancel-footer-title {
        display: flex;
        align-items: center;
        gap: .5rem;
        margin-bottom: .875rem;
    }

    .cancel-footer-title .material-icons {
        color: #ef4444;
        font-size: 1.1rem;
    }

    .cancel-footer-title span {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .85rem;
        color: #ef4444;
    }

    .cancel-footer-title .material-icons {
        font-family: 'Material Icons' !important;
    }

    .cancel-row {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
    }

    @media(max-width:540px) {
        .cancel-row {
            flex-direction: column;
        }
    }

    #cancel-alasan {
        flex: 1;
        width: 100%;
        padding: .65rem .875rem;
        border: 1.5px solid #fecaca;
        border-radius: .75rem;
        font-family: 'Poppins', sans-serif;
        font-size: .8rem;
        color: #374151;
        resize: none;
        outline: none;
        transition: border-color .2s;
        background: #fff;
    }

    #cancel-alasan:focus {
        border-color: #ef4444;
    }

    #cancel-alasan::placeholder {
        color: #d1d5db;
    }

    .btn-cancel {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: .4rem;
        padding: .65rem 1.25rem;
        background: #ef4444;
        color: #fff;
        border: none;
        border-radius: .75rem;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .8rem;
        box-shadow: 0 4px 12px rgba(239, 68, 68, .3);
        cursor: pointer;
        transition: all .2s;
    }

    .btn-cancel:hover {
        background: #dc2626;
    }

    .btn-cancel:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .cancel-note {
        font-family: 'Poppins', sans-serif;
        font-size: .68rem;
        color: #f87171;
        margin-top: .75rem;
    }
</style>

<section id="lihatstatus"
    class="relative w-full min-h-screen flex flex-col items-center py-20 px-5 gap-10 overflow-hidden bg-pink-50">

    {{-- BG blobs --}}
    <div class="absolute -top-10 -left-10 w-60 h-60 md:w-80 md:h-80 z-0 anim-pu pointer-events-none">
        <svg fill="currentColor" class="text-pink-200 opacity-40 w-full h-full" viewBox="0 0 200 200">
            <path
                d="M42.7,-73.4C54.5,-65.3,62.6,-51.7,70.2,-37.7C77.8,-23.7,85,-9.3,83.1,4.1C81.2,17.5,70.2,29.9,60.5,41.9C50.8,53.9,42.4,65.5,30.3,71.2C18.2,76.9,2.4,76.7,-12.3,73.1C-27,69.5,-40.6,62.5,-52.1,51.9C-63.6,41.3,-73,27.1,-77.5,11.2C-82,-4.7,-81.6,-22.3,-73.2,-35.6C-64.8,-48.9,-48.4,-57.9,-33.7,-64.8C-19,-71.7,-6,-76.5,4.6,-82.5C15.2,-88.5,30.9,-81.5,42.7,-73.4Z"
                transform="translate(100 100)" />
        </svg>
    </div>
    <div class="absolute -bottom-10 -right-10 w-60 h-60 md:w-88 md:h-88 z-0 anim-fr pointer-events-none">
        <svg fill="currentColor" class="text-pink-300 opacity-30 w-full h-full" viewBox="0 0 200 200">
            <path
                d="M48.8,-66.1C63.6,-57.1,76.2,-43.3,82,-27.1C87.8,-10.9,86.8,7.7,80.1,24.4C73.4,41.1,61,55.9,46.1,65C31.2,74.1,15.6,77.5,0.2,77.2C-15.2,76.9,-30.4,73,-43.5,63.8C-56.6,54.6,-67.6,40.1,-74.2,23.5C-80.8,6.9,-83,-11.8,-76.6,-28C-70.2,-44.2,-55.2,-57.9,-40.1,-66.8C-25,-75.7,-12.5,-79.8,1.9,-82.5C16.3,-85.2,34,-75.1,48.8,-66.1Z"
                transform="translate(100 100)" />
        </svg>
    </div>

    {{-- Judul --}}
    <div class="relative z-10 flex flex-col gap-3 max-w-2xl mt-10 text-center px-4">
        <svg class="absolute -top-4 -right-8 w-9 h-9 text-pink-400 anim-sp z-0" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41Z" />
        </svg>
        <h1 class="font-noto-serif-display text-gray-800 font-bold text-5xl md:text-6xl relative z-10">
            Lihat <span class="primary-gradient-to-right bg-clip-text text-transparent relative inline-block">
                Status Booking
                <svg class="absolute w-full h-3 -bottom-1 left-0 text-pink-300 -z-10" viewBox="0 0 200 12"
                    preserveAspectRatio="none">
                    <path d="M0 10 Q100 0 200 10 L200 12 L0 12Z" fill="currentColor" />
                </svg>
            </span> Kamu
        </h1>
        <p class="font-poppins font-light text-gray-500 text-base md:text-lg mt-1 z-10">
            Masukkan kode booking yang dikirim ke WhatsApp kamu untuk melihat detail pesananmu.
        </p>
    </div>

    {{-- Search --}}
    <div class="relative z-20 w-full max-w-lg mx-auto">
        <form id="search-form" onsubmit="showBookingResult(event)"
            class="flex items-center gap-2 p-1.5 rounded-full bg-white shadow-lg shadow-pink-200/40 border border-pink-100">
            <input type="search" id="booking-code" placeholder="Contoh: BK-12345" required
                class="flex-1 px-4 py-2 bg-transparent font-poppins text-sm text-gray-700 placeholder-gray-300 focus:outline-none">
            <button type="submit" id="search-btn"
                class="flex items-center cursor-pointer gap-2 px-5 py-2.5 rounded-full bg-pink-500 hover:bg-pink-600 text-white font-poppins font-semibold text-sm shadow-md shadow-pink-400/30 transition-all flex-shrink-0">
                <i id="search-icon" class="fa-solid fa-magnifying-glass text-xs"></i>
                <span id="search-text">Cari Pesanan</span>
            </button>
        </form>
    </div>

    {{-- Info cards --}}
    <div id="info-section" class="relative z-10 w-full max-w-3xl grid grid-cols-1 md:grid-cols-3 gap-4">
        <div
            class="anim-f1 bg-white/80 backdrop-blur-md p-5 rounded-2xl shadow-sm border border-pink-50 flex flex-col items-center text-center gap-3 hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
            <div
                class="absolute -right-3 -top-3 w-14 h-14 bg-pink-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-700">
            </div>
            <div
                class="size-10 bg-pink-100 text-pink-500 rounded-xl flex items-center justify-center group-hover:bg-pink-500 group-hover:text-white transition-all duration-300 relative z-10">
                <span class="material-icons" style="font-size:1.2rem">schedule</span>
            </div>
            <div class="relative z-10">
                <p class="font-poppins font-semibold text-gray-800 text-sm mb-0.5">Proses Verifikasi</p>
                <p class="font-poppins text-xs text-gray-400 leading-relaxed">Dikonfirmasi max 1×24 jam di hari kerja.
                </p>
            </div>
        </div>
        <div
            class="anim-f2 bg-white/80 backdrop-blur-md p-5 rounded-2xl shadow-sm border border-pink-50 flex flex-col items-center text-center gap-3 hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
            <div
                class="absolute -right-3 -top-3 w-14 h-14 bg-amber-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-700">
            </div>
            <div
                class="size-10 bg-amber-100 text-amber-500 rounded-xl flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 relative z-10">
                <span class="material-icons" style="font-size:1.2rem">help_outline</span>
            </div>
            <div class="relative z-10">
                <p class="font-poppins font-semibold text-gray-800 text-sm mb-0.5">Lupa Kode?</p>
                <p class="font-poppins text-xs text-gray-400 leading-relaxed">Cek riwayat pesan WhatsApp dari admin
                    kost.</p>
            </div>
        </div>
        <div
            class="anim-f3 bg-white/80 backdrop-blur-md p-5 rounded-2xl shadow-sm border border-pink-50 flex flex-col items-center text-center gap-3 hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
            <div
                class="absolute -right-3 -top-3 w-14 h-14 bg-blue-50 rounded-full opacity-60 group-hover:scale-150 transition-transform duration-700">
            </div>
            <div
                class="size-10 bg-blue-100 text-blue-500 rounded-xl flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white transition-all duration-300 relative z-10">
                <span class="material-icons" style="font-size:1.2rem">support_agent</span>
            </div>
            <div class="relative z-10">
                <p class="font-poppins font-semibold text-gray-800 text-sm mb-0.5">Butuh Bantuan</p>
                <p class="font-poppins text-xs text-gray-400 leading-relaxed">Hubungi admin via WhatsApp di jam kerja.
                </p>
            </div>
        </div>
    </div>

    {{-- Not found --}}
    <div id="not-found-card" class="hidden z-20 w-full max-w-sm">
        <div
            class="bg-white border border-red-100 rounded-2xl p-8 flex flex-col items-center text-center gap-3 shadow-lg">
            <div class="size-14 bg-red-50 text-red-400 rounded-full flex items-center justify-center">
                <span class="material-icons text-2xl">search_off</span>
            </div>
            <div>
                <p class="font-poppins font-bold text-gray-800 text-sm mb-1">Kode Tidak Ditemukan</p>
                <p id="not-found-msg" class="font-poppins text-xs text-gray-400">Pastikan kode yang kamu masukkan sudah
                    benar.</p>
            </div>
            <button onclick="resetSearch()"
                class="mt-1 px-6 py-2 rounded-full bg-pink-500 text-white font-poppins font-semibold text-sm hover:bg-pink-600 transition-all cursor-pointer">
                Coba Lagi
            </button>
        </div>
    </div>

    {{-- ═══════════ RESULT CARD ═══════════ --}}
    <div id="result-card" class="hidden z-20 w-full max-w-2xl"
        style="opacity:0;transform:translateY(2rem);transition:opacity .4s ease,transform .4s ease;">
        <div id="result-card-inner">

            {{-- Header --}}
            <div id="result-header">
                <div style="display:flex;align-items:center;gap:1rem;position:relative;z-index:10;">
                    <div class="header-icon-wrap">
                        <span class="material-icons" id="result-icon" style="font-size:1.5rem;">schedule</span>
                    </div>
                    <div>
                        <p class="header-kode-label">Kode Booking</p>
                        <p class="header-kode-value" id="display-code">#BK-00000</p>
                    </div>
                </div>
                <div id="status-badge">
                    <span class="material-icons" id="status-badge-icon" style="font-size:1rem;">hourglass_empty</span>
                    <span id="status-badge-text">Memuat...</span>
                </div>
            </div>

            {{-- Separator --}}
            <div class="ticket-sep" style="padding:0 1.5rem;">
                <div class="ticket-sep-line"></div>
            </div>

            {{-- Body --}}
            <div class="card-body">

                {{-- Kiri: penyewa + unit --}}
                <div style="display:flex;flex-direction:column;gap:1.25rem;">
                    <div>
                        <p
                            style="font-family:'Poppins',sans-serif;font-size:.65rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.75rem;">
                            Informasi Penyewa</p>
                        <div style="display:flex;flex-direction:column;gap:.5rem;">
                            <div class="info-row">
                                <span class="material-icons">person</span>
                                <div>
                                    <p class="info-row-label">Nama Lengkap</p>
                                    <p class="info-row-value" id="r-nama">-</p>
                                </div>
                            </div>
                            <div class="info-row">
                                <span class="material-icons">phone</span>
                                <div>
                                    <p class="info-row-label">Nomor WhatsApp</p>
                                    <p class="info-row-value" id="r-nohp">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p
                            style="font-family:'Poppins',sans-serif;font-size:.65rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.75rem;">
                            Detail Unit</p>
                        <div class="kamar-badge">
                            <div class="kamar-icon">
                                <i class="fa-solid fa-bed" style="font-size:1rem;"></i>
                            </div>
                            <div>
                                <p id="r-nomor-kamar"
                                    style="font-family:'Noto Serif Display',serif;font-weight:700;font-size:1.2rem;color:#fff;line-height:1.2;">
                                    Kamar -</p>
                                <p
                                    style="font-family:'Poppins',sans-serif;font-size:.7rem;color:rgba(255,255,255,.75);margin-top:.2rem;">
                                    <i class="fa-regular fa-calendar" style="margin-right:.25rem;"></i>Mulai: <span
                                        id="r-tanggal-masuk">-</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kanan: tagihan + info + actions --}}
                <div style="display:flex;flex-direction:column;gap:1rem;">
                    <div>
                        <p
                            style="font-family:'Poppins',sans-serif;font-size:.65rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.75rem;">
                            Rincian Tagihan</p>
                        <div class="bill-box">
                            <div class="bill-row" style="margin-bottom:.5rem;">
                                <span class="label">Harga Sewa / Bulan</span>
                                <span class="value" id="r-harga">-</span>
                            </div>
                            <div class="bill-row">
                                <span class="label">Metode</span>
                                <span id="r-metode"
                                    style="font-family:'Poppins',sans-serif;font-size:.7rem;font-weight:700;color:#ec4899;background:#fdf2f8;padding:.15rem .65rem;border-radius:9999px;border:1px solid #fce7f3;">-</span>
                            </div>
                            <div class="bill-divider"></div>
                            <div class="bill-row">
                                <span class="bill-total-label">DP Dibayar</span>
                                <span class="bill-total-value" id="r-dp">-</span>
                            </div>
                        </div>
                    </div>

                    <div id="status-info-box">
                        <span class="material-icons" id="status-info-icon">info</span>
                        <p id="status-info-text">Memuat...</p>
                    </div>

                    <div style="display:flex;gap:.75rem;">
                        <a id="wa-admin-btn" href="#" target="_blank" class="btn-wa">
                            <i class="fa-brands fa-whatsapp" style="font-size:1rem;"></i> Admin
                        </a>
                        <button type="button" onclick="resetSearch()" class="btn-reset">
                            <span class="material-icons" style="font-size:1rem;">search</span> Cari Lain
                        </button>
                    </div>
                </div>

            </div>{{-- /card-body --}}

            {{-- Cancel section --}}
            <div id="cancel-section">
                <div class="ticket-sep ticket-sep-red" style="padding:0 1.5rem;">
                    <div class="ticket-sep-line"></div>
                </div>
                <div class="cancel-footer">
                    <div class="cancel-footer-title">
                        <span class="material-icons">warning</span>
                        <span>Batalkan Booking</span>
                    </div>
                    <div class="cancel-row">
                        <textarea id="cancel-alasan" rows="2" placeholder="Alasan pembatalan (opsional)..."></textarea>
                        <button id="cancel-confirm-btn" type="button" class="btn-cancel" onclick="submitCancel()">
                            <span class="material-icons" style="font-size:1rem;">cancel</span>
                            Batalkan
                        </button>
                    </div>
                    <p class="cancel-note">⚠️ Pembatalan otomatis mengirim permintaan refund ke admin via WhatsApp.</p>
                </div>
            </div>

        </div>{{-- /result-card-inner --}}
    </div>{{-- /result-card --}}

</section>

<script>
    const CHECK_STATUS_URL = "{{ route('booking.checkStatus') }}";
    const CANCEL_URL = "{{ route('booking.cancel') }}";
    const CSRF_TOKEN = "{{ csrf_token() }}";
    const WA_ADMIN_NUMBER = "{{ config('services.fonnte.admin_wa', '6281234567890') }}";
    let currentKode = '';

    // Gunakan inline style untuk gradient — bukan Tailwind class dynamic
    const statusConfig = {
        pending: {
            headerBg: 'linear-gradient(135deg,#f59e0b,#f97316)',
            icon: 'hourglass_empty',
            badgeText: 'Menunggu Verifikasi',
            badgeIcon: 'hourglass_empty',
            badgeColor: '#d97706',
            badgeIconClr: '#f59e0b',
            infoBoxBg: '#eff6ff',
            infoBorder: '#bfdbfe',
            infoIcon: 'info',
            infoIconClr: '#3b82f6',
            infoTextClr: '#1d4ed8',
            infoText: 'Pembayaran kamu sedang diverifikasi admin. Harap tunggu maksimal 1×24 jam di hari kerja.',
        },
        approved: {
            headerBg: 'linear-gradient(135deg,#ec4899,#f43f5e)',
            icon: 'check_circle',
            badgeText: 'Lunas & Dikonfirmasi',
            badgeIcon: 'verified',
            badgeColor: '#059669',
            badgeIconClr: '#10b981',
            infoBoxBg: '#f0fdf4',
            infoBorder: '#bbf7d0',
            infoIcon: 'check_circle',
            infoIconClr: '#22c55e',
            infoTextClr: '#15803d',
            infoText: 'Pembayaran dikonfirmasi ✓ Tunjukkan halaman ini atau KTP kamu saat kedatangan.',
        },
        rejected: {
            headerBg: 'linear-gradient(135deg,#f87171,#f43f5e)',
            icon: 'cancel',
            badgeText: 'Booking Ditolak',
            badgeIcon: 'cancel',
            badgeColor: '#dc2626',
            badgeIconClr: '#ef4444',
            infoBoxBg: '#fef2f2',
            infoBorder: '#fecaca',
            infoIcon: 'error_outline',
            infoIconClr: '#ef4444',
            infoTextClr: '#b91c1c',
            infoText: 'Booking ini tidak dapat diproses. Silakan hubungi admin atau lakukan booking ulang.',
        },
        cancelled: {
            headerBg: 'linear-gradient(135deg,#9ca3af,#6b7280)',
            icon: 'block',
            badgeText: 'Dibatalkan',
            badgeIcon: 'block',
            badgeColor: '#6b7280',
            badgeIconClr: '#9ca3af',
            infoBoxBg: '#f9fafb',
            infoBorder: '#e5e7eb',
            infoIcon: 'info',
            infoIconClr: '#9ca3af',
            infoTextClr: '#6b7280',
            infoText: 'Booking ini telah dibatalkan. Admin akan menghubungimu untuk proses pengembalian dana.',
        },
    };

    async function showBookingResult(e) {
        e.preventDefault();
        const kode = document.getElementById('booking-code').value.trim().toUpperCase();
        if (!kode) return;
        currentKode = kode;
        setLoading(true);
        hideAll();
        try {
            const res = await fetch(`${CHECK_STATUS_URL}?kode=${encodeURIComponent(kode)}`);
            const data = await res.json();
            data.found ? renderResult(data.booking, data.can_cancel) : showNotFound(data.message);
        } catch (err) {
            showNotFound('Terjadi kesalahan koneksi. Coba lagi.');
            console.error(err);
        } finally {
            setLoading(false);
        }
    }

    function renderResult(b, canCancel) {
        const cfg = statusConfig[b.status] || statusConfig.pending;

        // Header — inline style, no Tailwind dynamic class
        document.getElementById('result-header').style.background = cfg.headerBg;
        document.getElementById('result-icon').textContent = cfg.icon;
        document.getElementById('display-code').textContent = '#' + b.kode;

        // Badge
        const badgeIcon = document.getElementById('status-badge-icon');
        const badgeText = document.getElementById('status-badge-text');
        document.getElementById('status-badge').style.color = cfg.badgeColor;
        badgeIcon.textContent = cfg.badgeIcon;
        badgeIcon.style.color = cfg.badgeIconClr;
        badgeText.textContent = cfg.badgeText;

        // Fields
        document.getElementById('r-nama').textContent = b.nama;
        document.getElementById('r-nohp').textContent = b.nohp;
        document.getElementById('r-nomor-kamar').textContent = 'Kamar ' + b.nomor_kamar;
        document.getElementById('r-tanggal-masuk').textContent = b.tanggal_masuk;
        document.getElementById('r-harga').textContent = b.harga;
        document.getElementById('r-metode').textContent = b.metode_pembayaran;
        document.getElementById('r-dp').textContent = b.jumlah_dibayar;

        // Info box — inline style
        const infoBox = document.getElementById('status-info-box');
        const infoIcon = document.getElementById('status-info-icon');
        const infoText = document.getElementById('status-info-text');
        infoBox.style.background = cfg.infoBoxBg;
        infoBox.style.borderColor = cfg.infoBorder;
        infoIcon.textContent = cfg.infoIcon;
        infoIcon.style.color = cfg.infoIconClr;
        infoText.style.color = cfg.infoTextClr;
        infoText.textContent = cfg.infoText;

        // WA button
        document.getElementById('wa-admin-btn').href =
            `https://wa.me/${WA_ADMIN_NUMBER}?text=Halo%20admin%2C%20saya%20ingin%20menanyakan%20booking%20*${b.kode}*`;

        // Cancel
        const cs = document.getElementById('cancel-section');
        if (canCancel) {
            cs.classList.add('visible');
            document.getElementById('cancel-alasan').value = '';
        } else {
            cs.classList.remove('visible');
        }

        // Show card
        const card = document.getElementById('result-card');
        card.classList.remove('hidden');
        requestAnimationFrame(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    }

    async function submitCancel() {
        const alasan = document.getElementById('cancel-alasan').value.trim();
        const btn = document.getElementById('cancel-confirm-btn');
        if (!confirm(`Yakin batalkan booking ${currentKode}?\n\nAdmin akan dihubungi untuk proses refund DP kamu.`))
            return;

        btn.innerHTML =
            '<span class="material-icons" style="font-size:1rem;animation:spin-slow .6s linear infinite;">autorenew</span> Memproses...';
        btn.disabled = true;

        try {
            const res = await fetch(CANCEL_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    kode: currentKode,
                    alasan
                }),
            });
            const data = await res.json();
            if (data.success) {
                const re = await fetch(`${CHECK_STATUS_URL}?kode=${encodeURIComponent(currentKode)}`);
                const rd = await re.json();
                if (rd.found) renderResult(rd.booking, rd.can_cancel);
                showToast('Booking dibatalkan. Admin akan menghubungimu untuk proses refund.', 'red');
            } else {
                alert('Gagal: ' + (data.message ?? 'Terjadi kesalahan.'));
            }
        } catch (err) {
            alert('Terjadi kesalahan koneksi.');
        } finally {
            btn.innerHTML = '<span class="material-icons" style="font-size:1rem;">cancel</span> Batalkan';
            btn.disabled = false;
        }
    }

    function showToast(msg, color) {
        const old = document.getElementById('app-toast');
        if (old) old.remove();
        const clr = color === 'red' ?
            {
                border: '#f87171',
                icon: '#ef4444',
                name: 'cancel'
            } :
            {
                border: '#34d399',
                icon: '#10b981',
                name: 'check_circle'
            };
        const t = document.createElement('div');
        t.id = 'app-toast';
        t.style.cssText =
            `position:fixed;bottom:1.5rem;left:50%;transform:translateX(-50%) translateY(1rem);background:#fff;border:2px solid ${clr.border};border-radius:1rem;padding:.875rem 1.25rem;box-shadow:0 10px 40px rgba(0,0,0,.12);font-family:'Poppins',sans-serif;font-size:.8rem;color:#374151;display:flex;align-items:center;gap:.75rem;z-index:9999;opacity:0;transition:opacity .4s,transform .4s;max-width:22rem;`;
        t.innerHTML =
            `<span class="material-icons" style="color:${clr.icon};font-size:1.1rem;">${clr.name}</span><span>${msg}</span>`;
        document.body.appendChild(t);
        requestAnimationFrame(() => {
            t.style.opacity = '1';
            t.style.transform = 'translateX(-50%) translateY(0)';
        });
        setTimeout(() => {
            t.style.opacity = '0';
            t.style.transform = 'translateX(-50%) translateY(1rem)';
            setTimeout(() => t.remove(), 400);
        }, 6000);
    }

    function showNotFound(msg) {
        document.getElementById('not-found-msg').textContent = msg || 'Kode booking tidak ditemukan.';
        document.getElementById('not-found-card').classList.remove('hidden');
    }

    function hideAll() {
        const card = document.getElementById('result-card');
        card.style.opacity = '0';
        card.style.transform = 'translateY(2rem)';
        card.classList.add('hidden');
        document.getElementById('not-found-card').classList.add('hidden');
        document.getElementById('info-section').classList.add('hidden');
    }

    function resetSearch() {
        const card = document.getElementById('result-card');
        card.style.opacity = '0';
        card.style.transform = 'translateY(2rem)';
        setTimeout(() => {
            card.classList.add('hidden');
            document.getElementById('not-found-card').classList.add('hidden');
            document.getElementById('info-section').classList.remove('hidden');
        }, 350);
        document.getElementById('booking-code').value = '';
        currentKode = '';
    }

    function setLoading(on) {
        document.getElementById('search-btn').disabled = on;
        document.getElementById('search-icon').className = on ? 'fa-solid fa-spinner fa-spin text-xs' :
            'fa-solid fa-magnifying-glass text-xs';
        document.getElementById('search-text').textContent = on ? 'Mencari...' : 'Cari Pesanan';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const inp = document.getElementById('booking-code');
        inp.addEventListener('input', () => {
            if (!inp.value.trim()) resetSearch();
        });
        inp.addEventListener('search', () => {
            if (!inp.value.trim()) resetSearch();
        });
    });
</script>
