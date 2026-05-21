<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Crop Guidance</title>
    
    <!-- 1. Include your fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- 2. Import your Tailwind & Custom auth CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/css/auth.css'])
</head>
<body class="auth-body">

    <!-- Floating Background Glass Blobs -->
    <div class="auth-bg-blobs">
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>
        <div class="auth-blob auth-blob-3"></div>
    </div>

    <!-- Main Container -->
    <div class="auth-container">
        
        <!-- LEFT SIDE: Hero Image & Overlay -->
        <div class="auth-left">
            <!-- Replace this src with your Cartoon Farmer Image path -->
            <img src="https://images.unsplash.com/photo-1628352081506-83c43123ed6d?auto=format&fit=crop&q=80&w=1200" alt="Farmer illustration" class="auth-hero-img">
            
            <div class="auth-hero-overlay"></div>
            
            <!-- Animated Glowing Particles -->
            <div class="auth-particles">
                <div class="auth-particle" style="left: 10%; width: 6px; height: 6px; animation-duration: 15s; top: 80%;"></div>
                <div class="auth-particle" style="left: 30%; width: 10px; height: 10px; animation-duration: 22s; top: 90%;"></div>
                <div class="auth-particle" style="left: 60%; width: 8px; height: 8px; animation-duration: 18s; top: 85%;"></div>
                <div class="auth-particle" style="left: 80%; width: 12px; height: 12px; animation-duration: 25s; top: 95%;"></div>
            </div>

            <!-- Left Side Glass Info Card -->
            <div class="auth-hero-content animate-slide-up">
                <div class="auth-hero-card">
                    <h2 class="auth-title" style="color: white; font-size: 3rem;">Grow Smarter.</h2>
                    <p style="color: rgba(255,255,255,0.85); font-size: 1.1rem; margin-bottom: 2.5rem;">Join thousands of modern farmers using our AI ecosystem to monitor health, forecast yield, and boost productivity.</p>
                    
                    <div style="display: flex; gap: 1.5rem;">
                        <div style="background: rgba(0,0,0,0.25); padding: 1.25rem; border-radius: 20px; flex: 1; border: 1px solid rgba(255,255,255,0.1);">
                            <h4 style="font-size: 1.8rem; font-weight: 600; color: #DCCB8F;">+24%</h4>
                            <p style="font-size: 0.8rem; font-weight: 500; opacity: 0.8; letter-spacing: 0.05em; text-transform: uppercase;">Yield Forecast</p>
                        </div>
                        <div style="background: rgba(0,0,0,0.25); padding: 1.25rem; border-radius: 20px; flex: 1; border: 1px solid rgba(255,255,255,0.1);">
                            <h4 style="font-size: 1.8rem; font-weight: 600; color: #A8B58A;">98%</h4>
                            <p style="font-size: 0.8rem; font-weight: 500; opacity: 0.8; letter-spacing: 0.05em; text-transform: uppercase;">AI Accuracy</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE: Registration Form -->
        <div class="auth-right">
            <div class="auth-glass-card animate-fade-in">
                <h1 class="auth-title">Join Crop Guidance</h1>
                <p class="auth-subtitle">Setup your AI-powered smart farm profile.</p>

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <!-- Full Name -->
                    <x-ui.input 
                        id="name" 
                        type="text" 
                        label="Full Name" 
                        placeholder="John Farmer"
                        required
                    >
                        <x-slot name="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </x-slot>
                    </x-ui.input>

                    <!-- Grid for Email & Phone -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <x-ui.input 
                            id="email" 
                            type="email" 
                            label="Email" 
                            placeholder="john@farm.com"
                            required
                        >
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                            </x-slot>
                        </x-ui.input>

                        <x-ui.input 
                            id="phone" 
                            type="tel" 
                            label="Phone Number" 
                            placeholder="+1..."
                            required
                        >
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </x-slot>
                        </x-ui.input>
                    </div>

                    <!-- Grid for Passwords -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <x-ui.input 
                            id="password" 
                            type="password" 
                            label="Password" 
                            placeholder="••••••••"
                            required
                        >
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </x-slot>
                        </x-ui.input>

                        <x-ui.input 
                            id="password_confirmation" 
                            type="password" 
                            label="Confirm" 
                            placeholder="••••••••"
                            required
                        >
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </x-slot>
                        </x-ui.input>
                    </div>

                    <div class="auth-input-group" style="margin-bottom: 2rem;">
                        <label class="auth-checkbox-wrap">
                            <input type="checkbox" required class="auth-checkbox">
                            <span>I agree to the <a href="#" class="auth-link">Terms of Service</a> & <a href="#" class="auth-link">Privacy Policy</a></span>
                        </label>
                    </div>

                    <button type="submit" class="auth-btn-primary" style="margin-top: 1rem;">
                        Create Account
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </button>

                    <div class="auth-divider">or register with</div>

                    <button type="button" class="auth-btn-google">
                        <svg viewBox="0 0 24 24" width="20" height="20" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/><path d="M1 1h22v22H1z" fill="none"/></svg>
                        Sign up with Google
                    </button>

                    <p style="text-align: center; margin-top: 2rem; color: var(--color-auth-gray); font-size: 0.95rem;">
                        Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>