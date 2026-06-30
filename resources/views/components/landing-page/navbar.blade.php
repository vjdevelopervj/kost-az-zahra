<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<header id="navbar" class="bg-transparent px-40 py-10 fixed top-0 w-full z-50">
    <nav class="flex items-center justify-between">
        <a href="" id="logo" class="flex items-center gap-3">
            <img id="logo-navbar" src="{{ asset('img/logo-kost-az-zahra-gelap.png') }}" alt="logo"
                class="h-14" />
        </a>
        <menu id="menu"
            class="bg-pink-400 flex shadow-lg items-center px-10 rounded-full py-3 gap-8 justify-center text-gray-100 font-light font-poppins">
            <a href="#home" class="transition-all duration-300 ease-in-out hover:text-white">Home</a>
            <a href="#about" class="transition-all duration-300 ease-in-out hover:text-white">About</a>
            <a href="#booking" class="transition-all duration-300 ease-in-out hover:text-white">Booking</a>
            <a href="#lihatstatus" class="transition-all duration-300 ease-in-out hover:text-white">Lihat
                Status</a>
        </menu>
        <a href="{{ route('adminlogin.page') }}" id="login-btn"
            class="bg-gray-800 px-8 py-3 font-poppins rounded-full shadow-lg text-white flex items-center justify-center gap-3 cursor-pointer hover:bg-pink-500 hover:text-white transition-all duration-300 ease-in-out">
            <i class="fa-solid fa-right-to-bracket"></i>
            <span>Login Admin</span>
        </a>
    </nav>
</header>

{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.getElementById('menu');
        const logo = document.getElementById('logo-navbar');
        const loginBtn = document.getElementById('login-btn');
        const menuLinks = document.querySelectorAll('#menu a');

        const targetSectionHome = document.getElementById('home');
        const targetSectionAbout = document.getElementById('about');
        const targetSectionBooking = document.getElementById('booking');
        const targetSectionLihatStatus = document.getElementById('lihatstatus');

        const logoTerang = "{{ asset('img/logo-kost-az-zahra-terang.png') }}";
        const logoGelap = "{{ asset('img/logo-kost-az-zahra-gelap.png') }}";

        const opsiObserver = {
            root: null,
            threshold: 0.5
        };

        const sectionObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.id;

                    // ==========================================
                    // 1. TAHAP RESET (Sapu Bersih Semua Class)
                    // ==========================================

                    // Reset Navbar
                    navbar.classList.remove(
                        'bg-transparent', 'bg-pink-800', 'bg-pink-50', 'bg-gray-800',
                        'text-white', 'text-gray-50', 'text-gray-800', 'text-gray-300',
                        'shadow-lg'
                    );

                    // Reset Semua Hyperlink Menu
                    menuLinks.forEach(link => {
                        link.classList.remove('hover:text-white',
                            'hover:text-pink-300', 'hover:text-pink-500');
                    });

                    // Reset Tombol Login
                    loginBtn.classList.remove(
                        'bg-gray-800', 'bg-pink-400', 'bg-white',
                        'text-white', 'text-gray-800', 'text-gray-50',
                        'shadow-lg'
                    );


                    // ==========================================
                    // 2. TAHAP APPLY (Tambahkan Class Sesuai Section)
                    // ==========================================

                    if (id === 'about') {
                        navbar.classList.add('bg-pink-800', 'text-gray-50', 'shadow-lg');
                        menuLinks.forEach(link => link.classList.add('hover:text-pink-300'));
                        loginBtn.classList.add('bg-gray-800', 'text-white', 'shadow-lg');
                        logo.src = logoGelap;
                    } else if (id === 'booking') {
                        navbar.classList.add('bg-pink-50', 'text-gray-800', 'shadow-lg');
                        menuLinks.forEach(link => link.classList.add('hover:text-pink-500'));
                        loginBtn.classList.add('bg-pink-400', 'text-gray-800', 'shadow-lg');
                        logo.src = logoTerang;
                    } else if (id === 'lihatstatus') {
                        navbar.classList.add('bg-pink-800', 'text-gray-50', 'shadow-lg');
                        menuLinks.forEach(link => link.classList.add('hover:text-pink-300'));
                        loginBtn.classList.add('bg-gray-800', 'text-white', 'shadow-lg');
                        logo.src = logoGelap;
                    } else if (id === 'home') {
                        navbar.classList.add('bg-transparent', 'text-white');
                        menuLinks.forEach(link => link.classList.add('hover:text-pink-300'));
                        loginBtn.classList.add('bg-gray-800', 'text-white');
                        logo.src = logoTerang;
                    }
                }
            });
        }, opsiObserver);

        if (targetSectionHome) sectionObserver.observe(targetSectionHome);
        if (targetSectionAbout) sectionObserver.observe(targetSectionAbout);
        if (targetSectionBooking) sectionObserver.observe(targetSectionBooking);
        if (targetSectionLihatStatus) sectionObserver.observe(targetSectionLihatStatus);
    });
</script> --}}
