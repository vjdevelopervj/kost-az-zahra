@extends('pages.admin.admin-page')

@section('title', 'Kelola Status Kamar - Admin Panel Kost Az-Zahra')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; }
    #ajax-toast { position:fixed; bottom:1.5rem; right:1.5rem; z-index:9999; transition:opacity .3s,transform .3s; }

    /* Animasi update kamar */
    .kamar-btn { transition: all .25s ease; }
    .kamar-btn.updating { opacity: .5; pointer-events: none; transform: scale(.95); }
    .kamar-btn.updated  { animation: pop .3s ease; }
    @keyframes pop { 0%{transform:scale(.95)} 60%{transform:scale(1.08)} 100%{transform:scale(1)} }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-pink-50 p-6 md:p-10 text-slate-700">

    {{-- Toast --}}
    <div id="ajax-toast" class="hidden">
        <div id="ajax-toast-inner" class="flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl font-medium text-sm text-white"></div>
    </div>

    <div class="mb-10">
        <h1 class="text-3xl font-bold gradient-custom-left bg-clip-text text-transparent mb-2">Kelola Status Kamar</h1>
        <p class="text-sm text-slate-500">Pantau ketersediaan kamar dan perbarui status hunian secara realtime.</p>
    </div>

    <div class="flex items-center justify-between flex-wrap gap-4 mb-8">
        {{-- Tab Lantai --}}
        <div class="flex gap-4">
            <a href="{{ route('admin.statuskamar', ['lantai' => 1]) }}"
                class="px-6 py-2 rounded-xl font-medium shadow-sm transition-all
                      {{ $lantai == 1 ? 'bg-mauve text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                Lantai 1
            </a>
            <a href="{{ route('admin.statuskamar', ['lantai' => 2]) }}"
                class="px-6 py-2 rounded-xl font-medium shadow-sm transition-all
                      {{ $lantai == 2 ? 'bg-mauve text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                Lantai 2
            </a>
        </div>

        {{-- Legenda --}}
        <div class="flex gap-6 text-sm text-slate-400 bg-white rounded-lg w-fit p-3">
            <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-pink-200 border border-pink-300 inline-block"></span> Tersedia</span>
            <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-gray-200 border border-slate-300 inline-block"></span> Terisi</span>
            <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-amber-200 border border-amber-300 inline-block"></span> Booking</span>
        </div>
    </div>

    {{-- Denah Kamar --}}
    <div class="bg-white p-6 md:p-8 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] border border-slate-100">
        @if ($kamars->isEmpty())
            <p class="text-center text-slate-400 py-10">Belum ada kamar di lantai ini.</p>
        @else
            @php
                $kamarsUrut    = $kamars->where('urutan', '>', 0)->sortBy('urutan');
                $kamarsTanpaUrut = $kamars->where('urutan', 0);
                $maxUrutan     = $kamarsUrut->max('urutan') ?? 0;
                $totalSlot     = max($maxUrutan, 22);
                $kamarByUrutan = $kamarsUrut->keyBy('urutan');

                $styleMap = [
                    'Terisi'   => 'bg-gray-50 border-gray-400 text-gray-400',
                    'Booking'  => 'bg-amber-50 border-amber-300 text-amber-700',
                    'Tersedia' => 'bg-pink-50 border-pink-300 text-pink-700',
                ];

                $renderBtn = function ($kamar) use ($styleMap) {
                    $style  = $styleMap[$kamar->status_kamar] ?? $styleMap['Tersedia'];
                    $icon   = $kamar->status_kamar === 'Terisi' ? 'fa-door-closed' : 'fa-door-open';
                    $id     = $kamar->id_kamar;
                    $nomor  = $kamar->nomor_kamar;
                    $status = $kamar->status_kamar;
                    return "<button
                        id='kamar-btn-{$id}'
                        onclick=\"openStatusDrawer({$id}, '{$nomor}', '{$status}')\"
                        data-status='{$status}'
                        class='kamar-btn flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 {$style} p-4 shadow-sm transition-all duration-300 hover:shadow-lg hover:-translate-y-1 active:scale-95'>
                        <i id='kamar-icon-{$id}' class='fa-solid {$icon} text-2xl mb-2'></i>
                        <span class='text-sm font-bold'>{$nomor}</span>
                        <span id='kamar-label-{$id}' class='text-[9px] font-bold uppercase tracking-widest mt-1 opacity-80'>{$status}</span>
                    </button>";
                };
            @endphp

            {{-- Kamar tanpa urutan --}}
            @if ($kamarsTanpaUrut->isNotEmpty())
                <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <p class="text-sm text-amber-700 font-medium mb-3">
                        <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                        Kamar berikut belum diatur posisinya di denah:
                    </p>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($kamarsTanpaUrut as $kamar)
                            {!! $renderBtn($kamar) !!}
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Grid --}}
            <div class="grid gap-3 w-full" style="grid-template-columns: repeat(11, minmax(0, 1fr));">
                @for ($slot = 1; $slot <= $totalSlot; $slot++)
                    @if (isset($kamarByUrutan[$slot]))
                        {!! $renderBtn($kamarByUrutan[$slot]) !!}
                    @else
                        <div class="rounded-2xl border-2 border-dashed border-slate-100 p-4 min-h-[80px]"></div>
                    @endif
                @endfor
            </div>
        @endif
    </div>

    {{-- Drawer --}}
    <div id="drawer" class="fixed inset-y-0 right-0 z-50 w-full md:w-96 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 border-l border-slate-100 flex flex-col">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-pink-400">Detail Kamar</h2>
            <button onclick="closeDrawer()" class="p-2 text-slate-400 hover:text-pink-400 cursor-pointer rounded-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="p-6 flex-1 space-y-6">
            <div class="bg-slate-50 p-6 rounded-[20px] text-center border border-slate-100">
                <p class="text-xs text-slate-400 uppercase tracking-widest">Nomor Kamar</p>
                <h3 id="drawer-no" class="text-4xl font-bold text-slate-900 mt-2">-</h3>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Status Hunian</label>
                <select id="drawer-status" class="w-full px-4 py-3 rounded-[14px] border border-slate-200 outline-none focus:ring-2 focus:ring-slate-900 text-sm">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                    <option value="Booking">Booking</option>
                </select>
            </div>
        </div>
        <div class="p-6 border-t border-slate-100">
            <button id="btn-simpan" onclick="simpanStatus()"
                class="w-full bg-pink-400 text-white py-3.5 rounded-[14px] font-semibold hover:bg-pink-500 transition-all duration-300 ease-in-out cursor-pointer shadow-lg flex items-center justify-center gap-2">
                Simpan Perubahan
            </button>
        </div>
    </div>

    {{-- Overlay --}}
    <div id="drawer-overlay" class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm z-40 hidden" onclick="closeDrawer()"></div>

</div>

<script>
    const CSRF = '{{ csrf_token() }}';
    let activeKamarId = null;

    // Style map untuk update DOM
    const styleMap = {
        Tersedia : { btn: 'bg-pink-50 border-pink-300 text-pink-700',   icon: 'fa-door-open',   },
        Terisi   : { btn: 'bg-gray-50 border-gray-400 text-gray-400',   icon: 'fa-door-closed', },
        Booking  : { btn: 'bg-amber-50 border-amber-300 text-amber-700',icon: 'fa-door-open',   },
    };

    function openStatusDrawer(id, nomor, status) {
        activeKamarId = id;
        document.getElementById('drawer-no').innerText         = 'Kamar ' + nomor;
        document.getElementById('drawer-status').value         = status;
        document.getElementById('drawer').classList.remove('translate-x-full');
        document.getElementById('drawer-overlay').classList.remove('hidden');
    }

    function closeDrawer() {
        document.getElementById('drawer').classList.add('translate-x-full');
        document.getElementById('drawer-overlay').classList.add('hidden');
        activeKamarId = null;
    }

    function simpanStatus() {
        if (!activeKamarId) return;

        const status  = document.getElementById('drawer-status').value;
        const btn     = document.getElementById('btn-simpan');
        const kamarBtn= document.getElementById(`kamar-btn-${activeKamarId}`);

        btn.disabled  = true;
        btn.innerHTML = `<span class="material-icons text-sm animate-spin">autorenew</span> Menyimpan...`;
        if (kamarBtn) kamarBtn.classList.add('updating');

        const formData = new FormData();
        formData.append('_token', CSRF);
        formData.append('status_kamar', status);

        fetch(`/admin/kelola-status-kamar/${activeKamarId}/status`, {
            method: 'POST',
            body  : formData,
        })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
        })
        .then(data => {
            if (data.success) {
                // ── Update tombol di denah tanpa reload ──
                updateKamarBtn(activeKamarId, status);
                closeDrawer();
                showToast(`Status kamar berhasil diubah ke ${status}.`, 'green');
            }
        })
        .catch(err => {
            showToast('Gagal menyimpan. Coba lagi.', 'red');
            console.error(err);
            if (kamarBtn) kamarBtn.classList.remove('updating');
        })
        .finally(() => {
            btn.disabled  = false;
            btn.innerHTML = 'Simpan Perubahan';
        });
    }

    function updateKamarBtn(id, newStatus) {
        const btn   = document.getElementById(`kamar-btn-${id}`);
        const icon  = document.getElementById(`kamar-icon-${id}`);
        const label = document.getElementById(`kamar-label-${id}`);
        if (!btn) return;

        const cfg = styleMap[newStatus] ?? styleMap['Tersedia'];

        // Reset semua class warna lama
        btn.classList.remove(
            'bg-pink-50','border-pink-300','text-pink-700',
            'bg-gray-50','border-gray-400','text-gray-400',
            'bg-amber-50','border-amber-300','text-amber-700',
            'updating'
        );

        // Terapkan style baru
        cfg.btn.split(' ').forEach(c => btn.classList.add(c));
        btn.dataset.status = newStatus;

        // Update onclick dengan status baru
        const nomor = btn.querySelector('span.font-bold')?.innerText ?? '';
        btn.setAttribute('onclick', `openStatusDrawer(${id}, '${nomor}', '${newStatus}')`);

        // Update icon & label
        if (icon) {
            icon.classList.remove('fa-door-open', 'fa-door-closed');
            icon.classList.add(cfg.icon);
        }
        if (label) label.innerText = newStatus;

        // Animasi pop
        btn.classList.add('updated');
        setTimeout(() => btn.classList.remove('updated'), 400);
    }

    // ── TOAST ────────────────────────────────────────────────────────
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
</script>
@endsection
