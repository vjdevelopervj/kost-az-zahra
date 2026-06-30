<style>
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
    @keyframes spin-slow {
        100% { transform: rotate(360deg); }
    }
    @keyframes pulse-slow {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    .animate-float-1 { animation: float 6s ease-in-out infinite; }
    .animate-float-2 { animation: float 7s ease-in-out infinite 1s; }
    .animate-float-3 { animation: float 5s ease-in-out infinite 2s; }
    .animate-float-4 { animation: float 8s ease-in-out infinite 0.5s; }
    .animate-float-5 { animation: float 6.5s ease-in-out infinite 1.5s; }
    .animate-spin-slow { animation: spin-slow 15s linear infinite; }
    .animate-pulse-slow { animation: pulse-slow 4s ease-in-out infinite; }
</style>

<section id="home" class="relative w-full min-h-screen bg-pink-50 flex items-center justify-center p-10 lg:p-40 overflow-hidden">
    
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <svg class="absolute top-[-10%] left-[-5%] w-96 h-96 text-pink-200 opacity-40 animate-pulse" fill="currentColor" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M42.7,-73.4C54.5,-65.3,62.6,-51.7,70.2,-37.7C77.8,-23.7,85,-9.3,83.1,4.1C81.2,17.5,70.2,29.9,60.5,41.9C50.8,53.9,42.4,65.5,30.3,71.2C18.2,76.9,2.4,76.7,-12.3,73.1C-27,69.5,-40.6,62.5,-52.1,51.9C-63.6,41.3,-73,27.1,-77.5,11.2C-82,-4.7,-81.6,-22.3,-73.2,-35.6C-64.8,-48.9,-48.4,-57.9,-33.7,-64.8C-19,-71.7,-6,-76.5,4.6,-82.5C15.2,-88.5,30.9,-81.5,42.7,-73.4Z" transform="translate(100 100)" />
        </svg>
        <svg class="absolute bottom-[-10%] right-[-5%] w-[30rem] h-[30rem] text-pink-300 opacity-30 animate-float-1" fill="currentColor" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M48.8,-66.1C63.6,-57.1,76.2,-43.3,82,-27.1C87.8,-10.9,86.8,7.7,80.1,24.4C73.4,41.1,61,55.9,46.1,65C31.2,74.1,15.6,77.5,0.2,77.2C-15.2,76.9,-30.4,73,-43.5,63.8C-56.6,54.6,-67.6,40.1,-74.2,23.5C-80.8,6.9,-83,-11.8,-76.6,-28C-70.2,-44.2,-55.2,-57.9,-40.1,-66.8C-25,-75.7,-12.5,-79.8,1.9,-82.5C16.3,-85.2,34,-75.1,48.8,-66.1Z" transform="translate(100 100)" />
        </svg>
    </div>

    <div class="w-full h-full flex flex-col lg:flex-row gap-10 lg:gap-5 z-10 relative">
        
        <div class="w-full lg:w-1/2 flex flex-col gap-8 justify-center z-20">
            <div class="flex items-center justify-start font-poppins gap-3 py-2 px-5 w-fit text-sky-700 bg-sky-200/80 backdrop-blur-sm rounded-full shadow-sm hover:scale-105 transition-transform duration-300">
                <span class="material-icons text-sky-600">verified</span>
                <h2 class="font-semibold tracking-wide">Kost Aman & Nyaman</h2>
            </div>
            
            <h1 class="font-noto-serif-display text-5xl lg:text-7xl font-bold text-gray-900 leading-tight">
                Temukan Kamar <br>
                <span class="primary-gradient-to-right bg-clip-text text-transparent relative">
                    Kost Nyaman
                    <svg class="absolute w-full h-4 -bottom-1 left-0 text-pink-300 -z-10" viewBox="0 0 200 20" preserveAspectRatio="none">
                        <path d="M0 15 Q 100 0 200 15 L 200 20 L 0 20 Z" fill="currentColor"></path>
                    </svg>
                </span> <br>
                Untuk Kamu
            </h1>

            <p class="font-poppins font-light text-gray-600 text-xl lg:text-2xl leading-relaxed">
                Booking kamar kost jadi lebih mudah, cepat, dan aman <br class="hidden lg:block">
                bersama <span class="font-medium text-pink-500">Kost Az-Zahra</span>.
            </p>

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-start gap-6 text-lg font-poppins mt-2">
                <button onclick="location.href='#booking'" class="group border-2 border-mauve bg-mauve px-8 py-3.5 rounded-full cursor-pointer hover:bg-mauve-hover hover:border-mauve-hover text-white shadow-lg shadow-mauve/40 transition-all duration-300 ease-in-out transform hover:-translate-y-1 flex items-center gap-3">
                    <i class="fa-solid fa-magnifying-glass group-hover:rotate-12 transition-transform duration-300"></i>
                    <span class="font-medium">Cari Kamar</span>
                </button>
                <button onclick="location.href='#about'" class="group border-2 border-mauve text-mauve px-8 py-3.5 rounded-full cursor-pointer hover:bg-mauve-hover/10 hover:text-mauve-hover transition-all duration-300 ease-in-out flex items-center gap-3">
                    <span class="font-medium">Pelajari Kost</span>
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                </button>
            </div>

            <div class="grid grid-cols-3 w-fit gap-10 mt-4 border-t border-pink-200 pt-6">
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-pink-500">29+</h1>
                    <p class="text-gray-500 font-medium text-sm mt-1">Total Kamar</p>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-pink-500">150+</h1>
                    <p class="text-gray-500 font-medium text-sm mt-1">Penyewa</p>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-pink-500">100%</h1>
                    <p class="text-gray-500 font-medium text-sm mt-1">Kenyamanan</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-start gap-4 text-base font-poppins mt-2">
                <div class="flex items-center gap-3 bg-white/80 backdrop-blur-sm py-2 px-4 rounded-full shadow-md shadow-pink-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-default">
                    <div class="bg-pink-100 text-pink-600 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fa-solid fa-person-dress"></i>
                    </div>
                    <span class="font-medium text-gray-700">Khusus Putri</span>
                </div>
                <div class="flex items-center gap-3 bg-white/80 backdrop-blur-sm py-2 px-4 rounded-full shadow-md shadow-pink-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-default">
                    <div class="bg-blue-100 text-blue-600 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fa-solid fa-map-pin"></i>
                    </div>
                    <span class="font-medium text-gray-700">Lokasi Dekat Kampus</span>
                </div>
                <div class="flex items-center gap-3 bg-white/80 backdrop-blur-sm py-2 px-4 rounded-full shadow-md shadow-pink-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-default">
                    <div class="bg-yellow-100 text-yellow-600 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                    <span class="font-medium text-gray-700">Mulai 500k/bulan</span>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 min-h-[600px] relative hidden lg:block">

            <div class="absolute top-5 left-[5%] z-10 animate-float-4">
                <svg class="absolute -top-6 -left-4 w-8 h-8 text-pink-400 animate-spin-slow z-0" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                </svg>
                <svg class="absolute -bottom-4 -right-8 w-12 h-12 text-pink-300 z-0 animate-pulse-slow" fill="currentColor" viewBox="0 0 100 100">
                    <circle cx="20" cy="20" r="5" /> <circle cx="50" cy="20" r="5" />
                    <circle cx="20" cy="50" r="5" /> <circle cx="50" cy="50" r="5" />
                </svg>

                <div class="relative flex flex-col bg-white w-52 h-[17rem] rounded-3xl overflow-hidden shadow-xl border-4 border-white group rotate-[-5deg] z-10">
                    <div class="w-full h-1/2 overflow-hidden">
                        <img src="{{asset('img/fake/br-4.jpeg')}}" alt="kamar" class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                    </div>
                    
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 bg-white text-pink-400 w-8 h-8 flex items-center justify-center rounded-full shadow-lg z-20">
                        <i class="fa-solid fa-bed text-[10px]"></i>
                    </div>

                    <div class="p-3.5 flex flex-col justify-between h-1/2 bg-pink-300 rounded-b-2xl relative overflow-hidden">
                        <svg class="absolute -bottom-2 -left-2 w-16 h-16 text-white opacity-20 z-0" viewBox="0 0 100 100" fill="currentColor">
                            <circle cx="50" cy="50" r="50"/>
                        </svg>
                        <div class="flex flex-col gap-1 relative z-10 pr-6">
                            <h1 class="font-bold font-noto-serif-display text-white text-lg">Kamar - 04</h1>
                            <p class="font-light text-[10px] text-pink-50 font-poppins line-clamp-2">Cocok untuk mahasiswi, meja belajar luas.</p>
                        </div>
                        <button class="relative z-10 bg-white hover:bg-gray-50 rounded-lg py-1 w-full text-pink-400 flex items-center justify-center gap-1.5 font-medium text-xs transition-colors shadow-sm">
                            <i class="fa-solid fa-door-open"></i> Booking
                        </button>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-0 left-[10%] z-20 animate-float-5">
                <svg class="absolute -bottom-6 -left-6 w-14 h-14 text-pink-400 z-0 animate-spin-slow" fill="none" stroke="currentColor" stroke-width="6" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40" stroke-dasharray="15 10"/>
                </svg>
                <svg class="absolute -top-4 -right-4 w-6 h-6 text-pink-300 z-0 animate-pulse-slow" fill="currentColor" viewBox="0 0 100 100">
                    <polygon points="50,10 90,90 10,90"/>
                </svg>

                <div class="relative flex flex-col bg-white w-56 h-[18rem] rounded-3xl overflow-hidden shadow-xl border-4 border-white group rotate-[3deg] z-10">
                    <div class="w-full h-1/2 overflow-hidden">
                        <img src="{{asset('img/fake/br-5.jpeg')}}" alt="kamar" class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                    </div>
                    
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 bg-white text-pink-500 w-9 h-9 flex items-center justify-center rounded-full shadow-lg z-20">
                        <i class="fa-solid fa-wind text-xs"></i>
                    </div>

                    <div class="p-4 flex flex-col justify-between h-1/2 bg-pink-400 rounded-b-2xl relative overflow-hidden">
                        <svg class="absolute -top-4 -right-4 w-20 h-20 text-white opacity-20 z-0" viewBox="0 0 100 100" fill="currentColor">
                            <polygon points="100,0 100,100 0,0"/>
                        </svg>
                        <div class="flex flex-col gap-1 relative z-10 pr-6">
                            <h1 class="font-bold font-noto-serif-display text-white text-xl">Kamar - 05</h1>
                            <p class="font-light text-[11px] text-pink-50 font-poppins line-clamp-2">Sirkulasi udara bagus, pemandangan taman.</p>
                        </div>
                        <button class="relative z-10 bg-white hover:bg-gray-50 rounded-lg py-1.5 w-full text-pink-500 flex items-center justify-center gap-1.5 font-medium text-xs transition-colors shadow-sm">
                            <i class="fa-solid fa-door-open"></i> Booking
                        </button>
                    </div>
                </div>
            </div>

            <div class="absolute top-2 right-[5%] z-30 animate-float-1">
                <svg class="absolute -top-8 -right-4 w-12 h-12 text-pink-300 z-0" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 24 24">
                    <path d="M2 12C2 12 5 5 12 12C19 19 22 12 22 12"/>
                </svg>
                <svg class="absolute -bottom-2 -left-6 w-8 h-8 text-pink-400 z-0 animate-pulse-slow" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 11H13V5C13 4.45 12.55 4 12 4C11.45 4 11 4.45 11 5V11H5C4.45 11 4 11.45 4 12C4 12.55 4.45 13 5 13H11V19C11 19.55 11.45 20 12 20C12.55 20 13 19.55 13 19V13H19C19.55 13 20 12.55 20 12C20 11.45 19.55 11 19 11Z"/>
                </svg>

                <div class="relative flex flex-col bg-white w-60 h-[19rem] rounded-3xl overflow-hidden shadow-xl border-4 border-white group rotate-[4deg] z-10">
                    <div class="w-full h-1/2 overflow-hidden">
                        <img src="{{asset('img/fake/br-1.jpeg')}}" alt="kamar" class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                    </div>
                    
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 bg-white text-pink-600 w-10 h-10 flex items-center justify-center rounded-full shadow-lg z-20">
                        <i class="fa-solid fa-star text-sm"></i>
                    </div>

                    <div class="p-4 flex flex-col justify-between h-1/2 bg-pink-500 rounded-b-2xl relative overflow-hidden">
                        <svg class="absolute bottom-0 left-0 w-full h-12 text-white opacity-10 z-0" viewBox="0 0 100 20" preserveAspectRatio="none">
                            <path d="M0 20 Q 50 0 100 20 Z" fill="currentColor"></path>
                        </svg>
                        <div class="flex flex-col gap-1 relative z-10 pr-6">
                            <h1 class="font-bold font-noto-serif-display text-white text-xl">Kamar - 01</h1>
                            <p class="font-light text-xs text-pink-100 font-poppins line-clamp-2">Fasilitas lengkap, AC, Wi-Fi kencang.</p>
                        </div>
                        <button class="relative z-10 bg-white hover:bg-gray-50 rounded-lg py-1.5 w-full text-pink-600 flex items-center justify-center gap-2 font-medium text-sm transition-colors shadow-sm">
                            <i class="fa-solid fa-door-open"></i> Booking
                        </button>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-5 right-[0%] z-30 animate-float-3">
                <svg class="absolute -bottom-6 -right-2 w-10 h-10 text-pink-500 animate-spin-slow z-0" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                </svg>
                <svg class="absolute -top-4 -left-6 w-8 h-8 text-pink-300 z-0" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="40"/>
                </svg>

                <div class="relative flex flex-col bg-white w-64 h-[20rem] rounded-3xl overflow-hidden shadow-xl border-4 border-white group rotate-[-2deg] z-10">
                    <div class="w-full h-1/2 overflow-hidden">
                        <img src="{{asset('img/fake/br-3.jpeg')}}" alt="kamar" class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                    </div>
                    
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 bg-white text-pink-400 w-11 h-11 flex items-center justify-center rounded-full shadow-lg z-20">
                        <i class="fa-solid fa-heart text-base"></i>
                    </div>

                    <div class="p-5 flex flex-col justify-between h-1/2 bg-pink-400 rounded-b-2xl relative overflow-hidden">
                        <svg class="absolute -right-4 top-0 w-24 h-24 text-white opacity-20 z-0" viewBox="0 0 100 100" fill="currentColor">
                            <circle cx="50" cy="50" r="40" stroke-dasharray="10 5" fill="none" stroke="currentColor" stroke-width="10"/>
                        </svg>
                        <div class="flex flex-col gap-1 relative z-10 pr-6">
                            <h1 class="font-bold font-noto-serif-display text-white text-xl">Kamar - 03</h1>
                            <p class="font-light text-xs text-pink-50 font-poppins line-clamp-2">Kamar hemat dengan kenyamanan maksimal.</p>
                        </div>
                        <button class="relative z-10 bg-white hover:bg-gray-50 rounded-xl py-1.5 w-full text-pink-500 flex items-center justify-center gap-2 font-medium text-sm transition-colors shadow-sm">
                            <i class="fa-solid fa-door-open"></i> Booking
                        </button>
                    </div>
                </div>
            </div>

            <div class="absolute top-1/2 left-[25%] -translate-y-1/2 z-40 animate-float-2">
                <svg class="absolute -top-10 -left-6 w-14 h-14 text-pink-500 z-0 animate-pulse-slow" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L15 9H22L16.5 14L18 21L12 17L6 21L7.5 14L2 9H9L12 2Z"/>
                </svg>
                <svg class="absolute -bottom-8 -right-8 w-16 h-16 text-pink-300 z-0" fill="currentColor" viewBox="0 0 100 100">
                    <circle cx="20" cy="20" r="6" /> <circle cx="50" cy="20" r="6" /> <circle cx="80" cy="20" r="6" />
                    <circle cx="20" cy="50" r="6" /> <circle cx="50" cy="50" r="6" /> <circle cx="80" cy="50" r="6" />
                </svg>

                <div class="relative flex flex-col bg-white w-72 h-[23rem] rounded-3xl overflow-hidden shadow-2xl shadow-pink-300 border-4 border-white group scale-105 z-10">
                    <div class="w-full h-[55%] overflow-hidden relative">
                        <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-pink-600 px-3 py-1 rounded-full text-xs font-bold z-10 shadow-sm">
                            Best Seller
                        </div>
                        <img src="{{asset('img/fake/br-2.jpeg')}}" alt="kamar" class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700">
                    </div>
                    
                    <div class="absolute right-4 top-[55%] -translate-y-1/2 bg-white text-pink-600 w-12 h-12 flex items-center justify-center rounded-full shadow-lg z-20">
                        <i class="fa-solid fa-fire text-lg"></i>
                    </div>

                    <div class="p-5 flex flex-col justify-between h-[45%] bg-pink-600 rounded-b-2xl relative overflow-hidden">
                        <svg class="absolute -bottom-5 -right-5 w-32 h-32 text-white opacity-10 z-0" fill="currentColor" viewBox="0 0 200 200">
                            <path d="M48.8,-66.1C63.6,-57.1,76.2,-43.3,82,-27.1C87.8,-10.9,86.8,7.7,80.1,24.4C73.4,41.1,61,55.9,46.1,65C31.2,74.1,15.6,77.5,0.2,77.2C-15.2,76.9,-30.4,73,-43.5,63.8C-56.6,54.6,-67.6,40.1,-74.2,23.5C-80.8,6.9,-83,-11.8,-76.6,-28C-70.2,-44.2,-55.2,-57.9,-40.1,-66.8C-25,-75.7,-12.5,-79.8,1.9,-82.5C16.3,-85.2,34,-75.1,48.8,-66.1Z" transform="translate(100 100)"/>
                        </svg>

                        <div class="flex flex-col gap-1 relative z-10 pr-6">
                            <h1 class="font-bold font-noto-serif-display text-white text-2xl">Kamar - 02</h1>
                            <p class="font-light text-xs text-pink-100 font-poppins line-clamp-2">Desain minimalis modern dengan pencahayaan alami yang sangat baik.</p>
                        </div>
                        <button class="relative z-10 bg-white hover:bg-gray-50 rounded-xl py-2.5 w-full text-pink-600 flex items-center justify-center gap-2 font-bold transition-colors shadow-sm">
                            <i class="fa-solid fa-door-open"></i> Booking Sekarang
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>