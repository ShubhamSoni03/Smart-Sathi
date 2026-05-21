@extends('layouts.app')

@section('title', 'Crop Guidance System')

@section('content')
<section class="hero-section max-w-7xl mx-auto px-5 md:px-8 py-8 md:py-16 flex flex-col lg:flex-row gap-12 items-center">
    <div class="hero-content flex-1">
        <p class="tagline text-2xl md:text-3xl font-extrabold tracking-wide mb-3">🌾 Smart farming support</p>
        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight bg-gradient-to-r from-emerald-800 to-green-700 bg-clip-text text-transparent drop-shadow-sm">
            Crop Guidance System for Better Farming Decisions
        </h1>
        <p class="hero-text text-lg md:text-xl text-gray-700 mt-6 leading-relaxed border-l-4 border-green-500 pl-5">
            A simple Laravel project for farmers to explore crop guidance, farming tips, and mandi price information from one clean dashboard.
        </p>
        <div class="hero-actions flex flex-wrap gap-5 mt-10">
            <a href="{{ route('mandi.index') }}" class="btn-primary bg-gradient-to-r from-green-600 to-emerald-600 text-white px-7 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                📈 Check Mandi Prices
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </a>
            <a href="#features" class="btn-secondary bg-white border-2 border-green-500 text-green-700 px-7 py-3 rounded-full font-semibold hover:bg-green-50 transition-all duration-300 flex items-center gap-2">
                ✨ View Features
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
        </div>
    </div>
    <div class="hero-card flex-1 bg-white/70 backdrop-blur-sm rounded-2xl shadow-2xl p-6 md:p-8 border border-green-100">
        <h2 class="text-2xl font-bold text-green-800 flex items-center gap-2 border-b border-green-200 pb-3">
            <span class="text-3xl">🌿</span> Today’s Focus
        </h2>
        <ul class="mt-5 space-y-4 text-gray-800">
            <li class="flex items-center gap-3 text-lg bg-green-50/70 p-3 rounded-xl transition-all hover:translate-x-2">✅ Check market price before selling</li>
            <li class="flex items-center gap-3 text-lg bg-green-50/70 p-3 rounded-xl transition-all hover:translate-x-2">✅ Choose crops according to season</li>
            <li class="flex items-center gap-3 text-lg bg-green-50/70 p-3 rounded-xl transition-all hover:translate-x-2">✅ Reduce guesswork in farming</li>
        </ul>
        <div class="mt-6 text-sm text-emerald-600 italic flex justify-end">⚡ AI-ready insights</div>
    </div>
</section>

<section id="features" class="features-section max-w-7xl mx-auto px-5 md:px-8 py-16 md:py-20">
    <h2 class="text-4xl md:text-5xl font-extrabold text-center text-emerald-800 relative inline-block w-full mb-14">
        🌟 Project Features
        <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-green-500 rounded-full mt-2"></span>
    </h2>
    <div class="features-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @php
            $features = [
                ['icon' => '🌾', 'title' => 'Crop Recommendation', 'text' => 'Get smart suggestions based on soil, climate, and season for maximum yield.'],
                ['icon' => '📊', 'title' => 'Live Mandi Prices', 'text' => 'Real-time market prices to help you sell crops at the best rates.'],
                ['icon' => '🌦️', 'title' => 'Weather Alerts', 'text' => 'Seasonal forecasts and weather-based farming advisory.'],
                ['icon' => '🧑‍🌾', 'title' => 'Expert Tips', 'text' => 'Step-by-step farming techniques and pest management guides.'],
                ['icon' => '📅', 'title' => 'Sowing Calendar', 'text' => 'Optimal planting windows for Kharif, Rabi & Zaid seasons.'],
                ['icon' => '🤝', 'title' => 'Market Trends', 'text' => 'Price analytics and demand trends for better decision making.']
            ];
        @endphp
        @foreach($features as $feature)
            <div class="feature-card bg-white/80 rounded-2xl p-6 shadow-md border border-green-100 hover:border-green-300 transition-all duration-300">
                <div class="feature-icon text-5xl mb-4">{{ $feature['icon'] }}</div>
                <h3 class="text-2xl font-bold text-green-800 mb-2">{{ $feature['title'] }}</h3>
                <p class="text-gray-600 leading-relaxed">{{ $feature['text'] }}</p>
                <div class="mt-4 text-green-500 text-sm font-medium opacity-0 group-hover:opacity-100 transition">Learn more →</div>
            </div>
        @endforeach
    </div>
