@extends('dashboard.layout')

@section('title', 'Government Schemes — CropGuidance')

@section('content')
<div class="schemes-page">

    {{-- Page Header --}}
    <header class="schemes-header">
        <div>
            <h1 class="schemes-header__title">Government Schemes</h1>
            <p class="schemes-header__sub">Financial support, subsidies & grants for Indian farmers</p>
        </div>
    </header>

    {{-- Hero Carousel --}}
    <div class="carousel-wrap">
        <div class="carousel-container">
            @foreach($carouselSlides as $slide)
            <div class="carousel-slide">
                <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}">
                <div class="carousel-overlay"></div>
                <div class="carousel-content">
                    <h2>{{ $slide['title'] }}</h2>
                    <p>{{ $slide['subtitle'] }}</p>
                    <div class="carousel-row">
                        <button class="carousel-cta">Apply Now</button>
                        <div class="carousel-stat">
                            <span class="carousel-stat__val">{{ $slide['stats'] }}</span>
                            <span class="carousel-stat__label">Farmers Covered</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <button class="carousel-prev">‹</button>
        <button class="carousel-next">›</button>
        <div class="carousel-dots">
            @foreach($carouselSlides as $i => $slide)
            <button class="carousel-dot {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}"></button>
            @endforeach
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="scheme-stats">
        @foreach($analyticsCards as $card)
        <div class="scheme-stat-card">
            <div class="scheme-stat-card__left">
                <p class="scheme-stat-card__label">{{ $card['label'] }}</p>
                <h3 class="scheme-stat-card__value">{{ $card['value'] }}</h3>
                <p class="scheme-stat-card__sub">{{ $card['subtext'] }}</p>
            </div>
            <span class="scheme-stat-card__icon">{{ $card['icon'] }}</span>
        </div>
        @endforeach
    </div>

    {{-- Available Schemes (2 columns) --}}
    <h2 class="section-title">Available Schemes</h2>
    <div class="scheme-cards-grid">
        @foreach($schemes as $scheme)
        <div class="scheme-card">
            <div class="scheme-card__img">
               <img src="{{ $scheme['image'] }}" alt="{{ $scheme['title'] }}">
                <div class="scheme-card__img-overlay"></div>
            </div>
            <div class="scheme-card__body">
                <h3 class="scheme-card__title">{{ $scheme['title'] }}</h3>
                <p class="scheme-card__desc">{{ $scheme['description'] }}</p>
                <div class="scheme-card__meta">
                    <span><strong>Eligibility:</strong> {{ $scheme['eligibility'] }}</span>
                </div>
                <div class="scheme-card__deadline">
                    <span class="deadline-dot"></span>
                    Deadline: {{ $scheme['deadline'] }}
                </div>
                <a href="#" class="scheme-card__btn">Apply Now →</a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Documents Required --}}
    <div class="docs-section">
        <h2 class="section-title">Documents Required</h2>
        <div class="docs-chips">
            @foreach($requiredDocuments as $doc)
            <span class="doc-chip">{{ $doc }}</span>
            @endforeach
        </div>
    </div>

    {{-- Notices Ticker --}}
    <div class="notices-panel">
        <h2 class="section-title">Latest Notices & Updates</h2>
        <div class="notices-list">
            @foreach($notices as $notice)
            <div class="notice-item">
                <span class="notice-icon">📢</span>
                <div>
                    <p class="notice-item__title">{{ $notice['title'] }}</p>
                    <p class="notice-item__date">{{ $notice['date'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.schemes-page { padding:24px 28px; font-family:'Outfit','DM Sans',sans-serif; color:#2E2A25; }

/* Header */
.schemes-header { margin-bottom:24px; }
.schemes-header__title { font-size:1.5rem; font-weight:800; margin:0; }
.schemes-header__sub { font-size:0.8rem; color:#94918B; margin:4px 0 0; }

/* Carousel */
.carousel-wrap { position:relative; height:280px; border-radius:20px; overflow:hidden; margin-bottom:24px; }
.carousel-container { position:relative; width:100%; height:100%; }
.carousel-slide { position:absolute; inset:0; opacity:0; transition:opacity 0.8s ease; }
.carousel-slide:first-child { opacity:1; }
.carousel-slide img { width:100%; height:100%; object-fit:cover; }
.carousel-overlay { position:absolute; inset:0; background:linear-gradient(90deg, rgba(0,0,0,0.7), rgba(0,0,0,0.15)); }
.carousel-content { position:absolute; inset:0; display:flex; flex-direction:column; justify-content:center; padding:0 48px; color:white; z-index:2; }
.carousel-content h2 { font-size:2rem; font-weight:800; margin:0 0 6px; }
.carousel-content p { font-size:1rem; opacity:0.9; margin:0 0 20px; }
.carousel-row { display:flex; align-items:center; gap:24px; }
.carousel-cta { padding:12px 28px; background:#5D6E3F; color:white; font-weight:700; border:none; border-radius:14px; font-size:0.85rem; cursor:pointer; transition:all 0.2s; box-shadow:0 4px 12px rgba(93,110,63,0.3); }
.carousel-cta:hover { background:#4d5b34; transform:translateY(-2px); }
.carousel-stat__val { font-weight:800; font-size:1rem; display:block; }
.carousel-stat__label { font-size:0.7rem; opacity:0.7; }
.carousel-prev, .carousel-next { position:absolute; top:50%; transform:translateY(-50%); z-index:5; background:rgba(255,255,255,0.2); backdrop-filter:blur(8px); border:none; color:white; font-size:1.6rem; width:40px; height:40px; border-radius:50%; cursor:pointer; transition:background 0.2s; }
.carousel-prev:hover, .carousel-next:hover { background:rgba(255,255,255,0.4); }
.carousel-prev { left:16px; }
.carousel-next { right:16px; }
.carousel-dots { position:absolute; bottom:16px; left:50%; transform:translateX(-50%); z-index:5; display:flex; gap:8px; }
.carousel-dot { width:10px; height:10px; border-radius:50%; background:rgba(255,255,255,0.4); border:none; cursor:pointer; transition:background 0.2s; }
.carousel-dot.active { background:white; }

/* Stats */
.scheme-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px; }
.scheme-stat-card { display:flex; justify-content:space-between; align-items:flex-start; background:white; border-radius:20px; padding:20px; border:1px solid rgba(0,0,0,0.04); box-shadow:0 2px 12px rgba(0,0,0,0.04); transition:transform 0.25s; }
.scheme-stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,0.08); }
.scheme-stat-card__label { font-size:0.7rem; font-weight:600; color:#94918B; margin:0 0 4px; }
.scheme-stat-card__value { font-size:1.6rem; font-weight:800; margin:0; }
.scheme-stat-card__sub { font-size:0.6rem; color:#94918B; margin:4px 0 0; }
.scheme-stat-card__icon { font-size:1.8rem; opacity:0.7; }

/* Section Title */
.section-title { font-size:1.1rem; font-weight:800; margin:0 0 16px; }

/* Scheme Cards — 2 Columns */
.scheme-cards-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:32px; }
.scheme-card { background:white; border-radius:20px; overflow:hidden; border:1px solid rgba(0,0,0,0.04); box-shadow:0 2px 12px rgba(0,0,0,0.04); transition:transform 0.25s, box-shadow 0.25s; display:flex; flex-direction:column; }
.scheme-card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,0.08); }
.scheme-card__img { position:relative; height:160px; overflow:hidden; }
.scheme-card__img img { width:100%; height:100%; object-fit:cover; transition:transform 0.4s; }
.scheme-card:hover .scheme-card__img img { transform:scale(1.05); }
.scheme-card__img-overlay { position:absolute; inset:0; background:linear-gradient(to top, rgba(0,0,0,0.3), transparent); }
.scheme-card__body { padding:20px; flex:1; display:flex; flex-direction:column; }
.scheme-card__title { font-size:1rem; font-weight:800; margin:0 0 4px; }
.scheme-card__desc { font-size:0.75rem; color:#6B7280; margin:0 0 12px; }
.scheme-card__meta { background:#fafaf7; border-radius:10px; padding:10px 12px; font-size:0.7rem; color:#6B7280; margin-bottom:10px; }
.scheme-card__meta strong { color:#2E2A25; }
.scheme-card__deadline { font-size:0.7rem; color:#dc2626; font-weight:600; margin-bottom:14px; display:flex; align-items:center; gap:6px; }
.deadline-dot { width:6px; height:6px; background:#dc2626; border-radius:50%; }
.scheme-card__btn { display:block; width:100%; text-align:center; padding:12px; background:#5D6E3F; color:white; font-weight:700; font-size:0.8rem; border-radius:14px; text-decoration:none; transition:all 0.2s; box-shadow:0 4px 12px rgba(93,110,63,0.2); margin-top:auto; }
.scheme-card__btn:hover { background:#4d5b34; transform:translateY(-1px); }

/* Documents */
.docs-section { margin-bottom:28px; }
.docs-chips { display:flex; flex-wrap:wrap; gap:10px; }
.doc-chip { padding:10px 20px; background:white; border:1px solid rgba(93,110,63,0.15); border-radius:99px; font-size:0.8rem; font-weight:600; color:#5D6E3F; transition:all 0.2s; cursor:pointer; }
.doc-chip:hover { background:rgba(93,110,63,0.06); transform:translateY(-2px); }

/* Notices */
.notices-panel { background:white; border-radius:20px; padding:24px; border:1px solid rgba(0,0,0,0.04); box-shadow:0 2px 12px rgba(0,0,0,0.04); }
.notices-list { display:flex; flex-direction:column; gap:2px; }
.notice-item { display:flex; align-items:flex-start; gap:12px; padding:12px; border-radius:12px; transition:background 0.2s; }
.notice-item:hover { background:#fafaf7; }
.notice-icon { font-size:1.2rem; }
.notice-item__title { font-size:0.8rem; font-weight:700; margin:0 0 2px; }
.notice-item__date { font-size:0.65rem; color:#B0ADA7; margin:0; }

/* Responsive */
@media(max-width:1024px) { .scheme-stats{grid-template-columns:repeat(2,1fr)} }
@media(max-width:768px) { .schemes-page{padding:16px} .scheme-stats{grid-template-columns:1fr} .scheme-cards-grid{grid-template-columns:1fr} }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    let current = 0;
    let timer;

    function show(n) {
        slides.forEach(s => s.style.opacity = '0');
        dots.forEach(d => d.classList.remove('active'));
        slides[n].style.opacity = '1';
        dots[n].classList.add('active');
        current = n;
    }

    function next() { show((current + 1) % slides.length); }
    function prev() { show((current - 1 + slides.length) % slides.length); }
    function start() { timer = setInterval(next, 5000); }
    function reset() { clearInterval(timer); start(); }

    prevBtn.addEventListener('click', () => { prev(); reset(); });
    nextBtn.addEventListener('click', () => { next(); reset(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); reset(); }));

    show(0);
    start();
});
</script>
@endsection