<div id="rooms-view-card"
    class="bg-white/90 backdrop-blur-xl border border-white rounded-3xl overflow-hidden shadow-2xl shadow-pink-200/60 w-full relative animate-float-2 group">
    
    <svg class="absolute -bottom-10 -right-10 w-40 h-40 text-pink-50 opacity-[0.03] z-0 pointer-events-none group-hover:scale-110 transition-transform duration-700" fill="currentColor" viewBox="0 0 24 24">
        <path d="M20 9.5V7.5C20 6.12 18.88 5 17.5 5h-11C5.12 5 4 6.12 4 7.5v2C3.45 9.5 3 9.95 3 10.5v7C3 18.33 3.67 19 4.5 19h15c.83 0 1.5-.67 1.5-1.5v-7c0-.55-.45-1-1-1zm-14-2h12v2h-12v-2zm12 9.5h-12v-4h12v4z"/>
    </svg>

    <div class="flex flex-col p-6 gap-6 relative z-10">

        <div class="flex gap-4 items-center">
            <div class="text-2xl bg-primary text-white size-14 rounded-xl flex items-center justify-center shadow-md shadow-primary/30">
                <i class="fa-solid fa-bed"></i>
            </div>
            <div class="flex flex-col items-start justify-center">
                <h1 class="text-2xl font-bold font-noto-serif-display text-gray-800 tracking-tight">
                    <span>Kamar </span>
                    <span id="card-nomor-kamar" class="text-pink-500">-</span>
                </h1>
                <p id="card-status-label" class="text-sm text-gray-500 font-poppins font-light">
                    Pilih kamar pada denah
                </p>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            {{-- Gambar Utama --}}
            <div class="w-full h-56 sm:h-64 rounded-xl shadow-sm relative group/img overflow-hidden cursor-pointer border border-pink-50 bg-gray-100" onclick="openModal()">
                <img id="main-card-image" src="{{ asset('img/fake/br-1.jpeg') }}" alt="gambar-detail"
                    class="w-full h-full object-cover object-center transition-all duration-500 group-hover/img:scale-110">
                <div class="absolute inset-0 bg-gray-900/40 opacity-0 group-hover/img:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    <span class="text-white bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full font-poppins text-sm font-medium flex items-center gap-2 shadow-lg border border-white/30">
                        <span class="material-icons text-[18px]">zoom_in</span> Lihat Gambar
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-1">
            <div class="flex flex-col gap-5">
                
                {{-- Spesifikasi --}}
                <div class="bg-pink-50/50 p-3.5 rounded-xl border border-pink-100">
                    <h2 class="text-[11px] font-poppins font-bold text-gray-400 uppercase tracking-widest mb-2.5">Spesifikasi</h2>
                    <div id="card-spesifikasi-list" class="flex flex-col gap-2">
                        <p class="text-xs text-gray-400 italic">Pilih kamar terlebih dahulu</p>
                    </div>
                </div>

                {{-- Fasilitas --}}
                <div>
                    <h2 class="text-[11px] font-poppins font-bold text-gray-400 uppercase tracking-widest mb-2.5 px-1">Fasilitas Unit</h2>
                    <div id="card-fasilitas-list" class="flex flex-wrap items-center justify-start gap-2">
                        <p class="text-xs text-gray-400 italic px-1">Pilih kamar terlebih dahulu</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                {{-- Aturan Khusus --}}
                <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                    <h2 class="text-[11px] font-poppins font-bold text-gray-400 uppercase tracking-widest mb-2.5">Aturan Khusus</h2>
                    <div class="flex flex-col gap-2">
                        <div class="flex items-start gap-2 text-sm text-gray-600 font-poppins">
                            <span class="material-icons text-indigo-400 text-lg">reduce_capacity</span>
                            <p class="leading-snug text-xs sm:text-sm">Maksimal <span class="font-bold text-gray-800">1 orang</span>.</p>
                        </div>
                        <div class="flex items-start gap-2 text-sm text-gray-600 font-poppins">
                            <span class="material-icons text-red-400 text-lg">family_restroom</span>
                            <p class="leading-snug text-xs sm:text-sm">Dilarang bawa <span class="font-bold text-gray-800">lawan jenis</span>.</p>
                        </div>
                    </div>
                </div>

                {{-- Harga --}}
                <div class="flex flex-col mt-auto pt-3 border-t-2 border-dashed border-gray-200">
                    <h2 class="text-[11px] font-poppins font-bold text-gray-400 uppercase tracking-widest mb-1">Total Harga Sewa</h2>
                    <div class="flex items-end gap-2 text-emerald-600 font-poppins font-bold text-2xl">
                        <p>Rp <span id="card-harga">-</span></p>
                        <span class="text-xs text-gray-500 font-medium font-poppins mb-1">/bulan</span>
                    </div>
                </div>
            </div>
        </div>

        <button id="booking-sekarang-btn"
            class="mt-2 bg-mauve text-white cursor-pointer hover:bg-mauve-hover shadow-md shadow-mauve/30 transition-all duration-300 ease-in-out w-full py-3.5 flex items-center justify-center gap-2.5 text-base font-poppins font-bold rounded-xl hover:-translate-y-0.5 active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:shadow-none"
            disabled>
            <i class="fa-solid fa-bed"></i>
            <span id="booking-btn-text">Pilih kamar terlebih dahulu</span>
        </button>
    </div>
