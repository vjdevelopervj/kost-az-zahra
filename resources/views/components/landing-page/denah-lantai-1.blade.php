<div id="denah-lantai-1" class="flex flex-col items-center bg-white/60 backdrop-blur-xl border border-pink-100 rounded-3xl shadow-xl shadow-pink-100/50 w-full overflow-hidden transition-all duration-500 animate-float-1">
    
    <div class="w-full border-b border-pink-100 bg-white/40 p-5 grid grid-cols-1 xl:grid-cols-2 gap-4 items-center">
        <div class="flex items-center justify-start gap-4">
            <div class="h-12 w-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-pink-100 to-pink-200 text-center shadow-sm">
                <i class="fa-solid fa-map text-2xl text-pink-600"></i>
            </div>
            <div class="text-left font-poppins">
                <h1 class="text-lg font-bold text-gray-800">Denah Kost - Lantai 1</h1>
                <p class="font-light text-gray-500 text-sm mt-0.5">
                    <i class="fa-solid fa-hand-pointer text-pink-400 mr-1 animate-pulse"></i> Klik kamar untuk detail
                </p>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-start xl:justify-end gap-3 font-light font-poppins text-xs sm:text-sm">
            <div class="bg-white px-3 py-1.5 rounded-full border border-pink-50 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-dot text-pink-500"></i> <span class="font-medium text-gray-700">Tersedia</span>
            </div>
            <div class="bg-white px-3 py-1.5 rounded-full border border-yellow-50 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-dot text-yellow-400"></i> <span class="font-medium text-gray-700">Booking</span>
            </div>
            <div class="bg-white px-3 py-1.5 rounded-full border border-gray-50 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-dot text-gray-400"></i> <span class="font-medium text-gray-700">Terisi</span>
            </div>
        </div>
    </div>

    @php
        $kamarLantai1 = isset($kamarsLantai1) ? $kamarsLantai1 : collect();
        $kamarByUrutan = $kamarLantai1->where('urutan', '>', 0)->keyBy('urutan');

        $maxUrutan = $kamarByUrutan->keys()->max() ?? 0;
        $maxSlot = max($maxUrutan, 33);
        $maxSlot = ceil($maxSlot / 11) * 11; 

        $renderKamarPublik = function ($kamar) {
            if (!$kamar) return "<div></div>"; 

            $nomor = $kamar->nomor_kamar;
            $status = $kamar->status_kamar;
            $harga = $kamar->harga;
            $id = $kamar->id_kamar;

            $gambar = htmlspecialchars($kamar->gambar ?? '', ENT_QUOTES);
            $spec = htmlspecialchars($kamar->spesifikasi ?? '', ENT_QUOTES);
            $fas = htmlspecialchars($kamar->fasilitas ?? '', ENT_QUOTES);

            if ($status === 'Terisi') {
                return "<button disabled title='Kamar sudah terisi'
                    class='flex cursor-not-allowed flex-col w-full items-center justify-center rounded-xl border border-gray-400 bg-gray-50 text-gray-400 p-2 sm:p-3 shadow-inner'>
                    <i class='fa-solid fa-door-closed text-xl mb-1'></i>
                    <h1 class='text-xs sm:text-sm font-poppins font-bold'>{$nomor}</h1>
                </button>";
            }

            $btnStyle = $status === 'Booking'
                ? 'border-yellow-200 bg-yellow-50/80 text-yellow-600 hover:bg-yellow-400 hover:text-white shadow-sm hover:shadow-yellow-300/50'
                : 'border-pink-200 bg-white text-pink-500 hover:bg-pink-500 hover:text-white shadow-sm hover:shadow-pink-400/50 hover:border-pink-500';

            return "<button 
                data-id='{$id}' 
                data-nomor='{$nomor}' 
                data-status='{$status}' 
                data-harga='{$harga}' 
                data-gambar='{$gambar}' 
                data-spec='{$spec}' 
                data-fas='{$fas}' 
                onclick='handleRoomClick(this)'
                class='flex cursor-pointer flex-col w-full items-center justify-center rounded-xl border-2 {$btnStyle} p-2 sm:p-3 transition-all duration-300 ease-in-out hover:-translate-y-1 group relative overflow-hidden'>
                <div class='absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity'></div>
                <i class='fa-solid fa-door-open text-xl mb-1 group-hover:scale-110 transition-transform'></i>
                <h1 class='text-xs sm:text-sm font-poppins font-bold'>{$nomor}</h1>
            </button>";
        };
    @endphp

    <div id="room-card-container" class="grid grid-cols-11 gap-1.5 sm:gap-2.5 p-4 sm:p-5 w-full relative z-10">
        @for($i = 1; $i <= $maxSlot; $i++)
            {!! $renderKamarPublik($kamarByUrutan->get($i) ?? null) !!}

            @if($i == 11)
                <div class="col-span-6 py-3 text-left text-xs sm:text-base text-pink-400">
                    <h1 class="font-poppins font-medium"><i class="fa-solid fa-signs-post mr-2"></i>Lorong ar-razzaq</h1>
                </div>
                <div class="col-span-5 py-3 text-right text-xs sm:text-base text-pink-400">
                    <h1 class="font-poppins font-medium">Lorong as-salam<i class="fa-solid fa-signs-post ml-2"></i></h1>
                </div>
            @endif

            @if($i == 33)
                <div class="col-span-4 py-3 text-right text-xs sm:text-base text-pink-400">
                    <h1 class="font-poppins font-medium">al-mujiib<i class="fa-solid fa-signs-post ml-2"></i></h1>
                </div>
                <div class="col-span-7 py-3 text-right text-xs sm:text-base text-pink-400">
                    <h1 class="font-poppins font-medium">al-mujiib<i class="fa-solid fa-signs-post ml-2"></i></h1>
                </div>
            @endif
        @endfor
    </div>
</div>