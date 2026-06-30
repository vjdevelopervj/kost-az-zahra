@extends('pages.admin.admin-page')

@section('title', 'Kelola Penyewa - Admin Panel Kost Az-Zahra')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; }
    .skeleton { background: linear-gradient(90deg,#f1f5f9 25%,#e2e8f0 50%,#f1f5f9 75%); background-size:200% 100%; animation:shimmer 1.4s infinite; }
    @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
    #ajax-toast { position:fixed; bottom:1.5rem; right:1.5rem; z-index:9999; transition:opacity .3s,transform .3s; }
    tbody tr { animation: fadeIn .2s ease; }
    @keyframes fadeIn { from{opacity:0;transform:translateY(4px)} to{opacity:1;transform:translateY(0)} }

    /* Scrollbar tabel penyewa */
    #table-scroll::-webkit-scrollbar { width: 5px; }
    #table-scroll::-webkit-scrollbar-track { background: transparent; }
    #table-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 99px; }
    #table-scroll::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-pink-50 p-6 md:p-10 text-slate-700 overflow-y-auto h-full">

    {{-- Toast --}}
    <div id="ajax-toast" class="hidden">
        <div id="ajax-toast-inner" class="flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl font-medium text-sm text-white"></div>
    </div>

    {{-- Header --}}
    <div class="mb-10">
        <h1 class="text-4xl font-bold gradient-custom-left bg-clip-text text-transparent mb-2">Kelola Penyewa</h1>
        <p class="text-sm text-slate-500">Database aktif penghuni Kost Az-Zahra, riwayat transaksi, dan pengelolaan kamar.</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-cupid p-6 rounded-[20px]">
            <p class="text-xs font-semibold text-slate-700 uppercase">Total Penyewa</p>
            <p class="text-2xl font-bold text-pink-500 mt-1"><span id="stat-total">{{ $totalPenyewa }}</span> Orang</p>
        </div>
        <div class="bg-emerald-100 p-6 rounded-[20px]">
            <p class="text-xs font-semibold text-slate-700 uppercase">Penyewa Aktif</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1"><span id="stat-aktif">{{ $totalAktif }}</span> Orang</p>
        </div>
        <div class="bg-slate-100 p-6 rounded-[20px]">
            <p class="text-xs font-semibold text-slate-700 uppercase">Penyewa Nonaktif</p>
            <p class="text-2xl font-bold text-slate-500 mt-1"><span id="stat-nonaktif">{{ $totalNonaktif }}</span> Orang</p>
        </div>
        <div class="bg-amber-200 p-6 rounded-[20px]">
            <p class="text-xs font-semibold text-slate-700 uppercase">Booking Pending</p>
            <p class="text-2xl font-bold text-amber-500 mt-1"><span id="stat-pending">{{ $pendingPenyewa }}</span> Orang</p>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="text-xl font-bold text-slate-900">Daftar Penyewa</h2>
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="search-penyewa" placeholder="Cari nama, no. HP, atau kamar..."
                    class="pl-9 pr-4 py-2 rounded-xl bg-indigo-50/40 border border-transparent text-sm focus:ring-1 focus:ring-indigo-600 outline-none w-full sm:w-72">
            </div>
        </div>
        <div id="table-scroll" class="overflow-x-auto overflow-y-auto max-h-[50vh]">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="sticky top-0 z-10">
                    <tr class="bg-indigo-50 text-slate-500 uppercase font-semibold text-xs tracking-wider border-b border-slate-50">
                        <th class="p-4">Nama</th>
                        <th class="p-4">No. HP</th>
                        <th class="p-4">Alamat</th>
                        <th class="p-4">Kamar</th>
                        <th class="p-4">Status Booking</th>
                        <th class="p-4">Status Penyewa</th>
                        <th class="p-4">Tanggal Masuk</th>
                    </tr>
                </thead>
                <tbody id="penyewa-tbody" class="divide-y divide-slate-50">
                    @forelse($penyewas as $p)
                    <tr class="hover:bg-slate-50/50 transition-colors" data-id="{{ $p->id_penyewa }}">
                        <td class="p-4 font-medium text-slate-900">{{ $p->nama }}</td>
                        <td class="p-4 text-slate-600">{{ $p->no_hp }}</td>
                        <td class="p-4 text-slate-500 max-w-[150px] truncate">{{ $p->alamat }}</td>
                        <td class="p-4">
                            @if($p->bookings->isNotEmpty())
                                <span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded-md font-semibold">
                                    {{ $p->bookings->first()->kamar?->nomor_kamar ?? '-' }}
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @if($p->bookings->isNotEmpty())
                                @php $sb = $p->bookings->first()->status_booking; @endphp
                                @if($sb === 'approved')
                                    <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">Approved</span>
                                @elseif($sb === 'pending')
                                    <span class="px-2 py-1 bg-amber-50 text-amber-600 rounded-full text-xs font-semibold">Pending</span>
                                @elseif($sb === 'cancelled')
                                    <span class="px-2 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-semibold">Cancelled</span>
                                @else
                                    <span class="px-2 py-1 bg-red-50 text-red-500 rounded-full text-xs font-semibold">Rejected</span>
                                @endif
                            @else
                                <span class="text-slate-400 text-xs">-</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <select
                                onchange="updateStatus({{ $p->id_penyewa }}, this.value, this)"
                                class="status-select text-xs font-semibold rounded-full px-2 py-1.5 outline-none cursor-pointer border transition-colors shadow-sm
                                {{ $p->status_penyewa === 'aktif' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                <option value="aktif"     @selected($p->status_penyewa === 'aktif')>Aktif</option>
                                <option value="nonaktif"  @selected($p->status_penyewa === 'nonaktif')>Nonaktif</option>
                            </select>
                        </td>
                        <td class="p-4 text-slate-500">{{ $p->bookings->first()?->tanggal_masuk ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr id="empty-row">
                        <td colspan="7" class="p-8 text-center text-slate-400">Belum ada data penyewa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const CSRF         = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const URL_PENYEWA  = "{{ route('admin.penyewa') }}";
const URL_STATUS   = (id) => `/kelolapenyewa/${id}/status`;

// ── SEARCH (debounce) ────────────────────────────────────────────────
let searchTimer = null;
document.getElementById('search-penyewa').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchPenyewa(this.value.trim()), 350);
});

function fetchPenyewa(search = '') {
    const tbody = document.getElementById('penyewa-tbody');

    // Skeleton rows
    tbody.innerHTML = Array(5).fill(`
        <tr>
            <td class="p-4"><div class="skeleton h-4 w-32 rounded"></div></td>
            <td class="p-4"><div class="skeleton h-4 w-28 rounded"></div></td>
            <td class="p-4"><div class="skeleton h-4 w-40 rounded"></div></td>
            <td class="p-4"><div class="skeleton h-6 w-16 rounded-md"></div></td>
            <td class="p-4"><div class="skeleton h-6 w-20 rounded-full"></div></td>
            <td class="p-4"><div class="skeleton h-6 w-20 rounded-full"></div></td>
            <td class="p-4"><div class="skeleton h-4 w-24 rounded"></div></td>
        </tr>`).join('');

    fetch(`${URL_PENYEWA}?search=${encodeURIComponent(search)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        updateStats(data.stats);
        renderTable(data.penyewas);
    })
    .catch(() => showToast('Gagal memuat data.', 'red'));
}

function renderTable(penyewas) {
    const tbody = document.getElementById('penyewa-tbody');

    if (!penyewas.length) {
        tbody.innerHTML = `<tr><td colspan="7" class="p-8 text-center text-slate-400">Belum ada data penyewa.</td></tr>`;
        return;
    }

    tbody.innerHTML = penyewas.map(p => {
        const kamarBadge = p.nomor_kamar
            ? `<span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded-md font-semibold">${p.nomor_kamar}</span>`
            : `<span class="text-slate-400">-</span>`;

        const bookingBadge = {
            approved  : `<span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">Approved</span>`,
            pending   : `<span class="px-2 py-1 bg-amber-50 text-amber-600 rounded-full text-xs font-semibold">Pending</span>`,
            cancelled : `<span class="px-2 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-semibold">Cancelled</span>`,
            rejected  : `<span class="px-2 py-1 bg-red-50 text-red-500 rounded-full text-xs font-semibold">Rejected</span>`,
        }[p.status_booking] ?? `<span class="text-slate-400 text-xs">-</span>`;

        const selectClass = p.status_penyewa === 'aktif'
            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
            : 'bg-slate-100 text-slate-600 border-slate-200';

        return `
        <tr class="hover:bg-slate-50/50 transition-colors" data-id="${p.id_penyewa}">
            <td class="p-4 font-medium text-slate-900">${p.nama}</td>
            <td class="p-4 text-slate-600">${p.no_hp}</td>
            <td class="p-4 text-slate-500 max-w-[150px] truncate" title="${p.alamat}">${p.alamat}</td>
            <td class="p-4">${kamarBadge}</td>
            <td class="p-4">${bookingBadge}</td>
            <td class="p-4">
                <select onchange="updateStatus(${p.id_penyewa}, this.value, this)"
                    class="status-select text-xs font-semibold rounded-full px-2 py-1.5 outline-none cursor-pointer border transition-colors shadow-sm ${selectClass}">
                    <option value="aktif"    ${p.status_penyewa === 'aktif'    ? 'selected' : ''}>Aktif</option>
                    <option value="nonaktif" ${p.status_penyewa === 'nonaktif' ? 'selected' : ''}>Nonaktif</option>
                </select>
            </td>
            <td class="p-4 text-slate-500">${p.tanggal_masuk ?? '-'}</td>
        </tr>`;
    }).join('');
}

// ── UPDATE STATUS PENYEWA ────────────────────────────────────────────
function updateStatus(id, status, selectEl) {
    // Optimistic UI — langsung ganti style select
    const isAktif = status === 'aktif';
    selectEl.className = `status-select text-xs font-semibold rounded-full px-2 py-1.5 outline-none cursor-pointer border transition-colors shadow-sm
        ${isAktif ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200'}`;
    selectEl.disabled = true;

    const formData = new FormData();
    formData.append('_token', CSRF);
    formData.append('_method', 'PATCH');
    formData.append('status_penyewa', status);

    fetch(`/kelolapenyewa/${id}/status`, {
        method : 'POST',
        body   : formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    })
    .then(r => {
        if (!r.ok) throw new Error('Gagal');
        return r.json();
    })
    .then(data => {
        if (data.success) {
            updateStats(data.stats);
            showToast(`Status penyewa berhasil diubah ke ${status}.`, 'green');
        }
    })
    .catch(() => {
        showToast('Gagal mengubah status.', 'red');
        // Rollback
        selectEl.value = status === 'aktif' ? 'nonaktif' : 'aktif';
    })
    .finally(() => { selectEl.disabled = false; });
}

// ── STATS ────────────────────────────────────────────────────────────
function updateStats(stats) {
    if (!stats) return;
    document.getElementById('stat-total').textContent    = stats.total;
    document.getElementById('stat-aktif').textContent    = stats.aktif;
    document.getElementById('stat-nonaktif').textContent = stats.nonaktif;
    document.getElementById('stat-pending').textContent  = stats.pending;
}

// ── TOAST ────────────────────────────────────────────────────────────
let toastTimer = null;
function showToast(msg, color = 'green') {
    const wrap  = document.getElementById('ajax-toast');
    const inner = document.getElementById('ajax-toast-inner');
    const cfg   = color === 'green'
        ? { bg: 'bg-emerald-500', icon: 'check_circle' }
        : { bg: 'bg-red-500',     icon: 'cancel' };
    inner.className = `flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl font-medium text-sm text-white ${cfg.bg}`;
    inner.innerHTML = `<span class="material-icons text-base">${cfg.icon}</span><span>${msg}</span>`;
    wrap.classList.remove('hidden');
    wrap.style.opacity = '1'; wrap.style.transform = 'translateY(0)';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        wrap.style.opacity = '0'; wrap.style.transform = 'translateY(1rem)';
        setTimeout(() => wrap.classList.add('hidden'), 350);
    }, 3500);
}
</script>
@endpush
