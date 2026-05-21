{{-- resources/views/layout.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Crop Guidance System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Custom animations & motion styles --}}
    <style>
        /* Reset & base smoothness */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            overflow-x: hidden;
        }
        
        /* ========== ANIMATION KEYFRAMES ========== */
        @keyframes fadeUp {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInLeft {
            0% {
                opacity: 0;
                transform: translateX(-50px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes fadeInRight {
            0% {
                opacity: 0;
                transform: translateX(50px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes scaleGlow {
            0% {
                opacity: 0;
                transform: scale(0.92);
                filter: blur(2px);
            }
            100% {
                opacity: 1;
                transform: scale(1);
                filter: blur(0);
            }
        }
        
        @keyframes floatSoft {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
            100% {
                transform: translateY(0px);
            }
        }
        
        @keyframes pulseSubtle {
            0% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.3);
            }
            70% {
                box-shadow: 0 0 0 12px rgba(34, 197, 94, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
            }
        }
        
        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }
        
        /* Animation classes */
        .animate-fadeUp {
            animation: fadeUp 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
            opacity: 0;
        }
        
        .animate-fadeLeft {
            animation: fadeInLeft 0.7s ease-out forwards;
            opacity: 0;
        }
        
        .animate-fadeRight {
            animation: fadeInRight 0.7s ease-out forwards;
            opacity: 0;
        }
        
        .animate-scaleGlow {
            animation: scaleGlow 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.2) forwards;
            opacity: 0;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        
        /* Navbar with motion */
        .nav-wrap {
            background: rgba(22, 101, 52, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            animation: fadeUp 0.6s ease-out;
        }
        
        .nav-wrap:hover {
            background: rgba(20, 83, 45, 0.98);
        }
        
        .brand {
            transition: transform 0.25s ease;
            display: inline-block;
        }
        
        .brand:hover {
            transform: scale(1.05) rotate(-1deg);
        }
        
        .nav-links a {
            position: relative;
            transition: all 0.25s ease;
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0%;
            height: 2px;
            background: #facc15;
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        /* Buttons motion */
        .btn-primary, .btn-secondary {
            transition: all 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            display: inline-block;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.2);
        }
        
        .btn-secondary:hover {
            transform: translateY(-3px);
            background-color: #eef2ff;
            border-color: #3b82f6;
        }
        
        /* Hero card floating */
        .hero-card {
            transition: all 0.3s ease;
            animation: floatSoft 5s ease-in-out infinite;
        }
        
        .hero-card:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 35px -12px rgba(0, 0, 0, 0.2);
        }
        
        /* Feature cards staggered + hover lift */
        .feature-card {
            transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.2);
            backdrop-filter: blur(2px);
        }
        
        .feature-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 30px 40px -18px rgba(0, 0, 0, 0.25);
            background: white;
        }
        
        .feature-icon {
            transition: transform 0.25s ease;
            display: inline-block;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.2) rotate(3deg);
        }
        
        /* Guide cards hover effect */
        .guide-grid > div {
            transition: all 0.3s ease;
            border-radius: 1rem;
        }
        
        .guide-grid > div:hover {
            transform: translateY(-8px);
            background: white;
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
            border-color: #86efac;
        }
        
        /* Footer subtle animation */
        .footer {
            transition: background 0.3s;
        }
        
        /* Scroll reveal styling (JS will add classes) */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(35px);
            transition: all 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        
        .reveal-on-scroll.revealed {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Shimmer effect for badges */
        .tagline {
            background: linear-gradient(90deg, #fbbf24, #eab308, #fbbf24);
            background-size: 200% auto;
            animation: shimmer 3s linear infinite;
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            font-weight: 700;
        }
        
        /* Custom pulse for CTA */
        .btn-primary {
            animation: pulseSubtle 2s infinite;
        }
        
        .btn-primary:hover {
            animation: none;
        }
        
        /* smooth hovers for all links */
        a, button {
            cursor: pointer;
        }
    </style>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-gradient-to-br from-green-50 via-emerald-50 to-lime-50 text-slate-900">
    <nav class="nav-wrap fixed top-0 left-0 w-full z-50 py-4 px-6 md:px-12 shadow-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center flex-wrap gap-3">
            <a href="{{ route('home') }}" class="brand text-2xl font-bold text-white tracking-tight flex items-center gap-2">
                <span class="text-3xl animate-bounce hover:animate-none transition-all">🌱</span> 
                <span class="bg-gradient-to-r from-yellow-200 to-yellow-400 bg-clip-text text-transparent">CropGuide</span>
            </a>
            <div class="nav-links flex gap-6 text-white font-medium">
                <a href="{{ route('home') }}" class="hover:text-yellow-200 transition">🏠 Home</a>
                <a href="{{ route('mandi.index') }}" class="hover:text-yellow-200 transition">📊 Live Mandi Prices</a>
            </div>
        </div>
    </nav>

    <main class="pt-24">
        @yield('content')
    </main>

    <footer class="footer mt-20 bg-emerald-900 text-white py-8 text-center border-t border-emerald-700">
        <div class="container mx-auto px-4">
            <p class="opacity-90 hover:opacity-100 transition duration-300">
                © {{ date('Y') }} Crop Guidance System. 🌾 Built with Laravel, Blade, Tailwind & smooth motion.
            </p>
            <p class="text-sm mt-2 text-emerald-200">✨ Smart farming — animated insights for better yield ✨</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // INTERSECTION OBSERVER for scroll-triggered animations
        (function() {
            // Add reveal class to sections and elements we want to animate on scroll
            const elementsToReveal = document.querySelectorAll('.features-section, .guide-section, .hero-card, .feature-card, .guide-grid > div');
            
            elementsToReveal.forEach(el => {
                // avoid adding duplicate class
                if (!el.classList.contains('reveal-on-scroll')) {
                    el.classList.add('reveal-on-scroll');
                }
            });
            
            // Specifically make sure hero-content gets left animation, but we use manual approach:
            const heroContent = document.querySelector('.hero-content');
            if(heroContent && !heroContent.classList.contains('animate-fadeLeft')) {
                heroContent.style.opacity = '0';
                heroContent.style.animation = 'fadeInLeft 0.8s ease-out forwards';
            }
            
            // Also ensure feature cards inside grid get staggered effect on scroll
            const featureCards = document.querySelectorAll('.feature-card');
            featureCards.forEach((card, idx) => {
                card.style.transitionDelay = `${idx * 0.05}s`;
            });
            
            // Setup Intersection Observer
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        // Optional: small extra effect for guide children
                        if (entry.target.classList.contains('guide-grid')) {
                            const items = entry.target.querySelectorAll('div');
                            items.forEach((item, i) => {
                                item.style.animation = `fadeUp 0.5s ease-out ${i * 0.1}s forwards`;
                                item.style.opacity = '0';
                                item.style.animationFillMode = 'forwards';
                            });
                        }
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });
            
            elementsToReveal.forEach(el => observer.observe(el));
            
            // Additional observer for guide-grid children individually
            const guideDivs = document.querySelectorAll('.guide-grid > div');
            guideDivs.forEach(div => {
                if (!div.classList.contains('reveal-on-scroll')) {
                    div.classList.add('reveal-on-scroll');
                    observer.observe(div);
                }
            });
            
            // Navbar background change on scroll (motion effect)
            const nav = document.querySelector('.nav-wrap');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) {
                    nav.classList.add('shadow-2xl');
                    nav.style.backdropFilter = 'blur(16px)';
                    nav.style.backgroundColor = 'rgba(6, 78, 59, 0.94)';
                } else {
                    nav.style.backgroundColor = 'rgba(22, 101, 52, 0.92)';
                    nav.style.backdropFilter = 'blur(12px)';
                }
            });
            
            // Additional hover micro-interactions: add ripple effect on buttons (optional)
            const btns = document.querySelectorAll('.btn-primary, .btn-secondary');
            btns.forEach(btn => {
                btn.addEventListener('mouseenter', (e) => {
                    btn.style.transition = 'all 0.2s cubic-bezier(0.2, 0.9, 0.4, 1.2)';
                });
            });
            
            // Smooth page entrance - body fade-in
            document.body.style.animation = 'fadeUp 0.5s ease-out';
            document.body.style.opacity = '0';
            document.body.style.animationFillMode = 'forwards';
            
            // Hero card & today's focus list item animation
            const heroListItems = document.querySelectorAll('.hero-card ul li');
            heroListItems.forEach((item, idx) => {
                item.style.opacity = '0';
                item.style.transform = 'translateX(-12px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.4s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(0)';
                }, 300 + (idx * 100));
            });
            
            // Features grid children staggered entrance (already covered but extra polish)
            if (featureCards.length) {
                featureCards.forEach((card, idx) => {
                    card.style.opacity = '0';
                    card.style.animation = `scaleGlow 0.5s ease-out ${idx * 0.08}s forwards`;
                });
            }
            
            // guide-section title entrance
            const guideTitle = document.querySelector('.guide-section h2');
            if(guideTitle) {
                guideTitle.style.opacity = '0';
                guideTitle.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    guideTitle.style.transition = 'all 0.6s ease';
                    guideTitle.style.opacity = '1';
                    guideTitle.style.transform = 'translateY(0)';
                }, 200);
            }
            
            // Add floating cursor effect for brand leaf
            const brandIcon = document.querySelector('.brand span:first-child');
            if(brandIcon) {
                setInterval(() => {
                    brandIcon.style.transform = 'rotate(0deg)';
                    setTimeout(() => {
                        if(Math.random() > 0.7) brandIcon.style.transform = 'rotate(8deg) scale(1.1)';
                        else brandIcon.style.transform = 'rotate(-4deg)';
                        setTimeout(() => {
                            brandIcon.style.transform = 'rotate(0deg) scale(1)';
                        }, 200);
                    }, 50);
                }, 3000);
            }
        })();
    </script>
</body>
</html>