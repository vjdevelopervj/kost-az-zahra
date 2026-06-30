document.addEventListener("DOMContentLoaded", function () {
    const tabLantai1 = document.getElementById("tab-lantai-1");
    const tabLantai2 = document.getElementById("tab-lantai-2");

    const denahLantai1 = document.getElementById("denah-lantai-1");
    const denahLantai2 = document.getElementById("denah-lantai-2");

    const bookingSekarangBtn = document.getElementById("booking-sekarang-btn");
    const bookingForm        = document.getElementById("booking-form");
    const closeBookingFormBtn= document.getElementById("close-booking-form-btn");
    const cancelBookingBtn   = document.getElementById("cancel-booking-btn");

    const paymentForm        = document.getElementById("payment-form");
    const closePaymentFormBtn= document.getElementById("close-payment-form-btn");
    const cancelPaymentBtn   = document.getElementById("cancel-payment-btn");
    const backPaymentBtn     = document.getElementById("back-payment-btn");

    const formDataPayment    = document.getElementById("form-data-payment");
    const nextBtn            = document.getElementById("next-booking-btn");
    const errorMsg           = document.getElementById("booking-form-error");

    // ─── STATE ───────────────────────────────────────────────────────
    // Simpan di window agar bisa dibaca/diset oleh rooms-view-card.blade.php
    window.selectedKamar = { id: null, nomor: null, harga: 0 };

    // ─── HELPER ──────────────────────────────────────────────────────
    function formatRupiah(angka) {
        return new Intl.NumberFormat("id-ID").format(angka);
    }

    function resetBookingForm() {
        const inputNama   = document.getElementById("input-nama");
        const inputNohp   = document.getElementById("input-nohp");
        const inputAlamat = document.getElementById("input-alamat");
        if (inputNama)   inputNama.value   = "";
        if (inputNohp)   inputNohp.value   = "";
        if (inputAlamat) inputAlamat.value = "";
        if (errorMsg) {
            errorMsg.textContent = "";
            errorMsg.classList.add("hidden");
        }
    }

    // ─── UPDATE DENAH TANPA RELOAD ───────────────────────────────────
    function updateDenahKamar(idKamar) {
        const buttons = document.querySelectorAll(`button[data-id='${idKamar}']`);
        buttons.forEach(btn => {
            btn.dataset.status = "Booking";
            btn.classList.remove(
                "border-pink-200", "bg-white", "text-pink-500",
                "hover:bg-pink-500", "hover:text-white",
                "hover:shadow-pink-400/50", "hover:border-pink-500"
            );
            btn.classList.add(
                "border-yellow-200", "bg-yellow-50/80", "text-yellow-600",
                "hover:bg-yellow-400", "hover:text-white",
                "hover:shadow-yellow-300/50"
            );
        });

        if (window.selectedKamar.id == idKamar) {
            const statusLabel = document.getElementById("card-status-label");
            const bookingBtn  = document.getElementById("booking-sekarang-btn");
            const bookingText = document.getElementById("booking-btn-text");
            if (statusLabel) statusLabel.innerHTML = '<span class="bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-wider inline-flex items-center gap-1 mt-1"><span class="material-icons text-[12px]">warning</span> Diproses</span>';
            if (bookingBtn)  bookingBtn.disabled   = true;
            if (bookingText) bookingText.innerText = "Kamar Sedang Dibooking";
        }
    }

    // ─── HANDLE ROOM CLICK ───────────────────────────────────────────
    // Delegasikan semua rendering ke showRoomCard() di rooms-view-card.blade.php
    // app.js hanya sync state window.selectedKamar
    window.handleRoomClick = function (btn) {
        const id    = btn.dataset.id;
        const nomor = btn.dataset.nomor;
        const harga = parseFloat(btn.dataset.harga);

        // Sync state global agar booking form bisa baca
        window.selectedKamar = { id, nomor, harga };

        // Panggil showRoomCard dari rooms-view-card.blade.php untuk render detail
        if (typeof showRoomCard === "function") {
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
    };

    // ─── TAB CLASSES ─────────────────────────────────────────────────
    const activeTabClasses   = ["bg-mauve", "border-transparent", "text-white", "shadow-lg", "shadow-mauve/30"];
    const inactiveTabClasses = ["bg-white/60", "backdrop-blur-md", "border-mauve", "text-mauve", "hover:bg-mauve/5", "shadow-sm"];

    function setActiveTab(activeBtn, inactiveBtn) {
        activeBtn.classList.remove(...inactiveTabClasses);
        inactiveBtn.classList.remove(...activeTabClasses);
        activeBtn.classList.add(...activeTabClasses);
        inactiveBtn.classList.add(...inactiveTabClasses);
    }

    // ─── TAB LANTAI ──────────────────────────────────────────────────
    if (tabLantai1) {
        tabLantai1.addEventListener("click", function () {
            denahLantai1.classList.remove("hidden");
            denahLantai2.classList.add("hidden");
            setActiveTab(tabLantai1, tabLantai2);
        });
    }

    if (tabLantai2) {
        tabLantai2.addEventListener("click", function () {
            denahLantai1.classList.add("hidden");
            denahLantai2.classList.remove("hidden");
            setActiveTab(tabLantai2, tabLantai1);
        });
    }

    // ─── BUKA BOOKING FORM ───────────────────────────────────────────
    if (bookingSekarangBtn) {
        bookingSekarangBtn.addEventListener("click", function () {
            if (!window.selectedKamar.id) return;
            resetBookingForm();
            bookingForm.classList.remove("hidden");
        });
    }

    if (closeBookingFormBtn) {
        closeBookingFormBtn.addEventListener("click", function () {
            bookingForm.classList.add("hidden");
        });
    }

    if (cancelBookingBtn) {
        cancelBookingBtn.addEventListener("click", function () {
            bookingForm.classList.add("hidden");
        });
    }

    // ─── STEP 1: NEXT → validasi JS, pindah ke payment form ─────────
    if (nextBtn) {
        nextBtn.addEventListener("click", function () {
            // Selalu baca dari window.selectedKamar (di-set showRoomCard)
            const kamar  = window.selectedKamar;
            const nama   = document.getElementById("input-nama")?.value.trim();
            const nohp   = document.getElementById("input-nohp")?.value.trim();
            const alamat = document.getElementById("input-alamat")?.value.trim();

            if (!nama || !nohp || !alamat) {
                if (errorMsg) {
                    errorMsg.textContent = "Semua field wajib diisi.";
                    errorMsg.classList.remove("hidden");
                }
                return;
            }

            if (!/^[0-9]{8,15}$/.test(nohp)) {
                if (errorMsg) {
                    errorMsg.textContent = "Nomor handphone tidak valid (8–15 digit angka).";
                    errorMsg.classList.remove("hidden");
                }
                return;
            }

            const dp = Math.round(kamar.harga * 0.3);

            document.getElementById("pay_nama_input").value   = nama;
            document.getElementById("pay_nohp_input").value   = nohp;
            document.getElementById("pay_alamat_input").value = alamat;
            document.getElementById("pay_id_kamar").value     = kamar.id;

            document.getElementById("pay_nama_display").innerText   = nama;
            document.getElementById("pay_nohp_display").innerText   = nohp;
            document.getElementById("pay_alamat_display").innerText = alamat;
            document.getElementById("pay_nomor_kamar").innerText    = "Kamar " + kamar.nomor;
            document.getElementById("pay_harga_display").innerText  = formatRupiah(kamar.harga);
            document.getElementById("pay_dp_display").innerText     = formatRupiah(dp);
            document.getElementById("pay_total_display").innerText  = formatRupiah(dp);

            bookingForm.classList.add("hidden");
            paymentForm.classList.remove("hidden");
        });
    }

    // ─── STEP 2: SUBMIT → kirim ke server ────────────────────────────
    if (formDataPayment) {
        formDataPayment.addEventListener("submit", function (e) {
            e.preventDefault();

            const confirmBtn   = document.getElementById("confirm-payment-btn");
            const originalHTML = confirmBtn.innerHTML;

            confirmBtn.innerHTML = `<span class="material-icons text-sm animate-spin">autorenew</span> Memproses...`;
            confirmBtn.disabled  = true;

            const bookedKamarId = window.selectedKamar.id;
            const formData      = new FormData(this);

            fetch(this.getAttribute("action"), {
                method: "POST",
                body: formData,
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": this.querySelector('input[name="_token"]').value,
                },
            })
                .then((response) => {
                    if (!response.ok) throw new Error("Server error: " + response.status);
                    return response.json();
                })
                .then((data) => {
                    if (data.success) {
                        paymentForm.classList.add("hidden");
                        resetBookingForm();

                        // Update denah tanpa reload
                        updateDenahKamar(bookedKamarId);
                        window.selectedKamar = { id: null, nomor: null, harga: 0 };

                        const waInfo = data.wa_sent
                            ? "Kode booking dikirim ke WhatsApp kamu."
                            : "Booking berhasil! Catat kode booking kamu.";

                        showToastWithCode(`Booking berhasil! ${waInfo}`, data.kode_booking);
                    } else {
                        alert("Gagal: " + (data.message ?? "Terjadi kesalahan."));
                    }
                })
                .catch((err) => {
                    console.error(err);
                    alert("Terjadi kesalahan, cek console F12.");
                })
                .finally(() => {
                    confirmBtn.innerHTML = originalHTML;
                    confirmBtn.disabled  = false;
                });
        });
    }

    // ─── TOAST + KODE BOOKING ────────────────────────────────────────
    function showToastWithCode(message, kodeBooking) {
        const existing = document.getElementById("booking-toast");
        if (existing) existing.remove();

        const toast = document.createElement("div");
        toast.id = "booking-toast";
        toast.className = [
            "fixed", "bottom-6", "left-1/2", "-translate-x-1/2",
            "bg-white", "border-2", "border-emerald-500",
            "text-gray-800", "px-6", "py-4",
            "rounded-2xl", "shadow-2xl", "shadow-emerald-200/60",
            "text-sm", "font-poppins", "z-[999]",
            "flex", "flex-col", "gap-2", "items-center",
            "transition-all", "duration-500", "opacity-0", "translate-y-4",
            "min-w-[280px]", "max-w-xs"
        ].join(" ");

        toast.innerHTML = `
            <div class="flex items-center gap-2 text-emerald-600 font-semibold">
                <span class="material-icons text-base">check_circle</span>
                ${message}
            </div>
            ${kodeBooking ? `
            <div class="flex items-center gap-2 bg-pink-50 border border-pink-200 rounded-xl px-4 py-2 w-full justify-between mt-1">
                <div>
                    <p class="text-xs text-gray-400 font-light">Kode Booking</p>
                    <p class="text-pink-600 font-bold text-base tracking-widest">${kodeBooking}</p>
                </div>
                <button onclick="navigator.clipboard.writeText('${kodeBooking}').then(() => this.innerHTML = '<span class=\\'material-icons text-base\\'>done</span>')"
                    class="text-pink-400 hover:text-pink-600 transition-colors cursor-pointer" title="Salin kode">
                    <span class="material-icons text-base">content_copy</span>
                </button>
            </div>
            <p class="text-xs text-gray-400 text-center">Simpan kode ini untuk cek status booking</p>
            ` : ''}
        `;

        document.body.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove("opacity-0", "translate-y-4");
            toast.classList.add("opacity-100", "translate-y-0");
        });

        const duration = kodeBooking ? 8000 : 4000;
        setTimeout(() => {
            toast.classList.remove("opacity-100", "translate-y-0");
            toast.classList.add("opacity-0", "translate-y-4");
            setTimeout(() => toast.remove(), 500);
        }, duration);
    }

    // ─── TUTUP / KEMBALI PAYMENT FORM ────────────────────────────────
    if (closePaymentFormBtn) {
        closePaymentFormBtn.addEventListener("click", function () {
            paymentForm.classList.add("hidden");
        });
    }

    if (cancelPaymentBtn) {
        cancelPaymentBtn.addEventListener("click", function () {
            paymentForm.classList.add("hidden");
            resetBookingForm();
        });
    }

    if (backPaymentBtn) {
        backPaymentBtn.addEventListener("click", function () {
            paymentForm.classList.add("hidden");
            bookingForm.classList.remove("hidden");
        });
    }
});