</div>

{{-- Modal Gambar --}}
<section id="image-modal" class="fixed inset-0 z-[60] bg-gray-900/90 backdrop-blur-lg hidden flex items-center justify-center p-5 sm:p-10 transition-opacity duration-300">
    <div class="absolute inset-0 cursor-pointer" onclick="closeModal()"></div>
    
    <div class="relative w-full max-w-5xl bg-transparent z-10 flex flex-col gap-4 animate-float-1">
        <button type="button" onclick="closeModal()"
            class="absolute -top-14 right-0 bg-white/10 hover:bg-pink-500 border border-white/20 text-white px-4 py-2 rounded-full transition-all duration-300 cursor-pointer flex items-center gap-2 font-poppins font-medium shadow-lg hover:shadow-pink-500/50 z-20">
            <span class="material-icons text-xl">close</span> Tutup
        </button>

        <div class="relative w-full h-[60vh] sm:h-[75vh] bg-black/60 rounded-3xl overflow-hidden group/modal border-2 border-white/10 shadow-[0_0_50px_-12px_rgba(236,72,153,0.5)] flex items-center justify-center">
            
            <img id="modal-image" src="{{ asset('img/fake/br-1.jpeg') }}" alt="modal-gambar"
                class="max-w-full max-h-full object-contain transition-opacity duration-300">

        </div>
    </div>
</section>

