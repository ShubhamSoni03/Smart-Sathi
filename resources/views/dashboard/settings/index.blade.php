@extends('dashboard.layout')

@section('title', 'Settings — Crop Guidance')

@push('styles')

<script src="https://cdn.tailwindcss.com"></script>

<script>
tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                outfit: ['Outfit', 'sans-serif'],
            },

            colors: {
                primary: '#7C5CFF',
                secondary: '#A855F7',
            },

            boxShadow: {
                premium: '0 20px 60px rgba(15,23,42,0.08)',
                glass: '0 10px 40px rgba(0,0,0,0.08)',
            }
        }
    }
}
</script>

<style>

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

*{
    font-family:'Outfit',sans-serif;
}

.settings-wrapper{
    min-height:100vh;

    background:
    radial-gradient(circle at top left,#dbeafe 0%,transparent 28%),
    radial-gradient(circle at bottom right,#ede9fe 0%,transparent 28%),
    linear-gradient(135deg,#f8fafc,#eef2ff);

    padding:32px;
    border-radius:34px;
}

.dark .settings-wrapper{
    background:
    radial-gradient(circle at top left,#312e81 0%,transparent 30%),
    radial-gradient(circle at bottom right,#1e1b4b 0%,transparent 30%),
    linear-gradient(135deg,#0f172a,#111827);
}

.glass-card{
    background:rgba(255,255,255,0.72);
    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,0.5);

    box-shadow:0 20px 60px rgba(15,23,42,0.08);

    transition:all .35s ease;
}

.dark .glass-card{
    background:rgba(17,24,39,0.72);
    border:1px solid rgba(255,255,255,0.05);
}

.glass-card:hover{
    transform:translateY(-6px);
    box-shadow:0 30px 80px rgba(15,23,42,0.12);
}

.glass-input{
    width:100%;
    border:none;
    outline:none;

    background:rgba(255,255,255,0.58);

    border:1px solid rgba(255,255,255,0.55);

    border-radius:20px;

    padding:16px 18px;

    font-size:.95rem;

    transition:all .3s ease;
}

.glass-input:focus{
    background:white;
    border-color:#7C5CFF;
    box-shadow:0 0 0 5px rgba(124,92,255,.12);
}

.dark .glass-input{
    background:rgba(15,23,42,0.6);
    color:white;
    border:1px solid rgba(255,255,255,.06);
}

.dark .glass-input:focus{
    background:rgba(15,23,42,.95);
}

.label{
    display:block;

    margin-bottom:10px;

    font-size:.72rem;

    font-weight:700;

    letter-spacing:.08em;

    text-transform:uppercase;

    color:#94a3b8;
}

.dark .label{
    color:#64748b;
}

.gradient-btn{
    background:linear-gradient(135deg,#7C5CFF,#A855F7);
}

.gradient-btn:hover{
    opacity:.92;
}

.logout-btn{
    background:linear-gradient(135deg,#f97316,#ef4444);
}

.profile-banner{
    background:
    linear-gradient(
        135deg,
        rgba(124,92,255,.18),
        rgba(168,85,247,.18)
    );
}

.info-chip{
    background:rgba(255,255,255,.55);
    border:1px solid rgba(255,255,255,.5);
    backdrop-filter:blur(10px);
}

.dark .info-chip{
    background:rgba(15,23,42,.5);
    border:1px solid rgba(255,255,255,.05);
}

.toggle-bg{
    transition:all .3s ease;
}

@media(max-width:1024px){

    .settings-wrapper{
        padding:20px;
    }

}

</style>

@endpush

@section('content')

<div class="settings-wrapper">

    {{-- HEADER --}}
    <div class="mb-10">

        <h1 class="text-4xl font-extrabold text-slate-800 dark:text-white">
            Settings
        </h1>

        <p class="text-slate-500 dark:text-slate-400 mt-3 max-w-2xl leading-7">
            Manage your profile, farming details, dashboard preferences, and account security from one premium workspace.
        </p>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))

    <div class="mb-8 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-6 py-5 text-emerald-700 dark:text-emerald-400 font-semibold shadow-lg">
        ✨ {{ session('success') }}
    </div>

    @endif

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())

    <div class="mb-8 rounded-3xl border border-red-500/20 bg-red-500/10 px-6 py-5 text-red-600 dark:text-red-400 shadow-lg">

        <ul class="space-y-2 text-sm font-medium">

            @foreach ($errors->all() as $error)

            <li>• {{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        {{-- LEFT COLUMN --}}
        <div class="glass-card rounded-[34px] p-7">

            <div class="flex items-center justify-between mb-7">

                <div>

                    <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                        Profile
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Farmer account information
                    </p>

                </div>

                <div class="w-14 h-14 rounded-3xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl">
                    👤
                </div>

            </div>

            {{-- PROFILE BANNER --}}
            <div class="profile-banner h-40 rounded-[32px] relative overflow-hidden mb-16">

                <div class="absolute inset-0 backdrop-blur-sm"></div>

                <div class="absolute left-1/2 -bottom-14 transform -translate-x-1/2">

                    <div class="relative">

                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Farmer') }}&background=7C5CFF&color=fff&size=300"
                            class="w-28 h-28 rounded-full border-4 border-white dark:border-slate-900 shadow-2xl object-cover"
                        >

                        <div class="absolute bottom-1 right-1 w-8 h-8 rounded-full bg-emerald-500 border-4 border-white dark:border-slate-900"></div>

                    </div>

                </div>

            </div>

            {{-- PROFILE FORM --}}
            <form
                action="{{ route('settings.profile.update') }}"
                method="POST"
                class="space-y-5"
            >

                @csrf
                @method('PUT')

                <div>

                    <label class="label">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', auth()->user()->name) }}"
                        class="glass-input"
                    >

                </div>

                <div>

                    <label class="label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', auth()->user()->email) }}"
                        class="glass-input"
                    >

                </div>

                <div>

                    <label class="label">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', auth()->user()->phone) }}"
                        class="glass-input"
                    >

                </div>

                <div>

                    <label class="label">
                        Farm Name
                    </label>

                    <input
                        type="text"
                        name="farm_name"
                        value="{{ old('farm_name', auth()->user()->farm_name) }}"
                        class="glass-input"
                    >

                </div>

                <div>

                    <label class="label">
                        Land Size
                    </label>

                    <input
                        type="text"
                        name="land_size"
                        value="{{ old('land_size', auth()->user()->land_size) }}"
                        placeholder="5 Acres"
                        class="glass-input"
                    >

                </div>

                <div>

                    <label class="label">
                        Preferred Crop
                    </label>

                    <input
                        type="text"
                        name="preferred_crop"
                        value="{{ old('preferred_crop', auth()->user()->preferred_crop) }}"
                        placeholder="Wheat"
                        class="glass-input"
                    >

                </div>

                <div>

                    <label class="label">
                        Budget
                    </label>

                    <input
                        type="text"
                        name="budget"
                        value="{{ old('budget', auth()->user()->budget) }}"
                        placeholder="₹50,000"
                        class="glass-input"
                    >

                </div>

                <div>

                    <label class="label">
                        Location
                    </label>

                    <input
                        type="text"
                        name="location"
                        value="{{ old('location', auth()->user()->location) }}"
                        placeholder="Haryana"
                        class="glass-input"
                    >

                </div>

                <button
                    type="submit"
                    class="gradient-btn w-full text-white font-bold py-4 rounded-2xl shadow-xl transition-all duration-300 mt-4"
                >
                    Save Profile
                </button>

            </form>

        </div>

        {{-- CENTER COLUMN --}}
        <div class="space-y-8">

            {{-- ACCOUNT PREFERENCES --}}
            <div class="glass-card rounded-[34px] p-7">

                <div class="flex items-center justify-between mb-7">

                    <div>

                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                            Preferences
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Customize your dashboard
                        </p>

                    </div>

                    <div class="w-14 h-14 rounded-3xl bg-violet-100 text-violet-600 flex items-center justify-center text-2xl">
                        ⚙️
                    </div>

                </div>

                <div class="space-y-5">

                    <div>

                        <label class="label">
                            Preferred Language
                        </label>

                        <select class="glass-input">

                            <option>English</option>
                            <option>Hindi</option>
                            <option>Punjabi</option>
                            <option>Marathi</option>

                        </select>

                    </div>

                    <div class="info-chip rounded-3xl p-5">

                        <p class="text-xs uppercase tracking-wider text-slate-400 mb-2">
                            Dashboard Status
                        </p>

                        <div class="flex items-center justify-between">

                            <h3 class="font-bold text-slate-800 dark:text-white">
                                AI Monitoring Active
                            </h3>

                            <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-600 text-xs font-bold">
                                Online
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            {{-- DARK MODE --}}
            <div class="glass-card rounded-[34px] p-7">

                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-4">

                        <div class="w-16 h-16 rounded-3xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-3xl">
                            🌙
                        </div>

                        <div>

                            <h3 class="font-bold text-lg text-slate-800 dark:text-white">
                                Dark Theme
                            </h3>

                            <p class="text-sm text-slate-500">
                                Premium night mode experience
                            </p>

                        </div>

                    </div>

                    <label class="relative inline-flex items-center cursor-pointer">

                        <input
                            type="checkbox"
                            id="darkModeToggle"
                            class="sr-only peer"
                        >

                        <div class="toggle-bg w-16 h-8 bg-slate-300 rounded-full peer-checked:bg-indigo-600 after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:w-6 after:h-6 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-8"></div>

                    </label>

                </div>

            </div>

            {{-- FARM SUMMARY --}}
            <div class="glass-card rounded-[34px] p-7">

                <div class="flex items-center justify-between mb-6">

                    <div>

                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                            Farm Summary
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Dynamic live profile data
                        </p>

                    </div>

                    <div class="w-14 h-14 rounded-3xl bg-pink-100 text-pink-600 flex items-center justify-center text-2xl">
                        🌾
                    </div>

                </div>

                <div class="grid grid-cols-2 gap-4">

                    <div class="info-chip rounded-3xl p-5">
                        <p class="text-xs text-slate-400 uppercase mb-2">Land Size</p>
                        <h3 class="font-bold text-slate-800 dark:text-white">
                            {{ auth()->user()->land_size ?? 'N/A' }}
                        </h3>
                    </div>

                    <div class="info-chip rounded-3xl p-5">
                        <p class="text-xs text-slate-400 uppercase mb-2">Crop</p>
                        <h3 class="font-bold text-slate-800 dark:text-white">
                            {{ auth()->user()->preferred_crop ?? 'N/A' }}
                        </h3>
                    </div>

                    <div class="info-chip rounded-3xl p-5">
                        <p class="text-xs text-slate-400 uppercase mb-2">Budget</p>
                        <h3 class="font-bold text-slate-800 dark:text-white">
                            {{ auth()->user()->budget ?? 'N/A' }}
                        </h3>
                    </div>

                    <div class="info-chip rounded-3xl p-5">
                        <p class="text-xs text-slate-400 uppercase mb-2">Location</p>
                        <h3 class="font-bold text-slate-800 dark:text-white">
                            {{ auth()->user()->location ?? 'N/A' }}
                        </h3>
                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="space-y-8">

            {{-- SECURITY --}}
            <div class="glass-card rounded-[34px] p-7">

                <div class="flex items-center justify-between mb-7">

                    <div>

                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                            Security
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Password protection
                        </p>

                    </div>

                    <div class="w-14 h-14 rounded-3xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl">
                        🔒
                    </div>

                </div>

                <form
                    action="{{ route('settings.password.update') }}"
                    method="POST"
                    class="space-y-5"
                >

                    @csrf
                    @method('PUT')

                    <div>

                        <label class="label">
                            Current Password
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            class="glass-input"
                        >

                    </div>

                    <div>

                        <label class="label">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="glass-input"
                        >

                    </div>

                    <div>

                        <label class="label">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="glass-input"
                        >

                    </div>

                    <button
                        type="submit"
                        class="gradient-btn w-full text-white font-bold py-4 rounded-2xl shadow-xl transition-all duration-300"
                    >
                        Update Password
                    </button>

                </form>

            </div>

            {{-- SESSION --}}
            <div class="glass-card rounded-[34px] p-7">

                <div class="flex items-center justify-between mb-7">

                    <div>

                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                            Session
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Active authenticated account
                        </p>

                    </div>

                    <div class="w-14 h-14 rounded-3xl bg-red-100 text-red-500 flex items-center justify-center text-2xl">
                        🚪
                    </div>

                </div>

                <div class="info-chip rounded-3xl p-5 mb-5">

                    <p class="text-xs uppercase tracking-wider text-slate-400 mb-2">
                        Logged In As
                    </p>

                    <h3 class="font-bold text-slate-800 dark:text-white">
                        {{ auth()->user()->email }}
                    </h3>

                </div>

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                >

                    @csrf

                    <button
                        type="submit"
                        class="logout-btn w-full text-white font-bold py-4 rounded-2xl shadow-xl transition-all duration-300"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>

const toggle = document.getElementById('darkModeToggle');

if(localStorage.getItem('darkMode') === 'enabled'){

    document.documentElement.classList.add('dark');

    toggle.checked = true;

}else{

    document.documentElement.classList.remove('dark');

}

toggle.addEventListener('change', () => {

    if(toggle.checked){

        document.documentElement.classList.add('dark');

        localStorage.setItem('darkMode','enabled');

    }else{

        document.documentElement.classList.remove('dark');

        localStorage.setItem('darkMode','disabled');

    }

});

</script>

@endsection