</section>

<section class="guide-section max-w-7xl mx-auto px-5 md:px-8 py-16 bg-gradient-to-r from-green-100/50 to-emerald-100/50 rounded-3xl my-8">
    <h2 class="text-4xl md:text-5xl font-extrabold text-center text-emerald-800 mb-12 flex items-center justify-center gap-3">
        📚 Basic Crop Guidance <span class="text-3xl animate-pulse">🌱</span>
    </h2>
    <div class="guide-grid grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white/80 p-7 rounded-2xl shadow-md border-l-8 border-yellow-500 transition-all duration-300 hover:shadow-xl">
            <h3 class="text-2xl font-bold text-amber-700 flex items-center gap-2">🌞 Kharif Season</h3>
            <p class="mt-3 text-gray-700">Rice, maize, cotton, soybean and groundnut are common choices. Sowing: June-July, Harvest: Oct-Nov.</p>
            <div class="mt-4 text-amber-600 text-sm font-medium">☀️ Monsoon crops</div>
        </div>
        <div class="bg-white/80 p-7 rounded-2xl shadow-md border-l-8 border-blue-500 transition-all duration-300 hover:shadow-xl">
            <h3 class="text-2xl font-bold text-blue-700 flex items-center gap-2">❄️ Rabi Season</h3>
            <p class="mt-3 text-gray-700">Wheat, mustard, gram, barley and peas are commonly grown. Sowing: Oct-Dec, Harvest: Mar-Apr.</p>
            <div class="mt-4 text-blue-600 text-sm font-medium">🌾 Winter harvest</div>
        </div>
        <div class="bg-white/80 p-7 rounded-2xl shadow-md border-l-8 border-green-500 transition-all duration-300 hover:shadow-xl">
            <h3 class="text-2xl font-bold text-green-700 flex items-center gap-2">🍉 Zaid Season</h3>
            <p class="mt-3 text-gray-700">Watermelon, cucumber, muskmelon and summer vegetables are useful options. Sowing: Mar-Jun.</p>
            <div class="mt-4 text-green-600 text-sm font-medium">💧 Short duration crops</div>
        </div>
    </div>
    <div class="text-center mt-12">
        <a href="{{ route('mandi.index') }}" class="inline-flex items-center gap-2 bg-emerald-700 text-white px-6 py-3 rounded-full font-semibold hover:bg-emerald-800 transition-all hover:gap-3 shadow-md">
            Explore Mandi Prices 🚜
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    </div>
</section>

{{-- Extra micro interaction: floating icons motion --}}
<style>
    /* Additional motion for guide icons & feature icons */
    .feature-icon {
        transition: transform 0.2s ease-out;
    }
    .feature-card:hover .feature-icon {
        transform: scale(1.1) translateY(-4px) rotate(2deg);
    }
    .hero-actions a {
        transition: all 0.2s cubic-bezier(0.2, 0.9, 0.5, 1.2);
    }
    .hero-actions a:active {
        transform: scale(0.96);
    }
    .guide-grid > div {
        transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.2);
    }
    @keyframes gentlePulse {
        0% { text-shadow: 0 0 0px rgba(74,222,128,0);}
        50% { text-shadow: 0 0 8px rgba(74,222,128,0.5);}
        100% { text-shadow: 0 0 0px rgba(74,222,128,0);}
    }
    .tagline {
        animation: shimmer 4s infinite, gentlePulse 2s infinite;
    }
</style>
@endsection