<script>
    let activeRoomId = null;
    let currentMainImageSrc = "{{ asset('img/fake/br-1.jpeg') }}"; 

    document.addEventListener("DOMContentLoaded", function() {
        const modalElement = document.getElementById('image-modal');
        if (modalElement) {
            document.body.appendChild(modalElement);
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeModal();
        }
    });

    function closeModal() {
        document.getElementById('image-modal').classList.add('hidden');
    }

    function openModal() {
        const modalImg = document.getElementById('modal-image');
        modalImg.src = currentMainImageSrc;
        document.getElementById('image-modal').classList.remove('hidden');
    }

    function formatTextToBadges(text, type) {
        if (!text || text.trim() === '') {
            return `<p class="text-xs text-gray-400 italic">Belum ada data</p>`;
        }

        let items = text.split(/,|\n/).map(item => item.trim()).filter(item => item.length > 0);
        let html = '';

        items.forEach(item => {
            if (type === 'spesifikasi') {
                html += `
                <div class="flex items-center gap-2.5 text-sm text-gray-700 font-poppins bg-white px-3 py-1.5 rounded-lg shadow-sm">
                    <div class="size-7 rounded-full bg-pink-100 text-pink-500 flex items-center justify-center"><i class="fa-solid fa-check text-xs"></i></div>
                    <p class="font-medium text-xs sm:text-sm">${item}</p>
                </div>`;
            } else if (type === 'fasilitas') {
                html += `
                <div class="flex items-center gap-2 bg-white border border-gray-100 shadow-sm px-3 py-1.5 rounded-full text-xs text-gray-600 font-poppins font-medium">
                    <i class="fa-solid fa-check text-cyan-500"></i> ${item}
                </div>`;
            }
        });

        return html;
    }

    // FUNGSI UNTUK MENANGKAP KLIK DARI TOMBOL DENAH (Memanfaatkan dataset)
    function handleRoomClick(btn) {
        showRoomCard(
            btn.dataset.id,
            btn.dataset.nomor,
            btn.dataset.status,
            btn.dataset.harga,
            btn.dataset.gambar,
            btn.dataset.spec,
            btn.dataset.fas
        );
    }

    function showRoomCard(id, nomor, status, harga, gambar, spesifikasi, fasilitas) {
        try {
            activeRoomId = id;

            // MENGHUBUNGKAN DENGAN APP.JS AGAR FORM BOOKING BERJALAN
            window.selectedKamar = { id: id, nomor: nomor, harga: harga };

            // 1. Update Input ID (DICEK DULU AGAR TIDAK ERROR NULL)
            const idInput = document.getElementById('id_kamar_booking');
            if (idInput) {
                idInput.value = id;
            }

            // Update Nomor & Harga
            const nomorEl = document.getElementById('card-nomor-kamar');
            if (nomorEl) nomorEl.innerText = nomor;

            const hargaEl = document.getElementById('card-harga');
            if (hargaEl) hargaEl.innerText = new Intl.NumberFormat('id-ID').format(harga);

            // 2. Update Gambar
            const mainImage = document.getElementById('main-card-image');
            if (mainImage) {
                if (gambar && gambar.trim() !== '') {
                    currentMainImageSrc = '/storage/' + gambar;
                } else {
                    currentMainImageSrc = "{{ asset('img/fake/br-1.jpeg') }}";
                }
                mainImage.src = currentMainImageSrc;
            }

            // 3. Update Spesifikasi & Fasilitas
            const specList = document.getElementById('card-spesifikasi-list');
            if (specList) specList.innerHTML = formatTextToBadges(spesifikasi, 'spesifikasi');

            const fasList = document.getElementById('card-fasilitas-list');
            if (fasList) fasList.innerHTML = formatTextToBadges(fasilitas, 'fasilitas');

            // 4. Update Status & Tombol
            const statusLabel = document.getElementById('card-status-label');
            const bookingBtn  = document.getElementById('booking-sekarang-btn');
            const bookingText = document.getElementById('booking-btn-text');

            if (status === 'Booking') {
                if (statusLabel) statusLabel.innerHTML = '<span class="bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-wider inline-flex items-center gap-1 mt-1"><span class="material-icons text-[12px]">warning</span> Diproses</span>';
                if (bookingBtn) bookingBtn.disabled = true;
                if (bookingText) bookingText.innerText = 'Kamar Sedang Dibooking';
            } else if (status === 'Terisi') {
                if (statusLabel) statusLabel.innerHTML = '<span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-wider inline-flex items-center gap-1 mt-1"><span class="material-icons text-[12px]">person</span> Terisi</span>';
                if (bookingBtn) bookingBtn.disabled = true;
                if (bookingText) bookingText.innerText = 'Kamar Sudah Terisi';
            } else {
                if (statusLabel) statusLabel.innerHTML = '<span class="bg-emerald-100 text-emerald-600 px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-wider inline-flex items-center gap-1 mt-1"><span class="material-icons text-[12px]">check_circle</span> Tersedia</span>';
                if (bookingBtn) bookingBtn.disabled = false;
                if (bookingText) bookingText.innerText = 'Lanjut Booking Sekarang';
            }

            // 5. Animasi pop-up ringan
            const card = document.getElementById('rooms-view-card');
            if (card) {
                card.classList.add('scale-[1.02]');
                setTimeout(() => card.classList.remove('scale-[1.02]'), 200);
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }

        } catch (error) {
            console.error("Terjadi error saat merender card kamar:", error);
        }
    }
</script>