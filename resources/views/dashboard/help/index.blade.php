@extends('dashboard.layout')

@section('title', 'Help & Support — Crop Guidance')

@section('content')
<div class="help-page">

    {{-- Hero Search Section --}}
    <div class="help-hero">
        <div class="help-hero__content">
            <h1 class="help-hero__title">How can we help you?</h1>
            <p class="help-hero__subtitle">Browse FAQs, guides, and get support for your farming dashboard.</p>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="help-links-grid">
        <div class="help-link-card">
            <div class="help-link-card__icon">🌾</div>
            <h3 class="help-link-card__title">Getting Started</h3>
            <p class="help-link-card__text">Learn how to set up your farm profile and start tracking crops.</p>
        </div>
        <div class="help-link-card">
            <div class="help-link-card__icon">📊</div>
            <h3 class="help-link-card__title">Mandi Prices</h3>
            <p class="help-link-card__text">Understand real-time market data and how to use filters.</p>
        </div>
        <div class="help-link-card">
            <div class="help-link-card__icon">🌤️</div>
            <h3 class="help-link-card__title">Weather Dashboard</h3>
            <p class="help-link-card__text">How to read weather cards, AQI, and rainfall predictions.</p>
        </div>
        <div class="help-link-card">
            <div class="help-link-card__icon">📋</div>
            <h3 class="help-link-card__title">Gov. Schemes</h3>
            <p class="help-link-card__text">Find and apply for government subsidies and grants.</p>
        </div>
    </div>

    {{-- FAQ Accordion --}}
    <div class="faq-section">
        <h2 class="faq-section__title">Frequently Asked Questions</h2>

        @php
        $faqs = [
            ['How do I add a new crop field?', 'Go to "My Crops" from the sidebar and click the "Add Field" button. Fill in the crop type, area, and soil details to start tracking.'],
            ['Where does the Mandi price data come from?', 'We fetch live data from the Government of India\'s Open Data API (api.data.gov.in). Prices are updated in real-time from mandis across the country.'],
            ['Can I filter market data by state?', 'Yes! On the Mandi page, use the filter panel on the left to select your target state and commodity type, then click "Update Control Board."'],
            ['How accurate is the weather forecast?', 'Weather data is sourced from the Open-Meteo API with hourly resolution. Forecasts are generally accurate within ±2°C for temperature and ±10% for precipitation.'],
            ['How do I apply for government schemes?', 'Navigate to "Gov. Schemes" from the sidebar. Browse available schemes, check eligibility criteria, and click "Apply Now" to be redirected to the official application portal.'],
            ['Is my farm data private?', 'Yes, all your farm data is stored securely and is only accessible to your account. We do not share any personal or farm data with third parties.'],
        ];
        @endphp

        @foreach($faqs as $index => $faq)
        <details class="faq-item" {{ $index === 0 ? 'open' : '' }}>
            <summary class="faq-item__question">
                <span>{{ $faq[0] }}</span>
                <svg class="faq-item__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </summary>
            <div class="faq-item__answer">
                <p>{{ $faq[1] }}</p>
            </div>
        </details>
        @endforeach
    </div>

    {{-- Contact Card --}}
    <div class="help-contact">
        <div class="help-contact__icon">💬</div>
        <div>
            <h3 class="help-contact__title">Still need help?</h3>
            <p class="help-contact__text">Reach out to our support team at <strong>support@cropguide.in</strong> or call <strong>1800-XXX-XXXX</strong> (toll-free).</p>
        </div>
    </div>
</div>

<style>
    .help-page {
        padding: 24px 28px;
        font-family: 'Outfit', 'DM Sans', sans-serif;
        color: #2E2A25;
        max-width: 900px;
    }

    /* Hero */
    .help-hero {
        background: linear-gradient(135deg, #5D6E3F 0%, #7A9B57 100%);
        border-radius: 24px;
        padding: 48px 36px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }

    .help-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }

    .help-hero__title {
        font-size: 2rem;
        font-weight: 800;
        color: white;
        margin: 0 0 8px;
        letter-spacing: -0.02em;
    }

    .help-hero__subtitle {
        font-size: 0.9rem;
        color: rgba(255,255,255,0.75);
        margin: 0;
        font-weight: 500;
    }

    /* Quick Links Grid */
    .help-links-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 36px;
    }

    .help-link-card {
        background: white;
        border-radius: 18px;
        padding: 24px 20px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        cursor: pointer;
    }

    .help-link-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }

    .help-link-card__icon {
        font-size: 1.5rem;
        margin-bottom: 12px;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #FAFAF7;
        border-radius: 12px;
    }

    .help-link-card__title {
        font-size: 0.85rem;
        font-weight: 700;
        margin: 0 0 6px;
        color: #1a1a1a;
    }

    .help-link-card__text {
        font-size: 0.7rem;
        color: #94918B;
        margin: 0;
        line-height: 1.5;
    }

    /* FAQ Section */
    .faq-section {
        margin-bottom: 32px;
    }

    .faq-section__title {
        font-size: 1.25rem;
        font-weight: 800;
        margin: 0 0 20px;
        color: #1a1a1a;
    }

    .faq-item {
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 1px 6px rgba(0,0,0,0.03);
        margin-bottom: 10px;
        overflow: hidden;
        transition: box-shadow 0.2s ease;
    }

    .faq-item[open] {
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    .faq-item__question {
        padding: 18px 24px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #2E2A25;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        list-style: none;
        user-select: none;
        transition: color 0.2s;
    }

    .faq-item__question::-webkit-details-marker { display: none; }

    .faq-item__question:hover { color: #5D6E3F; }

    .faq-item__chevron {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        color: #B0ADA7;
        transition: transform 0.25s ease;
    }

    .faq-item[open] .faq-item__chevron {
        transform: rotate(180deg);
        color: #5D6E3F;
    }

    .faq-item__answer {
        padding: 0 24px 18px;
    }

    .faq-item__answer p {
        font-size: 0.8rem;
        color: #6B7280;
        line-height: 1.7;
        margin: 0;
    }

    /* Contact Card */
    .help-contact {
        background: white;
        border-radius: 20px;
        padding: 24px 28px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .help-contact__icon {
        font-size: 1.5rem;
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(93,110,63,0.08);
        border-radius: 14px;
        flex-shrink: 0;
    }

    .help-contact__title {
        font-size: 0.95rem;
        font-weight: 700;
        margin: 0 0 4px;
        color: #1a1a1a;
    }

    .help-contact__text {
        font-size: 0.8rem;
        color: #6B7280;
        margin: 0;
        line-height: 1.6;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .help-page { padding: 16px; }
        .help-links-grid { grid-template-columns: repeat(2, 1fr); }
        .help-hero { padding: 32px 24px; }
        .help-hero__title { font-size: 1.5rem; }
    }
</style>
@endsection
