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
</head>

<body class="bg-pink-50 w-full min-h-screen flex font-poppins overflow-hidden">

    <!-- ============================================================== -->
    <!-- BAGIAN KIRI: FORM LOGIN -->
    <!-- ============================================================== -->
    <section
        class="relative w-full lg:w-1/2 h-screen flex flex-col items-center justify-center px-5 lg:px-20 bg-pink-50">

        <!-- Dekorasi Subtle Glow -->
        <div
            class="absolute top-[-10%] left-[-10%] w-[25rem] h-[25rem] bg-pink-600 rounded-full mix-blend-screen filter blur-[120px] opacity-20 z-0 pointer-events-none">
        </div>

        <!-- Logo -->
        <a href="/" class="absolute top-8 left-8 md:top-10 md:left-10 z-20">
            <img src="{{ asset('img/logo-kost-az-zahra-terang.png') }}" alt="logo-kost"
                class="h-14 md:h-16 object-contain hover:scale-105 transition-transform duration-300">
        </a>

        <!-- Card Login -->
        <div
            class="relative z-10 bg-white shadow-2xl shadow-black/40 rounded-3xl p-8 md:p-12 w-full max-w-md flex flex-col gap-8">

            <!-- Header Card -->
            <div class="flex flex-col items-center justify-center gap-3 text-center">
                <div
                    class="size-16 rounded-2xl bg-pink-100 text-pink-400 flex items-center justify-center shadow-inner mb-2">
                    <span class="material-icons text-3xl">admin_panel_settings</span>
                </div>
                <h1 class="text-3xl md:text-4xl font-noto-serif-display font-bold text-pink-400">Admin Login</h1>
                <p class="text-sm font-light text-gray-500">Silahkan input username dan password anda di bawah</p>
            </div>

            @if (session('error'))
                <div
                    class="w-full bg-red-200 rounded-lg text-red-800 gap-3 font-poppins font-light flex items-center justify-center p-3">
                    <span class="material-icons">notifications</span>
                    <p>{{session ('error')}}</p>
                </div>
            @endif

            <!-- Form Tag Asli Milikmu -->
            <form action="{{ route('admin.auth') }}" method="POST" class="flex flex-col gap-6">
                @csrf

                <!-- Input Username -->
                <div class="flex flex-col gap-2">
                    <label for="text" class="text-sm font-medium text-pink-400 flex items-center gap-2">
                        <span class="material-icons text-gray-400 text-sm">person</span>
                        <span>Username</span>
                    </label>
                    <input type="text" name="username" placeholder="Input username ..."
                        class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 font-poppins text-gray-700 focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400 transition-all duration-300 shadow-sm">
                </div>

                <!-- Input Password -->
                <div class="flex flex-col gap-2">
                    <label for="password" class="text-sm font-medium text-pink-400 flex items-center gap-2">
                        <span class="material-icons text-gray-400 text-sm">password</span>
                        <span>Password</span>
                    </label>
                    <input type="password" name="password" placeholder="Input password ..."
                        class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 font-poppins text-gray-700 focus:outline-none focus:border-pink-400 focus:ring-1 focus:ring-pink-400 transition-all duration-300 shadow-sm">
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="mt-2 w-full py-3.5 bg-pink-400 text-pink-50 hover:bg-pink-500 rounded-xl font-medium shadow-lg shadow-pink-800/30 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer hover:-translate-y-0.5">
                    <span class="material-icons text-lg">login</span>
                    <span>Login</span>
                </button>

                <!-- Tombol Kembali -->
                <a href="/"
                    class="flex items-center justify-center gap-2 mt-2 text-gray-500 hover:text-pink-400 transition-colors duration-300 text-sm">
                    <span class="material-icons text-sm">arrow_back</span>
                    <span>Kembali</span>
                </a>
            </form>

        </div>
    </section>

    <!-- ============================================================== -->
    <!-- BAGIAN KANAN: GAMBAR HERO -->
    <!-- ============================================================== -->
    <section class="hidden lg:block lg:w-1/2 h-screen relative">
        <!-- Gambar polos tanpa gradasi atau opacity -->
        <img src="{{ asset('img/login-hero.png') }}" alt="Login Cover" class="w-full h-full object-cover object-center">
    </section>

</body>

</html>
