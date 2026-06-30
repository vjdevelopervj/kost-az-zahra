@extends('pages.admin.admin-page')

@section('title', 'Kelola Denah - Admin Panel Kost Az-Zahra')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Inter', sans-serif; }
    .room-card {
        cursor: grab;
        user-select: none;
        transition: all 0.2s ease;
    }
    .room-card:active { cursor: grabbing; }
    .room-card.dragging {
        opacity: 0.4;
        scale: 0.95;
    }
    .drop-zone {
        transition: all 0.2s ease;
        min-height: 80px;
    }
    .drop-zone.drag-over {
        background: #eef2ff;
        border-color: #6366f1 !important;
        scale: 1.03;
    }
    .drop-zone.occupied { border-style: solid; }
    .drop-zone.empty {
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
    }
    .drop-zone.empty.drag-over {
        border-color: #6366f1;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-pink-50 p-6 md:p-10 text-slate-700">

    {{-- Flash --}}
    @if(session('success'))
    <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h1 class="text-4xl font-bold gradient-custom-left bg-clip-text text-transparent mb-2">Kelola Denah</h1>
            <p class="text-sm text-slate-500">Atur posisi kamar dengan drag & drop. Perubahan otomatis tersimpan.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="saveUrutan()" id="btn-save"
                class="hidden bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-full font-medium transition-all duration-300 shadow-sm hover:shadow-md flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Simpan Urutan
            </button>
        </div>
    </div>

    {{-- Tab Lantai --}}
    <div class="flex gap-4 mb-8">
        <a href="{{ route('admin.kelola-denah', ['lantai' => 1]) }}"
            class="px-6 py-2 rounded-xl font-medium shadow-sm transition-all
                  {{ $lantai == 1 ? 'bg-mauve text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Lantai 1
        </a>
        <a href="{{ route('admin.kelola-denah', ['lantai' => 2]) }}"
            class="px-6 py-2 rounded-xl font-medium shadow-sm transition-all
                  {{ $lantai == 2 ? 'bg-mauve text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Lantai 2
        </a>
    </div>

    {{-- Info --}}
    <div class="mb-6 px-5 py-4 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-xl text-sm flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Drag & drop kamar untuk mengubah urutan tampilan di denah. Klik <strong>Simpan Urutan</strong> setelah selesai mengatur.
    </div>

    {{-- Grid Drag & Drop --}}
    <div class="bg-white p-6 md:p-8 rounded-[20px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] border border-slate-100">

        @if($kamars->isEmpty())
            <p class="text-center text-slate-400 py-10">Belum ada kamar di lantai ini.</p>
        @else

        {{-- Kamar yang belum diurutkan --}}
        @php $belumDiurut = $kamars->where('urutan', 0); @endphp
        @if($belumDiurut->isNotEmpty())
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
            <p class="text-sm text-amber-700 font-medium mb-3">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                Kamar berikut belum memiliki urutan — drag ke posisi yang diinginkan:
            </p>
            <div id="unordered-pool" class="flex flex-wrap gap-3">
                @foreach($belumDiurut as $kamar)
                <div class="room-card bg-white border-2 border-amber-300 rounded-xl p-3 flex flex-col items-center gap-1 w-20 shadow-sm"
                     draggable="true"
                     data-id="{{ $kamar->id_kamar }}"
                     data-nomor="{{ $kamar->nomor_kamar }}">
                    <i class="fa-solid fa-door-open text-amber-500 text-xl"></i>
                    <span class="text-sm font-bold text-slate-700">{{ $kamar->nomor_kamar }}</span>
                    <span class="text-[9px] text-slate-400 uppercase">drag me</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Grid Denah --}}
        <p class="text-sm text-slate-500 mb-4 font-medium">Grid Denah ({{ $kamars->count() }} kamar)</p>
        <div id="denah-grid" class="grid gap-3 w-full"
             style="grid-template-columns: repeat(11, minmax(0, 1fr));">

            @php
                $kamarUrut = $kamars->where('urutan', '>', 0)->sortBy('urutan');
                $maxUrutan = $kamarUrut->max('urutan') ?? 0;
                // Total slot = max urutan atau minimal 22 (2 baris x 11 col)
                $totalSlot = max($maxUrutan, 22);
                $kamarByUrutan = $kamarUrut->keyBy('urutan');
            @endphp

            @for($slot = 1; $slot <= $totalSlot; $slot++)
                @if(isset($kamarByUrutan[$slot]))
                    @php $kamar = $kamarByUrutan[$slot]; @endphp
                    @php
                        $style = match($kamar->status_kamar) {
                            'Terisi'  => 'border-slate-300 bg-slate-100 text-slate-600',
                            'Booking' => 'border-amber-300 bg-amber-50 text-amber-700',
                            default   => 'border-indigo-200 bg-indigo-50 text-indigo-700',
                        };
                    @endphp
                    <div class="drop-zone occupied room-card border-2 rounded-xl p-3 flex flex-col items-center gap-1 shadow-sm {{ $style }}"
                         draggable="true"
                         data-id="{{ $kamar->id_kamar }}"
                         data-nomor="{{ $kamar->nomor_kamar }}"
                         data-slot="{{ $slot }}">
                        <span class="text-[9px] text-slate-400 font-medium">#{{ $slot }}</span>
                        <i class="fa-solid fa-door-open text-lg"></i>
                        <span class="text-sm font-bold">{{ $kamar->nomor_kamar }}</span>
                    </div>
                @else
                    <div class="drop-zone empty flex flex-col items-center justify-center gap-1"
                         data-slot="{{ $slot }}">
                        <span class="text-[9px] text-slate-300">#{{ $slot }}</span>
                    </div>
                @endif
            @endfor

            {{-- Tombol tambah baris --}}
            <div class="col-span-11 mt-4 flex justify-center">
                <button onclick="tambahSlot()" class="text-sm text-slate-400 hover:text-indigo-600 border border-dashed border-slate-300 hover:border-indigo-400 px-6 py-2 rounded-xl transition-all">
                    + Tambah Baris
                </button>
            </div>

        </div>
        @endif
    </div>

    {{-- Lorong Labels (info saja) --}}
    <div class="mt-4 p-4 bg-white rounded-xl border border-slate-100 shadow-sm text-sm text-slate-500">
        <p class="font-medium text-slate-700 mb-2">Keterangan posisi lorong di denah publik:</p>
        <p>• Slot #1–#11 = Baris atas (B10–B5 kiri, A10–A6 kanan)</p>
        <p>• Slot #12–#22 = Baris bawah (B1–B4 kiri, A1–A5 kanan)</p>
        <p>• Slot #23–#33 = Baris ketiga (C kamar)</p>
    </div>

</div>

<script>
    let draggedEl   = null;
    let urutanData  = {}; // { id_kamar: slot }
    let totalSlot   = {{ max($kamars->where('urutan', '>',0)->max('urutan') ?? 0, 22) }};
    let hasChanges  = false;

    // ── Init urutan dari PHP ─────────────────────
    @foreach($kamars->where('urutan', '>', 0) as $k)
    urutanData[{{ $k->id_kamar }}] = {{ $k->urutan }};
    @endforeach

    // ── Drag events ──────────────────────────────
    document.addEventListener('dragstart', e => {
        const card = e.target.closest('.room-card');
        if (!card) return;
        draggedEl = card;
        setTimeout(() => card.classList.add('dragging'), 0);
    });

    document.addEventListener('dragend', e => {
        const card = e.target.closest('.room-card');
        if (card) card.classList.remove('dragging');
        draggedEl = null;
        document.querySelectorAll('.drop-zone').forEach(z => z.classList.remove('drag-over'));
    });

    document.addEventListener('dragover', e => {
        e.preventDefault();
        const zone = e.target.closest('.drop-zone');
        if (zone) zone.classList.add('drag-over');
    });

    document.addEventListener('dragleave', e => {
        const zone = e.target.closest('.drop-zone');
        if (zone) zone.classList.remove('drag-over');
    });

    document.addEventListener('drop', e => {
        e.preventDefault();
        if (!draggedEl) return;

        const targetZone = e.target.closest('.drop-zone');
        if (!targetZone) return;

        targetZone.classList.remove('drag-over');

        const targetSlot = parseInt(targetZone.dataset.slot);
        if (!targetSlot) return;

        const sourceSlot = parseInt(draggedEl.dataset.slot) || 0;
        const draggedId  = parseInt(draggedEl.dataset.id);
        const draggedNomor = draggedEl.dataset.nomor;

        // Jika target sudah terisi, swap
        const existingCard = targetZone.querySelector('.room-card');

        if (existingCard && existingCard !== draggedEl) {
            // Swap: pindahkan existingCard ke slot asal draggedEl
            if (sourceSlot > 0) {
                const sourceZone = document.querySelector(`.drop-zone[data-slot="${sourceSlot}"]`);
                if (sourceZone) {
                    existingCard.dataset.slot = sourceSlot;
                    sourceZone.appendChild(existingCard);
                    sourceZone.classList.remove('empty');
                    sourceZone.classList.add('occupied');
                    urutanData[existingCard.dataset.id] = sourceSlot;
                }
            } else {
                // Dragged dari pool, kirim existing ke pool
                const pool = document.getElementById('unordered-pool');
                if (pool) {
                    existingCard.removeAttribute('data-slot');
                    pool.appendChild(existingCard);
                    delete urutanData[existingCard.dataset.id];
                }
            }
        } else if (!existingCard && sourceSlot > 0) {
            // Source slot jadi kosong
            const sourceZone = document.querySelector(`.drop-zone[data-slot="${sourceSlot}"]`);
            if (sourceZone) {
                sourceZone.classList.remove('occupied');
                sourceZone.classList.add('empty');
                sourceZone.innerHTML = `<span class="text-[9px] text-slate-300">#${sourceSlot}</span>`;
                sourceZone.dataset.slot = sourceSlot;
            }
        }

        // Pindahkan draggedEl ke targetZone
        draggedEl.dataset.slot = targetSlot;
        targetZone.innerHTML = '';
        targetZone.classList.remove('empty');
        targetZone.classList.add('occupied');
        targetZone.appendChild(draggedEl);
        urutanData[draggedId] = targetSlot;

        markChanged();
    });

    function markChanged() {
        hasChanges = true;
        document.getElementById('btn-save').classList.remove('hidden');
    }

    function tambahSlot() {
        totalSlot += 11; // tambah 1 baris (11 kolom)
        const grid = document.getElementById('denah-grid');
        const addBtn = grid.querySelector('div.col-span-11');

        for (let i = totalSlot - 10; i <= totalSlot; i++) {
            const zone = document.createElement('div');
            zone.className = 'drop-zone empty flex flex-col items-center justify-center gap-1';
            zone.dataset.slot = i;
            zone.innerHTML = `<span class="text-[9px] text-slate-300">#${i}</span>`;
            grid.insertBefore(zone, addBtn);
        }
    }

    function saveUrutan() {
        const btn = document.getElementById('btn-save');
        btn.disabled = true;
        btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Menyimpan...`;

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('lantai', '{{ $lantai }}');
        formData.append('urutan', JSON.stringify(urutanData));

        fetch('{{ route("admin.kelola-denah.simpan") }}', {
            method: 'POST',
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Tersimpan!`;
                btn.classList.replace('bg-indigo-600', 'bg-emerald-600');
                setTimeout(() => {
                    btn.classList.replace('bg-emerald-600', 'bg-indigo-600');
                    btn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Simpan Urutan`;
                    btn.disabled = false;
                    hasChanges = false;
                }, 2000);
            }
        })
        .catch(() => {
            alert('Gagal menyimpan. Coba lagi.');
            btn.disabled = false;
            btn.innerHTML = `Simpan Urutan`;
        });
    }

    // Konfirmasi jika ada perubahan yang belum disimpan
    window.addEventListener('beforeunload', e => {
        if (hasChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
</script>
@endsection
