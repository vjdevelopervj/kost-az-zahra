<style>
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
    @keyframes float-reverse {
        0% { transform: translateY(0px); }
        50% { transform: translateY(15px); }
        100% { transform: translateY(0px); }
    }
    @keyframes spin-slow {
        100% { transform: rotate(360deg); }
    }
    @keyframes pulse-slow {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    .animate-float-main { animation: float 6s ease-in-out infinite; }
    .animate-float-alt { animation: float-reverse 7s ease-in-out infinite; }
    .animate-spin-slow { animation: spin-slow 15s linear infinite; }
    .animate-pulse-slow { animation: pulse-slow 5s ease-in-out infinite; }
</style>

<section id="about" class="relative w-full min-h-screen bg-pink-50 px-5 md:px-10 lg:px-20 py-20 lg:py-32 flex flex-col items-center justify-center overflow-hidden">
    
    <div class="absolute -top-10 -right-10 w-[18rem] h-[18rem] md:w-[25rem] md:h-[25rem] z-0 animate-pulse-slow pointer-events-none">
        <svg fill="currentColor" class="text-pink-200 opacity-50 w-full h-full" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M48.1,-63.9C60.7,-52.1,68,-33.5,72.4,-14.2C76.8,5.1,78.3,25.1,69.5,41.2C60.7,57.3,41.6,69.5,21.3,74.5C1.1,79.5,-20.3,77.3,-38.3,68.4C-56.3,59.5,-70.9,43.9,-77.8,25.2C-84.7,6.5,-83.9,-15.3,-75,-32.1C-66.1,-48.9,-49.1,-60.7,-32.5,-66.1C-15.9,-71.5,0.3,-70.5,16.5,-68.8C32.7,-67.1,48.1,-63.9,48.1,-63.9Z" transform="translate(100 100)"/>
        </svg>
    </div>

    <div class="absolute -bottom-10 -left-10 w-[20rem] h-[20rem] md:w-[28rem] md:h-[28rem] z-0 animate-float-alt pointer-events-none">
        <svg fill="currentColor" class="text-pink-300 opacity-40 w-full h-full" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M39.9,-61C52.6,-53.4,64.2,-42.6,71.5,-28.9C78.8,-15.2,81.8,1.4,78.2,16.5C74.6,31.6,64.4,45.2,51.4,55.1C38.4,65,22.6,71.2,6.1,70.9C-10.4,70.6,-26.3,63.8,-40.1,53.8C-53.9,43.8,-65.6,30.6,-71.1,14.8C-76.6,-1,-75.9,-19.4,-67.8,-33.6C-59.7,-47.8,-44.2,-57.8,-29.4,-63.9C-14.6,-70,0.9,-72.2,14.8,-69.1C28.7,-66,39.9,-61,39.9,-61Z" transform="translate(100 100)"/>
        </svg>
    </div>

    <div class="relative z-10 flex flex-col items-center gap-4 max-w-3xl mb-16 lg:mb-24">
        <svg class="absolute -top-10 -left-10 w-12 h-12 text-pink-400 animate-spin-slow z-0" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
        </svg>

        <h1 class="font-noto-serif-display text-center text-gray-800 font-bold text-5xl md:text-6xl relative z-10">
            Rumah 
            <span class="primary-gradient-to-right bg-clip-text text-transparent relative inline-block">
                Kedua
                <svg class="absolute w-full h-4 -bottom-2 left-0 text-pink-300 -z-10" viewBox="0 0 200 20" preserveAspectRatio="none">
                    <path d="M0 15 Q 100 0 200 15 L 200 20 L 0 20 Z" fill="currentColor"></path>
                </svg>
            </span> 
            Kamu
        </h1>
        <p class="text-center text-base md:text-lg font-poppins font-light text-gray-500 z-10">
            Suasana nyaman, aman, dan lingkungan yang mendukung aktivitas harian — tempat kamu merasa betah seperti di rumah sendiri.
        </p>
    </div>

    <div class="relative z-10 w-full max-w-7xl grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-20 items-center">

        <div class="relative w-full max-w-lg lg:max-w-xl mx-auto flex justify-center items-center py-10 animate-float-main group">
            
            <svg class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[130%] h-[130%] text-pink-400 z-0 scale-95 group-hover:scale-100 transition-transform duration-700 ease-out" fill="currentColor" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path d="M42.7,-73.4C54.5,-65.3,62.6,-51.7,70.2,-37.7C77.8,-23.7,85,-9.3,83.1,4.1C81.2,17.5,70.2,29.9,60.5,41.9C50.8,53.9,42.4,65.5,30.3,71.2C18.2,76.9,2.4,76.7,-12.3,73.1C-27,69.5,-40.6,62.5,-52.1,51.9C-63.6,41.3,-73,27.1,-77.5,11.2C-82,-4.7,-81.6,-22.3,-73.2,-35.6C-64.8,-48.9,-48.4,-57.9,-33.7,-64.8C-19,-71.7,-6,-76.5,4.6,-82.5C15.2,-88.5,30.9,-81.5,42.7,-73.4Z" transform="translate(100 100)"/>
            </svg>

            <svg class="absolute -top-5 -left-10 w-24 h-24 text-pink-300 z-10 animate-pulse-slow opacity-80" fill="currentColor" viewBox="0 0 100 100">
                <circle cx="10" cy="10" r="4" /> <circle cx="30" cy="10" r="4" /> <circle cx="50" cy="10" r="4" />
                <circle cx="10" cy="30" r="4" /> <circle cx="30" cy="30" r="4" /> <circle cx="50" cy="30" r="4" />
                <circle cx="10" cy="50" r="4" /> <circle cx="30" cy="50" r="4" /> <circle cx="50" cy="50" r="4" />
            </svg>

            <svg class="absolute -top-10 -right-5 w-24 h-24 text-pink-300 z-10 animate-pulse-slow opacity-80" fill="currentColor" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="4" /> <circle cx="70" cy="50" r="4" /> <circle cx="90" cy="50" r="4" />
                <circle cx="50" cy="70" r="4" /> <circle cx="70" cy="70" r="4" /> <circle cx="90" cy="70" r="4" />
                <circle cx="50" cy="90" r="4" /> <circle cx="70" cy="90" r="4" /> <circle cx="90" cy="90" r="4" />
            </svg>

            <svg class="absolute -bottom-10 -left-5 w-24 h-24 text-pink-300 z-10 animate-pulse-slow opacity-80" fill="currentColor" viewBox="0 0 100 100">
                <circle cx="10" cy="50" r="4" /> <circle cx="30" cy="50" r="4" /> <circle cx="50" cy="50" r="4" />
                <circle cx="10" cy="70" r="4" /> <circle cx="30" cy="70" r="4" /> <circle cx="50" cy="70" r="4" />
                <circle cx="10" cy="90" r="4" /> <circle cx="30" cy="90" r="4" /> <circle cx="50" cy="90" r="4" />
            </svg>

            <svg class="absolute -bottom-8 -right-12 w-20 h-20 text-pink-300 opacity-80 z-10 animate-float-alt" fill="none" stroke="currentColor" stroke-width="6" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="40"/>
            </svg>

            <img src="{{ asset('img/fake/kost.jpeg') }}" alt="about-vector"
                 class="relative z-20 w-full aspect-[4/3] object-cover rounded-3xl shadow-2xl group-hover:-translate-y-2 transition-transform duration-700 ease-out">
        </div>

        <div class="flex flex-col gap-6 relative">
            
            <svg class="absolute -right-10 top-1/2 w-14 h-14 text-pink-300 z-0 animate-pulse-slow opacity-60" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 24 24">
                <path d="M2 12C2 12 5 5 12 12C19 19 22 12 22 12"/>
            </svg>

            <div class="flex items-start gap-5 p-6 bg-white/70 backdrop-blur-md rounded-3xl shadow-lg shadow-pink-100/50 border border-white hover:-translate-y-2 transition-transform duration-500 group relative overflow-hidden cursor-default">
                <div class="absolute -right-5 -top-5 w-20 h-20 bg-pink-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex-shrink-0 flex items-center justify-center bg-blue-100 min-w-[4.5rem] h-[4.5rem] rounded-2xl shadow-sm group-hover:bg-blue-500 transition-all duration-500 relative z-10">
                    <i class="fa-solid fa-shield-halved text-3xl text-blue-500 group-hover:text-white group-hover:scale-110 transition-all duration-500"></i>
                </div>
                <div class="flex flex-col gap-1 relative z-10">
                    <h2 class="text-2xl font-noto-serif-display font-bold text-gray-800 group-hover:text-blue-600 transition-colors duration-300">Aman & Nyaman</h2>
                    <p class="font-poppins font-light text-sm md:text-base text-gray-500 leading-relaxed">Lingkungan tenang dengan keamanan terjaga penuh — sangat ideal untuk fokus belajar dan beristirahat.</p>
                </div>
            </div>

            <div class="flex items-start gap-5 p-6 bg-white/70 backdrop-blur-md rounded-3xl shadow-lg shadow-pink-100/50 border border-white hover:-translate-y-2 transition-transform duration-500 group relative overflow-hidden cursor-default">
                <div class="absolute -right-5 -top-5 w-20 h-20 bg-pink-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex-shrink-0 flex items-center justify-center bg-orange-100 min-w-[4.5rem] h-[4.5rem] rounded-2xl shadow-sm group-hover:bg-orange-500 transition-all duration-500 relative z-10">
                    <i class="fa-solid fa-map-pin text-3xl text-orange-500 group-hover:text-white group-hover:scale-110 transition-all duration-500"></i>
                </div>
                <div class="flex flex-col gap-1 relative z-10">
                    <h2 class="text-2xl font-noto-serif-display font-bold text-gray-800 group-hover:text-orange-600 transition-colors duration-300">Lokasi Strategis</h2>
                    <p class="font-poppins font-light text-sm md:text-base text-gray-500 leading-relaxed">Akses jalan mudah dan dekat ke transportasi umum, minimarket, serta kawasan kampus utama.</p>
                </div>
            </div>

            <div class="flex items-start gap-5 p-6 bg-white/70 backdrop-blur-md rounded-3xl shadow-lg shadow-pink-100/50 border border-white hover:-translate-y-2 transition-transform duration-500 group relative overflow-hidden cursor-default">
                <div class="absolute -right-5 -top-5 w-20 h-20 bg-pink-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex-shrink-0 flex items-center justify-center bg-emerald-100 min-w-[4.5rem] h-[4.5rem] rounded-2xl shadow-sm group-hover:bg-emerald-500 transition-all duration-500 relative z-10">
                    <i class="fa-solid fa-handshake text-3xl text-emerald-500 group-hover:text-white group-hover:scale-110 transition-all duration-500"></i>
                </div>
                <div class="flex flex-col gap-1 relative z-10">
                    <h2 class="text-2xl font-noto-serif-display font-bold text-gray-800 group-hover:text-emerald-600 transition-colors duration-300">Pelayanan Responsif</h2>
                    <p class="font-poppins font-light text-sm md:text-base text-gray-500 leading-relaxed">Proses booking cepat, tanpa ribet. Tim pengelola kami siap sedia membantu kendala Anda 24/7.</p>
                </div>
            </div>

            <div class="w-full h-px bg-pink-200/60 my-4 relative">
                <div class="absolute left-1/2 -top-1 -translate-x-1/2 w-8 h-2 bg-pink-400 rounded-full"></div>
            </div>

            <div class="flex flex-wrap gap-4 mt-2 relative z-10">
                <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-full shadow-md shadow-cyan-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-default border border-pink-50">
                    <div class="flex items-center justify-center bg-cyan-100 size-8 rounded-full text-cyan-500">
                        <i class="fa-solid fa-wifi text-sm"></i>
                    </div>
                    <span class="font-poppins font-medium text-gray-700 text-sm">WiFi Gratis</span>
                </div>
                
                <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-full shadow-md shadow-indigo-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-default border border-indigo-50">
                    <div class="flex items-center justify-center bg-indigo-100 size-8 rounded-full text-indigo-500">
                        <i class="fa-solid fa-car text-sm"></i>
                    </div>
                    <span class="font-poppins font-medium text-gray-700 text-sm">Area Parkir</span>
                </div>

                <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-full shadow-md shadow-green-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-default border border-green-50">
                    <div class="flex items-center justify-center bg-green-100 size-8 rounded-full text-green-500">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </div>
                    <span class="font-poppins font-medium text-gray-700 text-sm">Notif WA</span>
                </div>
            </div>

        </div>
    </div>
</section>