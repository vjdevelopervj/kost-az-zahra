@extends('pages.admin.admin-page')

@section('title', 'Kelola Kamar - Admin Panel Kost Az-Zahra')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; }
    .overflow-y-auto::-webkit-scrollbar { width: 4px; }
    .overflow-y-auto::-webkit-scrollbar-track { background: transparent; }
    .overflow-y-auto::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 99px; }
    .overflow-y-auto::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }

    /* Skeleton loader */
    .skeleton { background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%); background-size: 200% 100%; animation: shimmer 1.4s infinite; border-radius: 1rem; }
    @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

    /* Card transition */
    #kamar-grid .kamar-card { animation: fadeIn .25s ease; }
    @keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }

    /* Toast */
    #ajax-toast { position:fixed; bottom:1.5rem; right:1.5rem; z-index:9999; transition: all .35s ease; }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-pink-50 p-6 md:p-10 text-slate-700 overflow-y-auto h-full">

    {{-- Toast notifikasi --}}
    <div id="ajax-toast" class="hidden">
        <div id="ajax-toast-inner" class="flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl font-medium text-sm"></div>
    </div>

    {{-- Flash fallback (non-AJAX) --}}
    @if(session('success'))
    <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h1 class="text-4xl font-bold text-pink-400 mb-2">Kelola Kamar</h1>
            <p class="text-sm text-slate-500">Manajemen statistik, fasilitas, harga, dan master data kamar Kost Az-Zahra.</p>
        </div>
        <button onclick="openDrawer('tambah')" class="bg-chetwode-blue hover:bg-mauve cursor-pointer text-white px-6 py-3 rounded-full font-medium transition-all duration-300 ease-in-out shadow-sm hover:shadow-md flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kamar
        </button>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-mauve p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center gap-4">
                <div class="p-4 bg-fuchsia-50 text-purple-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-700 uppercase font-semibold">Total Kamar</p>
                    <p class="text-2xl font-bold text-slate-900"><span id="stat-total">{{ $totalKamar }}</span> Kamar</p>
                </div>
            </div>
        </div>
        <div class="bg-gray-400 p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center gap-4">
                <div class="p-4 bg-gray-50 text-gray-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-200 uppercase font-semibold">Kamar Terisi</p>
                    <p class="text-2xl font-bold text-slate-100"><span id="stat-terisi">{{ $kamarTerisi }}</span> Kamar</p>
                </div>
            </div>
        </div>
        <div class="bg-cupid p-6 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center gap-4">
                <div class="p-4 bg-pink-50 text-pink-500 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-700 uppercase font-semibold">Kamar Tersedia</p>
                    <p class="text-2xl font-bold text-slate-900"><span id="stat-tersedia">{{ $kamarTersedia }}</span> Kamar</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white p-4 rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row gap-4 mb-8">
        <div class="flex-1 relative">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" id="filter-search" placeholder="Cari nomor kamar..."
                class="w-full pl-12 pr-4 py-3 rounded-xl bg-indigo-50/30 border-none focus:ring-2 focus:ring-indigo-600 outline-none transition-all text-sm">
        </div>
        <div class="flex gap-3">
            <select id="filter-lantai" class="py-3 px-4 rounded-xl bg-indigo-50/30 border-none focus:ring-2 focus:ring-indigo-600 outline-none cursor-pointer text-sm">
                <option value="">Semua Lantai</option>
                <option value="1">Lantai 1</option>
                <option value="2">Lantai 2</option>
            </select>
            <select id="filter-status" class="py-3 px-4 rounded-xl bg-indigo-50/30 border-none focus:ring-2 focus:ring-indigo-600 outline-none cursor-pointer text-sm">
                <option value="">Semua Status</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Terisi">Terisi</option>
                <option value="Booking">Booking</option>
            </select>
        </div>
    </div>

    {{-- Grid Kamar --}}
    <div class="overflow-y-auto max-h-[calc(100vh-420px)] pr-1">
        <div id="kamar-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($kamars as $kamar)
            @php
                $badgeColor = match($kamar->status_kamar) {
                    'Terisi'  => 'bg-slate-100 text-slate-600',
                    'Booking' => 'bg-amber-100 text-amber-700',
                    default   => 'bg-pink-100 text-pink-700',
                };
            @endphp
            <div class="kamar-card bg-white rounded-[20px] overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-md transition-all duration-300 group"
                 data-id="{{ $kamar->id_kamar }}">
                <div class="relative h-44 bg-indigo-50 flex items-center justify-center text-indigo-300 font-medium overflow-hidden">
                    @if($kamar->gambar)
                        <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="Foto Kamar {{ $kamar->nomor_kamar }}" class="w-full h-full object-cover">
                    @else
                        <span>Foto Kamar {{ $kamar->nomor_kamar }}</span>
                    @endif
                    <div class="absolute top-4 right-4">
                        <span class="badge-status text-xs px-3 py-1.5 rounded-full font-medium shadow-sm {{ $badgeColor }}">{{ $kamar->status_kamar }}</span>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-xl font-bold text-slate-900">Kamar {{ $kamar->nomor_kamar }}</h3>
                        <span class="text-xs text-slate-400 bg-slate-50 px-2 py-1 rounded">Lantai {{ $kamar->lantai }}</span>
                    </div>
                    <p class="text-indigo-600 font-semibold text-sm mb-4">
                        Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                        <span class="text-xs text-slate-400 font-normal">/bln</span>
                    </p>
                    <div class="flex gap-2 pt-3 border-t border-slate-50">
                        <button type="button"
                            data-id="{{ $kamar->id_kamar }}"
                            data-nomor="{{ $kamar->nomor_kamar }}"
                            data-lantai="{{ $kamar->lantai }}"
                            data-harga="{{ $kamar->harga }}"
                            data-spesifikasi="{{ $kamar->spesifikasi }}"
                            data-fasilitas="{{ $kamar->fasilitas }}"
                            onclick="openDrawer('edit', this)"
                            class="bg-indigo-400 border border-indigo-400 gap-2 rounded-lg w-full flex text-center items-center justify-center text-sm cursor-pointer text-white hover:bg-indigo-500 transition-all duration-300 ease-in-out font-medium py-1">
                            <span class="material-icons text-sm">edit</span>
                            <span>Edit</span>
                        </button>
                        <span class="text-slate-200 self-center">|</span>
                        <button type="button"
                            data-id="{{ $kamar->id_kamar }}"
                            data-nomor="{{ $kamar->nomor_kamar }}"
                            onclick="hapusKamar(this)"
                            class="border border-red-300 gap-2 rounded-lg w-full flex items-center justify-center text-center text-sm cursor-pointer text-red-400 hover:text-red-600 hover:bg-red-50 transition-all duration-300 ease-in-out font-medium py-1">
                            <span class="material-icons text-sm">delete</span>
                            <span>Delete</span>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div id="empty-state" class="col-span-4 text-center py-16 text-slate-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                <p class="font-medium">Belum ada kamar ditemukan.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ═══ DRAWER TAMBAH ═══ --}}
    <div id="drawer-tambah" class="fixed inset-y-0 right-0 z-50 w-full md:w-[450px] bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out border-l border-slate-100 flex flex-col">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-indigo-50/30">
            <h2 class="text-2xl font-bold text-slate-900">Form Tambah Kamar</h2>
            <button onclick="closeDrawer('tambah')" class="p-2 text-slate-400 hover:text-indigo-600 rounded-full transition-colors cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="form-tambah" class="flex flex-col flex-1">
            @csrf
            <div class="p-6 overflow-y-auto flex-1 space-y-5">
                <div id="tambah-errors" class="hidden px-4 py-3 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl space-y-1"></div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" placeholder="Contoh: A1"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-600 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Lantai</label>
                    <select name="lantai" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-600 outline-none text-sm">
                        <option value="1">Lantai 1</option>
                        <option value="2">Lantai 2</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Harga per Bulan (Rp)</label>
                    <input type="number" name="harga" placeholder="Contoh: 1650000"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-600 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Spesifikasi Kamar</label>
                    <textarea name="spesifikasi" rows="3" placeholder="Contoh: Ukuran 3x4m, Jendela hadap luar"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-600 outline-none text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Fasilitas Kamar</label>
                    <textarea name="fasilitas" rows="3" placeholder="Contoh: Kasur, Lemari, AC"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-600 outline-none text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status Awal</label>
                    <select name="status_kamar" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-600 outline-none text-sm">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Terisi">Terisi</option>
                        <option value="Booking">Booking</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Foto Kamar (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*"
                        class="w-full px-4 py-2 rounded-xl border border-slate-200 outline-none text-sm bg-white">
                </div>
            </div>
            <div class="p-6 border-t border-slate-100 bg-white">
                <button type="submit" id="btn-tambah-submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-medium transition-colors shadow-sm cursor-pointer flex items-center justify-center gap-2">
                    Simpan Kamar
                </button>
            </div>
        </form>
    </div>

    {{-- ═══ DRAWER EDIT ═══ --}}
    <div id="drawer-edit" class="fixed inset-y-0 right-0 z-50 w-full md:w-[450px] bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out border-l border-slate-100 flex flex-col">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-amber-50/50">
            <h2 class="text-2xl font-bold text-slate-900">Edit Kamar</h2>
            <button onclick="closeDrawer('edit')" class="p-2 text-slate-400 hover:text-amber-600 rounded-full transition-colors cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="form-edit" class="flex flex-col flex-1">
            @csrf
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" id="edit-id" name="id">
            <div class="p-6 overflow-y-auto flex-1 space-y-5">
                <div id="edit-errors" class="hidden px-4 py-3 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl space-y-1"></div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Kamar</label>
                    <input type="text" id="edit-nomor-kamar" name="nomor_kamar"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-1 focus:ring-amber-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Lantai</label>
                    <select id="edit-lantai" name="lantai" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-1 focus:ring-amber-500 outline-none text-sm">
                        <option value="1">Lantai 1</option>
                        <option value="2">Lantai 2</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Harga per Bulan (Rp)</label>
                    <input type="number" id="edit-harga" name="harga"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-1 focus:ring-amber-500 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Spesifikasi Kamar</label>
                    <textarea id="edit-spesifikasi" name="spesifikasi" rows="3"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-1 focus:ring-amber-500 outline-none text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Fasilitas Kamar</label>
                    <textarea id="edit-fasilitas" name="fasilitas" rows="3"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-1 focus:ring-amber-500 outline-none text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Update Foto (kosongkan jika tidak diubah)</label>
                    <input type="file" name="gambar" accept="image/*"
                        class="w-full px-4 py-2 rounded-xl border border-slate-200 outline-none text-sm bg-white">
                </div>
            </div>
            <div class="p-6 border-t border-slate-100 bg-white">
                <button type="submit" id="btn-edit-submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white py-3 rounded-xl font-medium transition-colors shadow-sm cursor-pointer flex items-center justify-center gap-2">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Overlay --}}
    <div id="drawer-overlay" class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm z-40 hidden" onclick="closeAllDrawers()"></div>

