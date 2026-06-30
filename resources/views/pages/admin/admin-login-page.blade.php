<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        @keyframes float-reverse {
            0% { transform: translateY(0px); }
            50% { transform: translateY(10px); }
            100% { transform: translateY(0px); }
        }
        @keyframes spin-slow {
            100% { transform: rotate(360deg); }
        }
        @keyframes fade-in-up {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-float-reverse { animation: float-reverse 7s ease-in-out infinite; }
        .animate-spin-slow { animation: spin-slow 15s linear infinite; }
        .animate-fade-in-up { animation: fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</head>

<body class="bg-pink-50 w-full min-h-screen flex font-poppins overflow-hidden">

    <section class="relative w-full lg:w-1/2 h-screen flex flex-col items-center justify-center px-5 sm:px-10 lg:px-20 bg-pink-50 overflow-hidden">

        <a href="/" class="absolute top-8 left-8 md:top-10 md:left-10 z-30 group">
            <img src="{{ asset('img/logo-kost-az-zahra-terang.png') }}" alt="logo-kost"
                class="h-12 md:h-14 object-contain transition-transform duration-500 group-hover:scale-105 group-hover:rotate-1">
        </a>

        <div class="absolute top-10 -left-10 w-[12rem] h-[12rem] md:w-[16rem] md:h-[16rem] z-0 animate-float pointer-events-none">
            <svg fill="currentColor" class="text-pink-200 opacity-50 w-full h-full" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path d="M42.7,-73.4C54.5,-65.3,62.6,-51.7,70.2,-37.7C77.8,-23.7,85,-9.3,83.1,4.1C81.2,17.5,70.2,29.9,60.5,41.9C50.8,53.9,42.4,65.5,30.3,71.2C18.2,76.9,2.4,76.7,-12.3,73.1C-27,69.5,-40.6,62.5,-52.1,51.9C-63.6,41.3,-73,27.1,-77.5,11.2C-82,-4.7,-81.6,-22.3,-73.2,-35.6C-64.8,-48.9,-48.4,-57.9,-33.7,-64.8C-19,-71.7,-6,-76.5,4.6,-82.5C15.2,-88.5,30.9,-81.5,42.7,-73.4Z" transform="translate(100 100)" />
            </svg>
        </div>

        <div class="absolute bottom-5 -right-5 w-[14rem] h-[14rem] md:w-[18rem] md:h-[18rem] z-0 animate-float-reverse pointer-events-none">
            <svg fill="currentColor" class="text-pink-300 opacity-40 w-full h-full" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path d="M48.8,-66.1C63.6,-57.1,76.2,-43.3,82,-27.1C87.8,-10.9,86.8,7.7,80.1,24.4C73.4,41.1,61,55.9,46.1,65C31.2,74.1,15.6,77.5,0.2,77.2C-15.2,76.9,-30.4,73,-43.5,63.8C-56.6,54.6,-67.6,40.1,-74.2,23.5C-80.8,6.9,-83,-11.8,-76.6,-28C-70.2,-44.2,-55.2,-57.9,-40.1,-66.8C-25,-75.7,-12.5,-79.8,1.9,-82.5C16.3,-85.2,34,-75.1,48.8,-66.1Z" transform="translate(100 100)" />
            </svg>
        </div>

        <div class="absolute top-[20%] right-[10%] w-[20rem] h-[20rem] bg-pink-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 z-0 pointer-events-none"></div>

        <div class="relative z-10 bg-white/90 backdrop-blur-xl shadow-2xl shadow-pink-900/10 border border-white rounded-[2rem] p-8 md:p-10 w-full max-w-md flex flex-col gap-8 animate-fade-in-up">
            
            <svg class="absolute -top-6 -left-6 w-12 h-12 text-pink-400 animate-spin-slow z-0" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
            </svg>

            <svg class="absolute -bottom-8 -right-8 w-24 h-24 text-pink-300 opacity-50 z-0 animate-float" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="40"/>
            </svg>

            <div class="flex flex-col items-center justify-center gap-3 text-center relative z-10">
                <div class="size-16 rounded-2xl bg-gradient-to-br from-pink-100 to-pink-200 text-pink-500 flex items-center justify-center shadow-inner mb-1 relative group">
                    <div class="absolute inset-0 bg-pink-400 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity duration-300 scale-110"></div>
                    <span class="material-icons text-3xl transform group-hover:scale-110 transition-transform duration-300">admin_panel_settings</span>
                </div>
                <h1 class="text-3xl md:text-4xl font-noto-serif-display font-bold text-gray-800 tracking-tight">
                    Admin <span class="text-pink-500">Login</span>
                </h1>
                <p class="text-sm font-light text-gray-500">Silahkan input username dan password Anda di bawah.</p>
            </div>

            {{-- Container Error (AJAX Ready, Tersembunyi secara default) --}}
            <div id="error-alert" class="hidden w-full bg-rose-50 border border-rose-200 rounded-xl text-rose-600 gap-3 font-poppins font-medium text-sm flex items-center justify-start p-4 animate-[bounce_0.5s_ease-in-out]">
                <span class="material-icons text-rose-500">error_outline</span>
                <p id="error-message"></p>
            </div>

            {{-- Ditambahkan ID 'login-form' --}}
            <form id="login-form" action="{{ route('admin.auth') }}" method="POST" class="flex flex-col gap-5 relative z-10">
                @csrf

                <div class="flex flex-col gap-2 group">
                    <label for="username" class="text-xs font-semibold text-gray-500 uppercase tracking-widest flex items-center gap-2 transition-colors group-focus-within:text-pink-500">
                        <span>Username</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-gray-400 group-focus-within:text-pink-500 transition-colors">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        <input type="text" name="username" id="username" placeholder="Masukkan username admin..." required
                            class="w-full bg-gray-50/50 border border-gray-200 rounded-xl py-3.5 pl-11 pr-4 font-poppins text-sm text-gray-800 focus:bg-white focus:outline-none focus:border-pink-400 focus:ring-4 focus:ring-pink-400/10 transition-all duration-300 shadow-sm">
                    </div>
                </div>

                <div class="flex flex-col gap-2 group mt-1">
                    <label for="password" class="text-xs font-semibold text-gray-500 uppercase tracking-widest flex items-center gap-2 transition-colors group-focus-within:text-pink-500">
                        <span>Password</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-gray-400 group-focus-within:text-pink-500 transition-colors">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" placeholder="Masukkan password..." required
                            class="w-full bg-gray-50/50 border border-gray-200 rounded-xl py-3.5 pl-11 pr-4 font-poppins text-sm text-gray-800 focus:bg-white focus:outline-none focus:border-pink-400 focus:ring-4 focus:ring-pink-400/10 transition-all duration-300 shadow-sm">
                    </div>
                </div>

                {{-- Ditambahkan ID pada button, span text, dan icon --}}
                <button type="submit" id="login-btn"
                    class="mt-4 w-full py-3.5 bg-gradient-to-r from-pink-400 to-pink-500 text-white hover:from-pink-500 hover:to-pink-600 rounded-xl font-bold tracking-wide shadow-lg shadow-pink-500/30 hover:shadow-pink-500/50 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer hover:-translate-y-0.5 active:scale-[0.98] disabled:opacity-70 disabled:cursor-not-allowed">
                    <span id="btn-text">Login Masuk</span>
                    <i id="btn-icon" class="fa-solid fa-arrow-right-to-bracket text-sm"></i>
                </button>

                <a href="/"
                    class="flex items-center justify-center gap-2 mt-2 text-gray-400 hover:text-pink-500 transition-colors duration-300 text-sm font-medium group/back">
                    <i class="fa-solid fa-arrow-left text-xs group-hover/back:-translate-x-1 transition-transform"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </form>

        </div>
    </section>

    <section class="hidden lg:block lg:w-1/2 h-screen relative bg-pink-100">
        <img src="{{ asset('img/fake/login-vektor.png') }}" alt="Login Cover" class="w-full h-full object-cover object-center animate-[fade-in-up_1s_ease-out]">
    </section>

    {{-- SCRIPT AJAX PROSES LOGIN TANPA REFRESH (TANPA UBAH TEKS TOMBOL) --}}
    <script>
        document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah reload halaman secara default

            let form = this;
            let loginBtn = document.getElementById('login-btn');
            let errorAlert = document.getElementById('error-alert');
            let errorMessage = document.getElementById('error-message');

            // Kunci tombol sejenak agar user tidak klik 2 kali, tapi teks tetap "Login Masuk"
            loginBtn.disabled = true;
            errorAlert.classList.add('hidden'); // Sembunyikan alert error yang lama

            let formData = new FormData(form);

            // Kirim data ke backend Laravel secara real-time
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Jika sukses: langsung alihkan halaman ke Dashboard
                    window.location.href = data.redirect;
                } else {
                    // Jika gagal: tampilkan pesan kesalahan ke dalam UI
                    errorMessage.innerText = data.message;
                    errorAlert.classList.remove('hidden');

                    // Buka kembali tombol agar bisa diklik lagi
                    loginBtn.disabled = false;
                }
            })
            .catch(error => {
                // Jika server mati atau ada error sistem fatal
                errorMessage.innerText = 'Terjadi kesalahan sistem, coba lagi nanti.';
                errorAlert.classList.remove('hidden');
                
                // Buka kembali tombol
                loginBtn.disabled = false;
            });
        });
    </script>

</body>

</html>