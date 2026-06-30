@extends('pages.admin.admin-page')

@section('title', 'Kelola Booking - Admin Panel Kost Az-Zahra')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; }
    .cards-scroll::-webkit-scrollbar { width: 6px; }
    .cards-scroll::-webkit-scrollbar-track { background: transparent; }
    .cards-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 99px; }
    .booking-card { animation: fadeIn .2s ease; }
    @keyframes fadeIn { from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:translateY(0)} }
    .skeleton { background:linear-gradient(90deg,#f1f5f9 25%,#e2e8f0 50%,#f1f5f9 75%); background-size:200% 100%; animation:shimmer 1.4s infinite; border-radius:.75rem; }
    @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
    #ajax-toast { position:fixed; bottom:1.5rem; right:1.5rem; z-index:9999; transition:opacity .3s,transform .3s; }

    /* Modal konfirmasi */
    #confirm-modal { transition: opacity .2s ease; }
    #confirm-modal-box { transition: transform .2s ease, opacity .2s ease; }
    #confirm-modal.hidden { display:none; }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-pink-50 p-6 md:p-10 text-slate-700 overflow-y-auto h-full">

    {{-- Toast --}}
    <div id="ajax-toast" class="hidden">
        <div id="ajax-toast-inner" class="flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl font-medium text-sm text-white"></div>
    </div>

    {{-- ═══ MODAL KONFIRMASI ═══ --}}
    <div id="confirm-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeConfirmModal()"></div>

        {{-- Box --}}
        <div id="confirm-modal-box" class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 flex flex-col gap-5 scale-95 opacity-0">
            {{-- Icon --}}
            <div id="modal-icon-wrap" class="size-14 rounded-2xl flex items-center justify-center mx-auto">
                <span id="modal-icon" class="material-icons text-3xl"></span>
            </div>

            {{-- Text --}}
            <div class="text-center">
                <h3 id="modal-title" class="font-bold text-slate-900 text-lg mb-1"></h3>
                <p id="modal-desc" class="text-slate-500 text-sm leading-relaxed"></p>
            </div>

            {{-- Info booking --}}
            <div id="modal-info" class="bg-slate-50 rounded-xl p-4 text-xs space-y-1.5 border border-slate-100"></div>

            {{-- Buttons --}}
            <div class="grid grid-cols-2 gap-3">
                <button onclick="closeConfirmModal()"
                    class="py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium text-sm transition-all cursor-pointer">
                    Batal
                </button>
                <button id="modal-confirm-btn" onclick="executeAksi()"
                    class="py-2.5 rounded-xl text-white font-semibold text-sm transition-all cursor-pointer flex items-center justify-center gap-2">
                    Konfirmasi
                </button>
            </div>
        </div>
    </div>

    {{-- Header --}}
    <div class="mb-10">
        <h1 class="text-4xl font-bold gradient-custom-left bg-clip-text text-transparent mb-2">Kelola Booking & Reservasi</h1>
        <p class="text-sm text-slate-500">Verifikasi bukti pembayaran DP/Lunas dari calon penghuni Kost Az-Zahra.</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-amber-200 p-6 rounded-[20px] flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-700 uppercase">Menunggu Verifikasi</p>
                <p class="text-2xl font-bold text-amber-600 mt-1"><span id="stat-pending">{{ $pendingCount }}</span> Request</p>
            </div>
            <span class="w-3 h-3 bg-amber-500 rounded-full"></span>
        </div>
        <div class="bg-emerald-200 p-6 rounded-[20px] flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-700 uppercase">Disetujui Bulan Ini</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1"><span id="stat-approved">{{ $approvedCount }}</span> Approved</p>
            </div>
            <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>
        </div>
        <div class="bg-red-400 p-6 rounded-[20px] flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-100 uppercase">Ditolak</p>
                <p class="text-2xl font-bold text-red-200 mt-1"><span id="stat-rejected">{{ $rejectedCount }}</span> Rejected</p>
            </div>
            <span class="w-3 h-3 bg-red-200 rounded-full"></span>
        </div>
        <div class="bg-gray-300 p-6 rounded-[20px] flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-600 uppercase">Dibatalkan</p>
                <p class="text-2xl font-bold text-gray-600 mt-1"><span id="stat-cancelled">{{ $cancelledCount }}</span> Cancelled</p>
            </div>
            <span class="w-3 h-3 bg-gray-500 rounded-full"></span>
        </div>
    </div>

    {{-- Filter tabs --}}
    <div class="flex gap-3 mb-8 overflow-x-auto pb-2">
        @php
            $tabs = [
                ''          => 'Semua Status',
                'pending'   => 'Menunggu Verifikasi',
                'approved'  => 'Approved',
                'rejected'  => 'Rejected',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp
        @foreach($tabs as $val => $label)
        <button data-status="{{ $val }}" onclick="setFilter('{{ $val }}')"
            class="filter-tab px-5 py-2.5 rounded-full font-medium text-sm shadow-sm transition-all whitespace-nowrap
            {{ !request('status') && $val === '' ? 'bg-chetwode-blue text-white' : ($val !== '' && request('status') === $val ? 'bg-chetwode-blue text-white' : 'bg-white text-slate-600 hover:bg-mauve hover:text-white border border-slate-200') }}">
            {{ $label }}
        </button>
        @endforeach
    </div>

    {{-- Booking cards --}}
    <div class="cards-scroll overflow-y-auto max-h-[60vh] pr-1">
        <div id="booking-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($bookings as $booking)
            <div class="booking-card bg-white rounded-[20px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col justify-between"
                data-id="{{ $booking->id_booking }}">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            @if ($booking->status_booking === 'pending')
                                <span class="text-xs font-semibold px-2.5 py-1 bg-amber-50 text-amber-600 rounded-full">Pending Payment</span>
                            @elseif($booking->status_booking === 'approved')
                                <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-full">Approved</span>
                            @elseif($booking->status_booking === 'cancelled')
                                <span class="text-xs font-semibold px-2.5 py-1 bg-gray-100 text-gray-500 rounded-full">Cancelled</span>
                            @else
                                <span class="text-xs font-semibold px-2.5 py-1 bg-red-50 text-red-500 rounded-full">Rejected</span>
                            @endif
                            @if($booking->kode_booking)
                                <p class="text-xs text-slate-400 font-mono mt-0.5">{{ $booking->kode_booking }}</p>
                            @endif
                        </div>
                        <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d M Y') }}</p>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-1">Kamar {{ $booking->kamar?->nomor_kamar ?? '-' }}</h3>
                    <p class="text-sm text-slate-600 mb-4">Pemesan: <span class="font-medium text-slate-900">{{ $booking->penyewa?->nama ?? '-' }}</span></p>
                    <div class="bg-indigo-50/40 p-4 rounded-xl mb-6 border border-slate-50 text-xs space-y-2">
                        <p class="flex justify-between"><span>No. HP:</span><span class="font-medium text-slate-700">{{ $booking->penyewa?->no_hp ?? '-' }}</span></p>
                        <p class="flex justify-between"><span>Nominal DP:</span><span class="font-bold text-slate-800">Rp {{ number_format($booking->pembayaran?->jumlah_dibayar ?? 0, 0, ',', '.') }}</span></p>
                        <p class="flex justify-between"><span>Metode:</span><span class="font-medium text-slate-700">{{ $booking->pembayaran?->metode_pembayaran ?? '-' }}</span></p>
                        <p class="flex justify-between"><span>Tanggal Masuk:</span><span class="font-medium text-slate-700">{{ $booking->tanggal_masuk ?? '-' }}</span></p>
                    </div>
                </div>
                @if ($booking->status_booking === 'pending')
                    <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-50">
                        <button onclick="aksiBooking({{ $booking->id_booking }},'reject','{{ $booking->kamar?->nomor_kamar }}','{{ $booking->penyewa?->nama }}')"
                            class="w-full py-2.5 rounded-xl cursor-pointer transition-all border border-slate-200 text-slate-500 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-sm font-medium">
                            Reject
                        </button>
                        <button onclick="aksiBooking({{ $booking->id_booking }},'approve','{{ $booking->kamar?->nomor_kamar }}','{{ $booking->penyewa?->nama }}')"
                            class="w-full py-2.5 rounded-xl cursor-pointer transition-all bg-emerald-300 hover:bg-emerald-400 text-white text-sm font-medium shadow-sm">
                            Approve
                        </button>
                    </div>
                @else
                    <div class="pt-4 border-t border-slate-50 text-center text-xs text-slate-400">Sudah diproses</div>
                @endif
            </div>
            @empty
            <div id="empty-state" class="col-span-3 text-center py-20 text-slate-400">
                <p class="text-lg font-medium">Tidak ada data booking.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const CSRF        = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const URL_BOOKING = "{{ route('admin.booking') }}";
let activeFilter  = "{{ request('status', '') }}";

// State modal
let pendingAksiId   = null;
let pendingAksiType = null;

// ── MODAL KONFIRMASI ─────────────────────────────────────────────────
function aksiBooking(id, aksi, kamar, nama) {
    pendingAksiId   = id;
    pendingAksiType = aksi;

    const isApprove = aksi === 'approve';

    // Config per aksi
    const cfg = isApprove ? {
        iconBg   : 'bg-emerald-100',
        iconColor: 'text-emerald-500',
        icon     : 'check_circle',
        title    : 'Setujui Booking Ini?',
        desc     : 'Pembayaran akan dikonfirmasi dan kamar akan diubah statusnya menjadi Terisi. Notifikasi WhatsApp akan dikirim ke penyewa.',
        btnBg    : 'bg-emerald-500 hover:bg-emerald-600',
        btnLabel : 'Ya, Approve',
    } : {
        iconBg   : 'bg-red-100',
        iconColor: 'text-red-500',
        icon     : 'cancel',
        title    : 'Tolak Booking Ini?',
        desc     : 'Booking akan ditolak dan kamar dikembalikan ke status Tersedia. Notifikasi WhatsApp akan dikirim ke penyewa.',
        btnBg    : 'bg-red-500 hover:bg-red-600',
        btnLabel : 'Ya, Reject',
    };

    // Isi modal
    const iconWrap = document.getElementById('modal-icon-wrap');
    const icon     = document.getElementById('modal-icon');
    iconWrap.className = `size-14 rounded-2xl flex items-center justify-center mx-auto ${cfg.iconBg}`;
    icon.className     = `material-icons text-3xl ${cfg.iconColor}`;
    icon.textContent   = cfg.icon;

    document.getElementById('modal-title').textContent = cfg.title;
    document.getElementById('modal-desc').textContent  = cfg.desc;
    document.getElementById('modal-info').innerHTML    = `
        <p class="flex justify-between"><span class="text-slate-400">Kamar</span><span class="font-semibold text-slate-700">${kamar}</span></p>
        <p class="flex justify-between"><span class="text-slate-400">Pemesan</span><span class="font-semibold text-slate-700">${nama}</span></p>`;

    const confirmBtn = document.getElementById('modal-confirm-btn');
    confirmBtn.className = `py-2.5 rounded-xl text-white font-semibold text-sm transition-all cursor-pointer flex items-center justify-center gap-2 ${cfg.btnBg}`;
    confirmBtn.innerHTML = `<span class="material-icons text-base">${cfg.icon}</span> ${cfg.btnLabel}`;

    // Tampilkan modal dengan animasi
    const modal    = document.getElementById('confirm-modal');
    const modalBox = document.getElementById('confirm-modal-box');
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
        modalBox.style.transform = 'scale(1)';
        modalBox.style.opacity   = '1';
    });
}

function closeConfirmModal() {
    const modal    = document.getElementById('confirm-modal');
    const modalBox = document.getElementById('confirm-modal-box');
    modalBox.style.transform = 'scale(0.95)';
    modalBox.style.opacity   = '0';
    setTimeout(() => {
        modal.classList.add('hidden');
        pendingAksiId   = null;
        pendingAksiType = null;
    }, 200);
}

function executeAksi() {
    if (!pendingAksiId || !pendingAksiType) return;

    const id   = pendingAksiId;
    const aksi = pendingAksiType;

    const confirmBtn = document.getElementById('modal-confirm-btn');
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = `<span class="material-icons text-base animate-spin">autorenew</span> Memproses...`;

    fetch(`/admin/booking/${id}/${aksi}`, {
        method : 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN'    : CSRF,
            'Content-Type'    : 'application/json',
        },
    })
    .then(r => {
        if (!r.ok) throw new Error('Server error');
        closeConfirmModal();
        fetchBookings();
        showToast(
            `Booking berhasil di-${aksi === 'approve' ? 'approve' : 'reject'}.`,
            aksi === 'approve' ? 'green' : 'red'
        );
    })
    .catch(() => {
        showToast('Terjadi kesalahan.', 'red');
    })
    .finally(() => {
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = 'Konfirmasi';
    });
}

