<style>
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
        100% { transform: translateY(0px); }
    }
    @keyframes float-reverse {
        0% { transform: translateY(0px); }
        50% { transform: translateY(12px); }
        100% { transform: translateY(0px); }
    }
    @keyframes spin-slow {
        100% { transform: rotate(360deg); }
    }
    @keyframes pulse-slow {
        0%, 100% { transform: scale(1); opacity: 0.6; }
        50% { transform: scale(1.05); opacity: 0.9; }
    }
    .animate-float-1 { animation: float 6s ease-in-out infinite; }
    .animate-float-2 { animation: float 7s ease-in-out infinite 1s; }
    .animate-float-alt { animation: float-reverse 8s ease-in-out infinite; }
    .animate-spin-slow { animation: spin-slow 15s linear infinite; }
    .animate-pulse-slow { animation: pulse-slow 5s ease-in-out infinite; }
</style>

<section id="booking" class="relative w-full min-h-screen bg-pink-50 p-10 lg:p-40 grid grid-cols-1 lg:grid-cols-2 gap-10 overflow-hidden">

    <div class="absolute top-0 -left-10 w-[20rem] h-[20rem] md:w-[30rem] md:h-[30rem] z-0 animate-pulse-slow pointer-events-none">
        <svg fill="currentColor" class="text-pink-200 opacity-40 w-full h-full" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M42.7,-73.4C54.5,-65.3,62.6,-51.7,70.2,-37.7C77.8,-23.7,85,-9.3,83.1,4.1C81.2,17.5,70.2,29.9,60.5,41.9C50.8,53.9,42.4,65.5,30.3,71.2C18.2,76.9,2.4,76.7,-12.3,73.1C-27,69.5,-40.6,62.5,-52.1,51.9C-63.6,41.3,-73,27.1,-77.5,11.2C-82,-4.7,-81.6,-22.3,-73.2,-35.6C-64.8,-48.9,-48.4,-57.9,-33.7,-64.8C-19,-71.7,-6,-76.5,4.6,-82.5C15.2,-88.5,30.9,-81.5,42.7,-73.4Z" transform="translate(100 100)" />
        </svg>
    </div>

    <div class="absolute bottom-0 -right-10 w-[20rem] h-[20rem] md:w-[35rem] md:h-[35rem] z-0 animate-float-alt pointer-events-none">
        <svg fill="currentColor" class="text-pink-300 opacity-30 w-full h-full" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M48.8,-66.1C63.6,-57.1,76.2,-43.3,82,-27.1C87.8,-10.9,86.8,7.7,80.1,24.4C73.4,41.1,61,55.9,46.1,65C31.2,74.1,15.6,77.5,0.2,77.2C-15.2,76.9,-30.4,73,-43.5,63.8C-56.6,54.6,-67.6,40.1,-74.2,23.5C-80.8,6.9,-83,-11.8,-76.6,-28C-70.2,-44.2,-55.2,-57.9,-40.1,-66.8C-25,-75.7,-12.5,-79.8,1.9,-82.5C16.3,-85.2,34,-75.1,48.8,-66.1Z" transform="translate(100 100)" />
        </svg>
    </div>

    <div class="relative z-10 flex flex-col items-start gap-10 lg:gap-14 w-full">

        <div class="flex flex-col gap-4 justify-start relative w-full">
            <svg class="absolute -top-6 -left-8 w-10 h-10 text-pink-400 animate-spin-slow z-0" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
            </svg>

            <h1 class="font-noto-serif-display text-gray-800 font-bold text-5xl md:text-6xl leading-tight relative z-10">
                Booking <span class="primary-gradient-to-right bg-clip-text text-transparent">Kamar</span> Anda <br>
                <span class="primary-gradient-to-right bg-clip-text text-transparent relative inline-block">
                    Sekarang
                    <svg class="absolute w-full h-4 -bottom-1 left-0 text-pink-300 -z-10" viewBox="0 0 200 20" preserveAspectRatio="none">
                        <path d="M0 15 Q 100 0 200 15 L 200 20 L 0 20 Z" fill="currentColor"></path>
                    </svg>
                </span>
            </h1>
            <p class="text-lg font-poppins font-light text-gray-500 relative z-10">
                Klik kamar pada denah untuk melihat detail, lalu pesan jika tersedia.
            </p>

            <div class="flex flex-wrap items-center gap-4 mt-4 relative z-10">
                <button id="tab-lantai-1"
                    class="bg-mauve border-2 border-transparent text-white shadow-lg shadow-mauve/30 hover:shadow-mauve/50 hover:-translate-y-1 transition-all duration-300 ease-in-out py-2.5 px-8 md:px-10 rounded-full text-base md:text-lg font-poppins font-medium flex items-center justify-center gap-3 cursor-pointer">
                    <i class="fa-solid fa-stairs"></i>
                    <span>Lantai 1</span>
                </button>
                <button id="tab-lantai-2"
                    class="bg-white/60 backdrop-blur-md border-2 border-mauve text-mauve hover:bg-mauve/5 hover:border-mauve hover:-translate-y-1 shadow-sm transition-all duration-300 ease-in-out py-2.5 px-8 md:px-10 rounded-full text-base md:text-lg font-poppins font-medium flex items-center justify-center gap-3 cursor-pointer">
                    <i class="fa-solid fa-stairs opacity-70"></i>
                    <span>Lantai 2</span>
                </button>
            </div>
        </div>

        <div class="w-full relative z-10">
            @include('components.landing-page.denah-lantai-1')
            @include('components.landing-page.denah-lantai-2')
        </div>
    </div>

    <div class="relative z-10 flex justify-center lg:justify-end items-start mt-10 lg:mt-0 w-full h-full">
        <svg class="absolute top-20 -right-5 w-24 h-24 text-pink-300 opacity-60 z-0 animate-float-alt" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="40"/>
        </svg>

        <div class="w-full sticky top-24">
            @include('components.landing-page.rooms-view-card')
        </div>
    </div>

</section>

@include('components.landing-page.booking-form')
@include('components.landing-page.payment-form')

