<header class="w-full h-auto bg-gray-800 flex items-center justify-between px-10 py-5">
    <div class="flex items-center gap-3 text-3xl text-green-300 font-noto-serif-display font-bold">
        <span class="material-icons">dashboard</span>
        <h1>Dashboard</h1>
    </div>

    <div class="flex items-center gap-6">
        <div class="rounded-full flex items-center overflow-hidden">
            <input type="text" placeholder="Cari sesuatu ..." class="bg-emerald-50 px-5 py-2 focus:outline-none">
            <button class="bg-emerald-50 flex items-center justify-center size-10 cursor-pointer"><span
                    class="material-icons text-2xl!">search</span></button>
        </div>

        <div class="relative flex items-center justify-center p-2">
            <button class="flex items-center justify-center cursor-pointer">
                <span
                    class="size-5 absolute top-0 right-0 flex items-center justify-center text-sm font-poppins font-bold bg-yellow-300 rounded-full">5</span>
                <span
                    class="material-icons text-3xl! text-gray-300 hover:text-green-300 transition-all duration-300 ease-in-out">notifications</span>
            </button>
        </div>

        <div class="flex items-center gap-5">
            <div>
                <h1 class="text-green-300 text-right text-lg font-bold font-poppins">Full Name</h1>
                <p class="text-gray-300 text-right text-sm font-light font-poppins">Role</p>
            </div>

            <img src="{{ asset('img/defaultpp.jpeg') }}" alt="pp"
                class="h-12 rounded-full border-3 border-green-300">
            <button class="text-gray-300 hover:text-green-300 transition-all duration-300 ease-in-out cursor-pointer">
                <span class="material-icons text-3xl!">expand_more</span>
            </button>
        </div>
    </div>
</header>