// ESC untuk tutup modal
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeConfirmModal();
});

// ── FILTER ───────────────────────────────────────────────────────────
function setFilter(status) {
    activeFilter = status;
    document.querySelectorAll('.filter-tab').forEach(btn => {
        const isActive = btn.dataset.status === status;
        btn.classList.toggle('bg-chetwode-blue', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('bg-white', !isActive);
        btn.classList.toggle('text-slate-600', !isActive);
        btn.classList.toggle('border', !isActive);
        btn.classList.toggle('border-slate-200', !isActive);
    });
    fetchBookings();
}

function fetchBookings() {
    const grid = document.getElementById('booking-grid');
    grid.innerHTML = Array(3).fill(`
        <div class="bg-white rounded-[20px] p-6">
            <div class="flex justify-between mb-4">
                <div class="skeleton h-6 w-24"></div>
                <div class="skeleton h-4 w-20"></div>
            </div>
            <div class="skeleton h-7 w-32 mb-2"></div>
            <div class="skeleton h-4 w-40 mb-6"></div>
            <div class="space-y-2 mb-6">
                <div class="skeleton h-4 w-full"></div>
                <div class="skeleton h-4 w-full"></div>
                <div class="skeleton h-4 w-3/4"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="skeleton h-10"></div>
                <div class="skeleton h-10"></div>
            </div>
        </div>`).join('');

    fetch(`${URL_BOOKING}?status=${activeFilter}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        updateStats(data.stats);
        renderBookings(data.bookings);
    })
    .catch(() => showToast('Gagal memuat data.', 'red'));
}

function renderBookings(bookings) {
    const grid = document.getElementById('booking-grid');
    if (!bookings.length) {
        grid.innerHTML = `<div class="col-span-3 text-center py-20 text-slate-400"><p class="text-lg font-medium">Tidak ada data booking.</p></div>`;
        return;
    }

    grid.innerHTML = bookings.map(b => {
        const statusBadge = {
            pending  : `<span class="text-xs font-semibold px-2.5 py-1 bg-amber-50 text-amber-600 rounded-full">Pending Payment</span>`,
            approved : `<span class="text-xs font-semibold px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-full">Approved</span>`,
            rejected : `<span class="text-xs font-semibold px-2.5 py-1 bg-red-50 text-red-500 rounded-full">Rejected</span>`,
            cancelled: `<span class="text-xs font-semibold px-2.5 py-1 bg-gray-100 text-gray-500 rounded-full">Cancelled</span>`,
        }[b.status_booking] ?? `<span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-500 rounded-full">${b.status_booking}</span>`;

        const kode    = b.kode_booking ? `<p class="text-xs text-slate-400 font-mono mt-0.5">${b.kode_booking}</p>` : '';
        const namaEsc = b.nama.replace(/'/g, "\\'");
        const actions = b.status_booking === 'pending' ? `
            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-50">
                <button onclick="aksiBooking(${b.id_booking},'reject','${b.nomor_kamar}','${namaEsc}')"
                    class="w-full py-2.5 rounded-xl cursor-pointer transition-all border border-slate-200 text-slate-500 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-sm font-medium">
                    Reject
                </button>
                <button onclick="aksiBooking(${b.id_booking},'approve','${b.nomor_kamar}','${namaEsc}')"
                    class="w-full py-2.5 rounded-xl cursor-pointer transition-all bg-emerald-300 hover:bg-emerald-400 text-white text-sm font-medium shadow-sm">
                    Approve
                </button>
            </div>` : `<div class="pt-4 border-t border-slate-50 text-center text-xs text-slate-400">Sudah diproses</div>`;

        return `
        <div class="booking-card bg-white rounded-[20px] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col justify-between" data-id="${b.id_booking}">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div>${statusBadge}${kode}</div>
                    <p class="text-xs text-slate-400">${b.tanggal_booking}</p>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-1">Kamar ${b.nomor_kamar}</h3>
                <p class="text-sm text-slate-600 mb-4">Pemesan: <span class="font-medium text-slate-900">${b.nama}</span></p>
                <div class="bg-indigo-50/40 p-4 rounded-xl mb-6 border border-slate-50 text-xs space-y-2">
                    <p class="flex justify-between"><span>No. HP:</span><span class="font-medium text-slate-700">${b.no_hp}</span></p>
                    <p class="flex justify-between"><span>Nominal DP:</span><span class="font-bold text-slate-800">Rp ${b.jumlah_dibayar}</span></p>
                    <p class="flex justify-between"><span>Metode:</span><span class="font-medium text-slate-700">${b.metode}</span></p>
                    <p class="flex justify-between"><span>Tanggal Masuk:</span><span class="font-medium text-slate-700">${b.tanggal_masuk ?? '-'}</span></p>
                </div>
            </div>
            ${actions}
        </div>`;
    }).join('');
}

// ── STATS ────────────────────────────────────────────────────────────
function updateStats(stats) {
    document.getElementById('stat-pending').textContent   = stats.pending;
    document.getElementById('stat-approved').textContent  = stats.approved;
    document.getElementById('stat-rejected').textContent  = stats.rejected;
    document.getElementById('stat-cancelled').textContent = stats.cancelled;
}

// ── TOAST ────────────────────────────────────────────────────────────
let toastTimer = null;
function showToast(msg, color = 'green') {
    const wrap  = document.getElementById('ajax-toast');
    const inner = document.getElementById('ajax-toast-inner');
    const cfg   = color === 'green'
        ? { bg:'bg-emerald-500', icon:'check_circle' }
        : { bg:'bg-red-500',     icon:'cancel' };
    inner.className = `flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl font-medium text-sm text-white ${cfg.bg}`;
    inner.innerHTML = `<span class="material-icons text-base">${cfg.icon}</span><span>${msg}</span>`;
    wrap.classList.remove('hidden');
    wrap.style.opacity   = '1';
    wrap.style.transform = 'translateY(0)';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        wrap.style.opacity   = '0';
        wrap.style.transform = 'translateY(1rem)';
        setTimeout(() => wrap.classList.add('hidden'), 350);
    }, 3500);
}
</script>
@endpush
