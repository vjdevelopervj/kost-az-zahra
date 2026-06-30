<aside id="sidebar" class="relative bg-white w-75 h-full flex flex-col p-5 justify-between transition-all duration-300 ease-in-out overflow-hidden">

    <section class="w-full flex flex-col gap-5 min-w-0">
        {{-- Logo --}}
        <div class="flex items-center">
            <img id="logo-sidebar" src="{{ asset('img/logo-kost-az-zahra-gelap.png') }}" alt="logo" class="h-14 transition-all duration-300">
        </div>

        <div class="w-full h-px bg-white/20"></div>

        {{-- MAIN MENU --}}
        <div class="flex flex-col gap-1">
            {{-- Label tetap ada tapi invisible saat collapsed agar tinggi tidak berubah --}}
            <p class="teks-sidebar text-black/50 font-poppins text-xs font-semibold tracking-widest px-3 mb-1 sidebar-label">MAIN MENU</p>
            <p class="hidden text-black/50 font-poppins text-xs font-semibold tracking-widest px-3 mb-1 sidebar-label-placeholder" aria-hidden="true">&nbsp;</p>

            @php
                $currentRoute = request()->route()?->getName();

                $mainMenus = [
                    ['route' => 'admin.dashboard',      'icon' => 'dashboard',         'label' => 'Dashboard'],
                    ['route' => 'admin.kamar',          'icon' => 'bed',               'label' => 'Kelola Kamar'],
                    ['route' => 'admin.booking',        'icon' => 'event',             'label' => 'Kelola Booking'],
                    ['route' => 'admin.penyewa',        'icon' => 'people',            'label' => 'Kelola Penyewa'],
                    ['route' => 'admin.statuskamar',    'icon' => 'done_all',          'label' => 'Kelola Status Kamar'],
                    ['route' => 'admin.kelola-denah',   'icon' => 'map',               'label' => 'Kelola Denah'],
                ];

                $otherMenus = [
                    ['route' => '',  'icon' => 'supervisor_account', 'label' => 'Pengguna'],
                    ['route' => '',  'icon' => 'message',            'label' => 'Admin Message'],
                    ['route' => '',  'icon' => 'edit_document',      'label' => 'Kelola Laporan'],
                    ['route' => '',  'icon' => 'settings',           'label' => 'Pengaturan'],
                ];
            @endphp

            @foreach($mainMenus as $menu)
                @php $isActive = $currentRoute === $menu['route']; @endphp
                <a href="{{ $menu['route'] ? route($menu['route']) : '#' }}"
                    class="sidebar-item flex items-center gap-4 px-3 py-2.5 rounded-xl font-poppins font-light transition-all duration-200 group
                        {{ $isActive ? 'bg-pink-400/20 text-pink-600 font-medium' : 'text-black/80 hover:bg-pink-400/10 hover:text-black' }}">
                    <span class="material-icons text-xl flex-shrink-0 {{ $isActive ? 'text-pink-600' : 'text-black/70 group-hover:text-black' }}">
                        {{ $menu['icon'] }}
                    </span>
                    <span class="teks-sidebar text-sm whitespace-nowrap">{{ $menu['label'] }}</span>
                    @if($isActive)
                        <span class="teks-sidebar ml-auto w-1.5 h-1.5 rounded-full bg-pink-600 flex-shrink-0"></span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="w-full h-px bg-white/20"></div>

        {{-- OTHER MENU --}}
        {{-- <div class="flex flex-col gap-1">
            <p class="teks-sidebar text-black/50 font-poppins text-xs font-semibold tracking-widest px-3 mb-1 sidebar-label">OTHER MENU</p>
            <p class="hidden text-black/50 font-poppins text-xs font-semibold tracking-widest px-3 mb-1 sidebar-label-placeholder" aria-hidden="true">&nbsp;</p>

            @foreach($otherMenus as $menu)
                @php $isActive = $menu['route'] && $currentRoute === $menu['route']; @endphp
                <a href="{{ $menu['route'] ? route($menu['route']) : '#' }}"
                    class="sidebar-item flex items-center gap-4 px-3 py-2.5 rounded-xl font-poppins font-light transition-all duration-200 group
                        {{ $isActive ? 'bg-pink-400/20 text-pink-600 font-medium' : 'text-black/80 hover:bg-pink-400/10 hover:text-black' }}">
                    <span class="material-icons text-xl flex-shrink-0 {{ $isActive ? 'text-pink-600' : 'text-black/70 group-hover:text-black' }}">
                        {{ $menu['icon'] }}
                    </span>
                    <span class="teks-sidebar text-sm whitespace-nowrap">{{ $menu['label'] }}</span>
                </a>
            @endforeach
        </div> --}}
    </section>

    {{-- Logout --}}
    <section class="flex flex-col gap-3">
        <div class="w-full h-px bg-white/20"></div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full p-3 flex items-center justify-center cursor-pointer gap-3 font-poppins text-white bg-pink-400 hover:bg-pink-500 transition-all duration-200 rounded-xl font-medium text-sm shadow-sm">
                <span class="material-icons text-lg flex-shrink-0">logout</span>
                <span class="teks-sidebar">Logout</span>
            </button>
        </form>
    </section>
</aside>

<button id="sidebar-arrow-btn" class="absolute top-7 -right-4 bg-white rounded-full flex items-center justify-center text-pink-400 cursor-pointer hover:text-white/70 transition-all duration-300 ease-in-out z-20 shadow-md">
    <span id="arrow-icon" class="material-icons text-4xl!">chevron_left</span>
</button>

<script>
    const sidebar             = document.getElementById("sidebar");
    const arrowIcon           = document.getElementById("arrow-icon");
    const logoSidebar         = document.getElementById("logo-sidebar");
    const sidebarArrowBtn     = document.getElementById("sidebar-arrow-btn");
    const sidebarTexts        = document.querySelectorAll(".teks-sidebar");
    const sidebarLabels       = document.querySelectorAll(".sidebar-label");
    const sidebarLabelPlaceholders = document.querySelectorAll(".sidebar-label-placeholder");
    const sidebarItems        = document.querySelectorAll(".sidebar-item");

    const logoWithText    = "{{ asset('img/logo-kost-az-zahra-gelap.png') }}";
    const logoWithoutText = "{{ asset('img/logo-kost-az-zahra-no-text-gelap.png') }}";

    let isCollapsed = false;

    sidebarArrowBtn.addEventListener('click', function () {
        isCollapsed = !isCollapsed;

        sidebar.classList.toggle("w-28", isCollapsed);
        sidebar.classList.toggle("w-75", !isCollapsed);

        arrowIcon.classList.toggle("rotate-180", isCollapsed);

        // Teks menu
        sidebarTexts.forEach(el => el.classList.toggle("hidden", isCollapsed));

        // Label "MAIN MENU" / "OTHER MENU" — swap antara label asli & placeholder
        sidebarLabels.forEach(el => el.classList.toggle("hidden", isCollapsed));
        sidebarLabelPlaceholders.forEach(el => el.classList.toggle("hidden", !isCollapsed));

        // Saat collapsed: icon centered (hapus gap & padding kiri, justify-center)
        sidebarItems.forEach(el => {
            if (isCollapsed) {
                el.classList.remove("gap-4", "px-3");
                el.classList.add("justify-center", "px-0");
            } else {
                el.classList.add("gap-4", "px-3");
                el.classList.remove("justify-center", "px-0");
            }
        });

        logoSidebar.src = isCollapsed ? logoWithoutText : logoWithText;
    });
</script>