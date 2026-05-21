@props(['page'])

@php
    $isLogin = $page === 'login';
@endphp

<div class="auth-left">
    <!-- Replace this src with your downloaded cartoon farmer image later -->
    <img src="https://images.unsplash.com/photo-1592982537447-6f2cf331b2c4?auto=format&fit=crop&q=80&w=1200" 
         alt="Smart Agriculture" class="auth-hero-img">
    
    <div class="auth-hero-overlay"></div>
    
    <!-- Floating Background Particles -->
    <div class="auth-particles">
        <div class="auth-particle" style="left: 10%; width: 6px; height: 6px; animation-delay: 0s;"></div>
        <div class="auth-particle" style="left: 30%; width: 10px; height: 10px; animation-delay: 2s;"></div>
        <div class="auth-particle" style="left: 60%; width: 8px; height: 8px; animation-delay: 5s;"></div>
        <div class="auth-particle" style="left: 80%; width: 14px; height: 14px; animation-delay: 1s;"></div>
    </div>

    <!-- Glassmorphism Hero Card -->
    <div class="auth-hero-content animate-slide-up">
        <div class="auth-hero-card">
            <h1 class="auth-title" style="color: white;">Smart Farming Starts Here</h1>
            <p style="color: rgba(255,255,255,0.85); margin-bottom: 2rem; font-size: 1.1rem; line-height: 1.6;">
                Access real-time crop analytics, weather tracking, and smart market trends all in one beautiful dashboard.
            </p>

            <div style="display: flex; gap: 1.5rem;">
                <div style="background: rgba(255,255,255,0.15); padding: 1.25rem; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);">
                    <div style="font-family: 'Instrument Serif', serif; font-size: 2.5rem; line-height: 1;">+24%</div>
                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-top: 5px; opacity: 0.8;">Yield Forecast</div>
                </div>
                <div style="background: rgba(255,255,255,0.15); padding: 1.25rem; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);">
                    <div style="font-family: 'Instrument Serif', serif; font-size: 2.5rem; line-height: 1;">A.I.</div>
                    <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-top: 5px; opacity: 0.8;">Crop Analysis</div>
                </div>
            </div>
        </div>
    </div>
</div>