@props(['title' => 'Settings', 'subtitle' => 'Manage your Crop Guidance account and preferences.'])

<header class="flex items-center justify-between gap-4 rounded-[28px] bg-white/70 backdrop-blur-xl border border-black/5 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.15)] px-6 py-4 transition hover:shadow-[0_15px_50px_-15px_rgba(0,0,0,0.2)]">
    <div>
        <h1 class="font-outfit text-3xl lg:text-4xl font-semibold text-[#2D2A26]">{{ $title }}</h1>
        <p class="text-sm text-[#7A746B] mt-1">{{ $subtitle }}</p>
    </div>

    <div class="flex items-center gap-3">
        <button class="flex items-center gap-2 rounded-full bg-white/80 border border-black/5 px-4 py-2 text-sm text-[#2D2A26] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Search
        </button>

        <button class="relative rounded-full bg-white/80 border border-black/5 p-2.5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#2D2A26]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/>
            </svg>
            <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-[#D97706]"></span>
        </button>

        <img src="https://i.pravatar.cc/100?img=12" alt="Profile" class="h-10 w-10 rounded-full border-2 border-white shadow-md object-cover"/>
    </div>
</header>