</div>
@endsection

@push('scripts')
<script>
const CSRF      = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const URL_INDEX = "{{ route('admin.kamar') }}";
const URL_STORE = "{{ route('admin.kelola-kamar.store') }}";

// ── FILTER (debounce search) ─────────────────────────────────────────
let filterTimer = null;

function getFilters() {
    return {
        search : document.getElementById('filter-search').value.trim(),
        lantai : document.getElementById('filter-lantai').value,
        status : document.getElementById('filter-status').value,
    };
}

function fetchKamars() {
    const { search, lantai, status } = getFilters();
    const params = new URLSearchParams({ search, lantai, status });

    const grid = document.getElementById('kamar-grid');

    // Skeleton
    grid.innerHTML = Array(4).fill(`
        <div class="bg-white rounded-[20px] overflow-hidden">
            <div class="skeleton h-44 w-full"></div>
            <div class="p-5 space-y-3">
                <div class="skeleton h-5 w-3/4"></div>
                <div class="skeleton h-4 w-1/2"></div>
                <div class="skeleton h-8 w-full mt-4"></div>
            </div>
        </div>`).join('');

    fetch(`${URL_INDEX}?${params}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        updateStats(data.stats);
        renderGrid(data.kamars);
    })
    .catch(() => showToast('Gagal memuat data.', 'red'));
}

function renderGrid(kamars) {
    const grid = document.getElementById('kamar-grid');

    if (!kamars.length) {
        grid.innerHTML = `
            <div class="col-span-4 text-center py-16 text-slate-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                </svg>
                <p class="font-medium">Belum ada kamar ditemukan.</p>
            </div>`;
        return;
    }

    grid.innerHTML = kamars.map(k => {
        const badge = k.status_kamar === 'Terisi'
            ? 'bg-slate-100 text-slate-600'
            : k.status_kamar === 'Booking'
            ? 'bg-amber-100 text-amber-700'
            : 'bg-pink-100 text-pink-700';

        const img = k.gambar
            ? `<img src="${k.gambar}" alt="Foto Kamar ${k.nomor_kamar}" class="w-full h-full object-cover">`
            : `<span class="text-indigo-300 font-medium">Foto Kamar ${k.nomor_kamar}</span>`;

        return `
        <div class="kamar-card bg-white rounded-[20px] overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-md transition-all duration-300" data-id="${k.id_kamar}">
            <div class="relative h-44 bg-indigo-50 flex items-center justify-center overflow-hidden">
                ${img}
                <div class="absolute top-4 right-4">
                    <span class="text-xs px-3 py-1.5 rounded-full font-medium shadow-sm ${badge}">${k.status_kamar}</span>
                </div>
            </div>
            <div class="p-5">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-xl font-bold text-slate-900">Kamar ${k.nomor_kamar}</h3>
                    <span class="text-xs text-slate-400 bg-slate-50 px-2 py-1 rounded">Lantai ${k.lantai}</span>
                </div>
                <p class="text-indigo-600 font-semibold text-sm mb-4">
                    Rp ${k.harga_fmt} <span class="text-xs text-slate-400 font-normal">/bln</span>
                </p>
                <div class="flex gap-2 pt-3 border-t border-slate-50">
                    <button type="button"
                        data-id="${k.id_kamar}"
                        data-nomor="${k.nomor_kamar}"
                        data-lantai="${k.lantai}"
                        data-harga="${k.harga}"
                        data-spesifikasi="${(k.spesifikasi||'').replace(/"/g,'&quot;')}"
                        data-fasilitas="${(k.fasilitas||'').replace(/"/g,'&quot;')}"
                        onclick="openDrawer('edit', this)"
                        class="bg-indigo-400 border border-indigo-400 gap-2 rounded-lg w-full flex items-center justify-center text-sm cursor-pointer text-white hover:bg-indigo-500 transition-all font-medium py-1">
                        <span class="material-icons text-sm">edit</span> Edit
                    </button>
                    <span class="text-slate-200 self-center">|</span>
                    <button type="button"
                        data-id="${k.id_kamar}"
                        data-nomor="${k.nomor_kamar}"
                        onclick="hapusKamar(this)"
                        class="border border-red-300 gap-2 rounded-lg w-full flex items-center justify-center text-sm cursor-pointer text-red-400 hover:text-red-600 hover:bg-red-50 transition-all font-medium py-1">
                        <span class="material-icons text-sm">delete</span> Delete
                    </button>
                </div>
            </div>
        </div>`;
    }).join('');
}

function updateStats(stats) {
    document.getElementById('stat-total').textContent    = stats.total;
    document.getElementById('stat-terisi').textContent   = stats.terisi;
    document.getElementById('stat-tersedia').textContent = stats.tersedia;
}

// Event listeners filter
document.getElementById('filter-search').addEventListener('input', () => {
    clearTimeout(filterTimer);
    filterTimer = setTimeout(fetchKamars, 400);
});
document.getElementById('filter-lantai').addEventListener('change', fetchKamars);
document.getElementById('filter-status').addEventListener('change', fetchKamars);

// ── DRAWER ───────────────────────────────────────────────────────────
function openDrawer(type, btn = null) {
    if (type === 'edit' && btn) {
        document.getElementById('edit-id').value              = btn.dataset.id;
        document.getElementById('edit-nomor-kamar').value     = btn.dataset.nomor;
        document.getElementById('edit-lantai').value          = btn.dataset.lantai;
        document.getElementById('edit-harga').value           = btn.dataset.harga;
        document.getElementById('edit-spesifikasi').value     = btn.dataset.spesifikasi || '';
        document.getElementById('edit-fasilitas').value       = btn.dataset.fasilitas || '';
        document.getElementById('edit-errors').classList.add('hidden');
        document.getElementById('edit-errors').innerHTML = '';
    }
    if (type === 'tambah') {
        document.getElementById('form-tambah').reset();
        document.getElementById('tambah-errors').classList.add('hidden');
        document.getElementById('tambah-errors').innerHTML = '';
    }
    document.getElementById(`drawer-${type}`).classList.remove('translate-x-full');
    document.getElementById(`drawer-${type}`).classList.add('translate-x-0');
    document.getElementById('drawer-overlay').classList.remove('hidden');
}

function closeDrawer(type) {
    document.getElementById(`drawer-${type}`).classList.add('translate-x-full');
    document.getElementById(`drawer-${type}`).classList.remove('translate-x-0');
    document.getElementById('drawer-overlay').classList.add('hidden');
}

function closeAllDrawers() {
    ['tambah', 'edit'].forEach(closeDrawer);
}

// ── TAMBAH ───────────────────────────────────────────────────────────
document.getElementById('form-tambah').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btn-tambah-submit');
    btn.disabled = true;
    btn.innerHTML = `<span class="material-icons text-sm animate-spin">autorenew</span> Menyimpan...`;

    const formData = new FormData(this);

    fetch(URL_STORE, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            closeDrawer('tambah');
            this.reset();
            updateStats(data.stats);
            fetchKamars();
            showToast(data.message, 'green');
        } else if (data.errors) {
            showErrors('tambah', data.errors);
        }
    })
    .catch(() => showToast('Terjadi kesalahan.', 'red'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = 'Simpan Kamar';
    });
});

// ── EDIT ─────────────────────────────────────────────────────────────
document.getElementById('form-edit').addEventListener('submit', function(e) {
    e.preventDefault();
    const id  = document.getElementById('edit-id').value;
    const btn = document.getElementById('btn-edit-submit');
    btn.disabled = true;
    btn.innerHTML = `<span class="material-icons text-sm animate-spin">autorenew</span> Menyimpan...`;

    const formData = new FormData(this);

    fetch(`/admin/kelola-kamar/${id}`, {
        method: 'POST', // FormData dengan _method=PUT
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            closeDrawer('edit');
            updateStats(data.stats);
            fetchKamars();
            showToast(data.message, 'green');
        } else if (data.errors) {
            showErrors('edit', data.errors);
        }
    })
    .catch(() => showToast('Terjadi kesalahan.', 'red'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = 'Simpan Perubahan';
    });
});

// ── HAPUS ────────────────────────────────────────────────────────────
function hapusKamar(btn) {
    const id    = btn.dataset.id;
    const nomor = btn.dataset.nomor;
    if (!confirm(`Hapus Kamar ${nomor}?`)) return;

    fetch(`/admin/kelola-kamar/${id}`, {
        method: 'DELETE',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF,
            'Content-Type': 'application/json',
        },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Animasi hilang kartu yang dihapus
            const card = document.querySelector(`.kamar-card[data-id="${id}"]`);
            if (card) {
                card.style.transition = 'opacity .2s, transform .2s';
                card.style.opacity    = '0';
                card.style.transform  = 'scale(0.95)';
                setTimeout(() => {
                    card.remove();
                    updateStats(data.stats);
                    if (!document.querySelectorAll('.kamar-card').length) fetchKamars();
                }, 200);
            }
            showToast(data.message, 'green');
        }
    })
    .catch(() => showToast('Gagal menghapus kamar.', 'red'));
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
    wrap.style.opacity   = '1';
    wrap.style.transform = 'translateY(0)';

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        wrap.style.opacity   = '0';
        wrap.style.transform = 'translateY(1rem)';
        setTimeout(() => wrap.classList.add('hidden'), 350);
    }, 3500);
}

// ── ERRORS ───────────────────────────────────────────────────────────
function showErrors(type, errors) {
    const box = document.getElementById(`${type}-errors`);
    box.classList.remove('hidden');
    box.innerHTML = Object.values(errors).flat().map(e => `<p>• ${e}</p>`).join('');
}
</script>
@endpush
