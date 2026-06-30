{{-- components/admin-header.blade.php --}}
@props(['title', 'subtitle', 'icon'])
<header class="w-full flex items-center justify-between px-10 py-6 bg-white shadow-sm rounded-b-3xl">
    <div class="flex items-center gap-4">
        <span class="material-icons text-5xl text-pink-500">{{ $icon }}</span>
        <div>
            <h1 class="text-2xl font-bold font-noto-serif-display text-gray-800">{{ $title }}</h1>
            <p class="text-gray-500 font-poppins text-sm">{{ $subtitle }}</p>
        </div>
    </div>
</header>
