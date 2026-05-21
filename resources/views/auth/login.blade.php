<x-auth-layout title="Login | Crop Guidance">
    
    <!-- Pass the Left Hero Content via the named slot -->
    <x-slot name="hero">
        <div class="auth-particles">
            <div class="auth-particle" style="left: 10%; width: 6px; height: 6px;"></div>
            <div class="auth-particle" style="left: 40%; width: 10px; height: 10px; animation-duration: 25s;"></div>
            <div class="auth-particle" style="left: 80%; width: 8px; height: 8px; animation-duration: 20s;"></div>
        </div>

        <img src="https://images.unsplash.com/photo-1592982537447-6f2a6a0c7c18?auto=format&fit=crop&q=80&w=1200" alt="Agriculture Background" class="auth-hero-img">
        <div class="auth-hero-overlay"></div>
        
        <div class="auth-hero-content animate-fade-in delay-200">
            <div class="auth-hero-card">
                <h1 class="auth-title" style="color: white;">Smart Farming<br>Starts Here.</h1>
                <p style="color: rgba(255,255,255,0.8); margin-bottom: 2rem;">Access real-time crop analytics, weather tracking, and smart market trends all in one beautiful dashboard.</p>
                
                <!-- Small dashboard preview stats inside hero -->
                <div class="flex gap-4">
                    <div class="glass p-4 rounded-xl flex-1 text-center">
                        <span class="block text-3xl font-bold" style="color: var(--color-auth-sage);">+24%</span>
                        <span class="text-xs uppercase tracking-wider opacity-70">Yield Forecast</span>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- The actual Login Form side (Right side) -->
    <x-ui.glass-card>
        <div class="text-center mb-8">
            <h2 class="auth-title">Welcome Back</h2>
            <p class="auth-subtitle">Log in to your Crop Guidance dashboard.</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <x-ui.input 
                id="email" 
                type="email" 
                label="Email Address" 
                placeholder="farmer@example.com"
                required
            >
                <x-slot name="icon">
                    <!-- Lucide Mail Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                </x-slot>
            </x-ui.input>

            <x-ui.input 
                id="password" 
                type="password" 
                label="Password" 
                placeholder="••••••••"
                required
            >
                <x-slot name="icon">
                    <!-- Lucide Lock Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </x-slot>
            </x-ui.input>

            <div class="flex items-center justify-between mt-4 mb-8">
                <label class="auth-checkbox-wrap">
                    <input type="checkbox" name="remember" class="auth-checkbox">
                    Remember me
                </label>
                <a href="#" class="auth-link text-sm">Forgot password?</a>
            </div>

            <x-ui.button type="submit" class="mb-4">
                Sign In
            </x-ui.button>
            
            <div class="auth-divider">or continue with</div>

            <x-ui.button type="button" variant="google">
                <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Google
            </x-ui.button>
            
            <p class="text-center mt-8 text-sm text-(--color-auth-gray)]">
                Don't have an account? 
                <a href="{{ route('register') }}" class="auth-link">Register here</a>
            </p>
        </form>
    </x-ui.glass-card>
</x-auth-layout>