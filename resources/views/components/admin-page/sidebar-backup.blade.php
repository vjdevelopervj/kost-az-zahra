<aside id="sidebar" class="relative bg-pink-400 w-75 h-full flex flex-col p-5 justify-between transition-all duration-300 ease-in-out">
    <button id="sidebar-arrow-btn" class="absolute -right-4 top-7 bg-pink-400 rounded-full flex items-center justify-center text-white cursor-pointer hover:text-green-300 transition-all duration-300 ease-in-out">
        <span id="arrow-icon" class="material-icons text-4xl!">chevron_left</span>
    </button>
    <section class="w-full flex flex-col gap-5">
        <div class="flex items-center justify-between">
            <img id="logo-sidebar" src="{{ asset('img/logo-kost-az-zahra-terang.png') }}" alt="logo-terang" class="h-14">
        </div>

        <div class="w-full h-[0.1px] bg-gray-300"></div>

        <menu class="flex flex-col gap-3 p-3">
            <div class="flex flex-col text-gray-300 font-poppins text-sm">
                <span class="teks-sidebar">MAIN MENU</span>
                {{-- <span class="w-full h-[0.1px] bg-gray-300" ></span> --}}
            </div>

            <menu class="flex flex-col gap-5 p-3">
                <div><a href="{{route('admin.dashboard')}}" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">dashboard</span> <span class="teks-sidebar">Dashboard</span></a></div>
                <div><a href="{{route('admin.kamar')}}" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">bed</span> <span class="teks-sidebar">Kelola Kamar</span></a></div>
                <div><a href="{{route('admin.booking')}}" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">event</span> <span class="teks-sidebar">Kelola Booking</span></a></div>
                <div><a href="{{route('admin.penyewa')}}" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">people</span> <span class="teks-sidebar">Kelola Penyewa</span></a></div>
                <div><a href="{{route('admin.statuskamar')}}" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">done_all</span> <span class="teks-sidebar">Kelola Status Kamar</span></a></div>
                <div><a href="{{route('admin.kelola-denah')}}" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">map</span> <span class="teks-sidebar">Kelola Denah</span></a></div>
            </menu>

            <div class="flex flex-col text-gray-300 font-poppins text-sm">
                <span class="teks-sidebar">OTHER MENU</span>
                {{-- <span class="w-full h-[0.1px] bg-gray-300" ></span> --}}
            </div>

            <menu class="flex flex-col gap-5 p-3">
                <div><a href="" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">supervisor_account</span> <span class="teks-sidebar">Pengguna</span></a></div>
                <div><a href="" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">message</span> <span class="teks-sidebar">Admin Message</span></a></div>
                <div><a href="" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">edit_document</span> <span class="teks-sidebar">Kelola Laporan</span></a></div>
                <div><a href="" wire:navigate
                        class="text-gray-100 hover:text-green-300 transition-all duration-300 ease-in-out flex items-center gap-5 font-light font-poppins"><span
                            class="material-icons">settings</span> <span class="teks-sidebar">Pengaturan</span></a></div>
            </menu>
        </menu>
    </section>

    <section class="flex flex-col justify-center gap-5">
        {{-- <div class="w-full h-[0.1px] bg-gray-300"></div>

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-5">
                <img src="{{ asset('img/defaultpp.jpeg') }}" alt="profile-default"
                    class="h-14 rounded-full border-3 border-green-300">
                <div class="flex flex-col justify-center">
                    <h1 class="text-green-300 font-bold font-poppins text-lg">Full Name</h1>
                    <p class="text-gray-300 font-light font-poppins text-sm">Role</p>
                </div>
            </div>

            <button class="text-gray-200 hover:text-green-300 transition-all duration-300 ease-in-out cursor-pointer flex items-center justify-center">
                <span class="material-icons text-2xl!">settings</span>
            </button>
        </div> --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full p-3 flex items-center justify-center cursor-pointer gap-3 font-poppins bg-gray-50 hover:bg-gray-200 transition-all duration-300 ease-in-out rounded-full">
                <span class="material-icons">logout</span>
                <span class="teks-sidebar">Logout</span>
            </button>
        </form>
    </section>
</aside>

<script>
    const sidebar = document.getElementById("sidebar")
    const arrowIcon = document.getElementById("arrow-icon")
    const logoSidebar = document.getElementById("logo-sidebar");
    const logoWithText = "{{ asset('img/logo-kost-az-zahra-terang.png') }}";
    const logoWithoutText = "{{ asset('img/logo-kost-az-zahra-no-text-terang.png') }}";
    const sidebarArrowBtn = document.getElementById("sidebar-arrow-btn");
    const sidebarText = document.querySelectorAll(".teks-sidebar");

    sidebarArrowBtn.addEventListener('click', function() {

        sidebar.classList.toggle("w-75")
        sidebar.classList.toggle("w-28")

        arrowIcon.classList.toggle("rotate-180")

        sidebarText.forEach(function(teks) {
            teks.classList.toggle("hidden");
        });

        if (logoSidebar.src.includes('no-text')) {
            logoSidebar.src = logoWithText;
        } else {
            logoSidebar.src = logoWithoutText;
        }

    });
</script>
