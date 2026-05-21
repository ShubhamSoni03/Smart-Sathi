@extends('dashboard.layout')

@section('title', 'Dashboard — CropGuidance')

@section('content')
<div class="dash">

    {{-- ═══════════════════════════════════════════ --}}
    {{-- QUICK STATS ROW --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="dash-stats">
        <div class="qstat">
            <div class="qstat__icon qstat__icon--green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div>
                <p class="qstat__label">Expected Profit</p>
                <h3 class="qstat__value">₹1,24,000</h3>
                <span class="qstat__delta qstat__delta--up">↑ 18% vs last season</span>
            </div>
        </div>

        <div class="qstat">
            <div class="qstat__icon qstat__icon--red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div>
                <p class="qstat__label">Total Cost</p>
                <h3 class="qstat__value">₹48,500</h3>
                <span class="qstat__delta">Seeds + Fertilizer + Labor</span>
            </div>
        </div>

        <div class="qstat">
            <div class="qstat__icon qstat__icon--blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <div>
                <p class="qstat__label">Yield Estimate</p>
                <h3 class="qstat__value">18.4 <small>Tons</small></h3>
                <span class="qstat__delta qstat__delta--up">↑ 8% above average</span>
            </div>
        </div>

        <div class="qstat">
            <div class="qstat__icon qstat__icon--amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div>
                <p class="qstat__label">Weather Risk</p>
                <h3 class="qstat__value">Medium</h3>
                <span class="qstat__delta">Heatwave advisory active</span>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════ --}}
    {{-- MAIN GRID (2 columns) --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="dash-grid">

        {{-- LEFT COLUMN (wide) --}}
        <div class="dash-left">

            {{-- PROFIT OVERVIEW --}}
            <div class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">📊 Profit Overview</h2>
                    <span class="panel__badge panel__badge--green">This Season</span>
                </div>
                <div class="profit-bars">
                    <div class="profit-row">
                        <span class="profit-row__label">Revenue</span>
                        <div class="profit-row__bar"><div class="profit-row__fill profit-row__fill--green" style="width:85%"></div></div>
                        <span class="profit-row__val">₹1,72,500</span>
                    </div>
                    <div class="profit-row">
                        <span class="profit-row__label">Seeds</span>
                        <div class="profit-row__bar"><div class="profit-row__fill profit-row__fill--red" style="width:18%"></div></div>
                        <span class="profit-row__val">₹12,000</span>
                    </div>
                    <div class="profit-row">
                        <span class="profit-row__label">Fertilizer</span>
                        <div class="profit-row__bar"><div class="profit-row__fill profit-row__fill--red" style="width:22%"></div></div>
                        <span class="profit-row__val">₹18,500</span>
                    </div>
                    <div class="profit-row">
                        <span class="profit-row__label">Labor</span>
                        <div class="profit-row__bar"><div class="profit-row__fill profit-row__fill--red" style="width:15%"></div></div>
                        <span class="profit-row__val">₹12,000</span>
                    </div>
                    <div class="profit-row">
                        <span class="profit-row__label">Other</span>
                        <div class="profit-row__bar"><div class="profit-row__fill profit-row__fill--red" style="width:8%"></div></div>
                        <span class="profit-row__val">₹6,000</span>
                    </div>
                </div>
                <div class="profit-net">
                    <span>Net Profit</span>
                    <span class="profit-net__amount">₹1,24,000</span>
                </div>
            </div>

            {{-- CROP INTELLIGENCE --}}
            <div class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">🌾 Crop Intelligence</h2>
                    <span class="panel__subtitle">Best crops for your region this season</span>
                </div>
                <div class="crop-intel-table">
                    <div class="ci-header">
                        <span>Crop</span>
                        <span>Yield/Acre</span>
                        <span>Price</span>
                        <span>Risk</span>
                        <span>Score</span>
                    </div>
                    @foreach($cropIntel as $crop)
                    <div class="ci-row">
                        <span class="ci-row__name">
                            <span class="ci-trend ci-trend--{{ $crop['trend'] }}">
                                @if($crop['trend'] === 'up') ↑ @elseif($crop['trend'] === 'down') ↓ @else → @endif
                            </span>
                            {{ $crop['name'] }}
                        </span>
                        <span>{{ $crop['yield'] }}</span>
                        <span>{{ $crop['price'] }}</span>
                        <span class="ci-risk ci-risk--{{ strtolower($crop['risk']) }}">{{ $crop['risk'] }}</span>
                        <span>
                            <div class="ci-score-bar"><div class="ci-score-fill" style="width:{{ $crop['suitability'] }}%"></div></div>
                            <small>{{ $crop['suitability'] }}%</small>
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- AI RECOMMENDATIONS --}}
            <div class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">💡 AI Recommendations</h2>
                    <span class="panel__subtitle">What you should do next</span>
                </div>
                <div class="recs-grid">
                    @foreach($recommendations as $rec)
                    <div class="rec-card">
                        <div class="rec-card__icon">{{ $rec['icon'] }}</div>
                        <div>
                            <h4 class="rec-card__title">{{ $rec['title'] }}</h4>
                            <p class="rec-card__text">{{ $rec['text'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN (sidebar) --}}
        <div class="dash-right">

            {{-- WEATHER IMPACT --}}
            <div class="panel panel--compact">
                <h2 class="panel__title">🌤️ Weather Impact</h2>
                <div class="wx-current" id="wx-current">
                    <div class="wx-temp" id="wx-temp">--°</div>
                    <div class="wx-meta">
                        <div class="wx-meta-row"><span>Humidity</span><span id="wx-humidity">--%</span></div>
                        <div class="wx-meta-row"><span>Rain</span><span id="wx-rain">--%</span></div>
                        <div class="wx-meta-row"><span>Wind</span><span id="wx-wind">-- km/h</span></div>
                    </div>
                </div>
                <div class="wx-forecast" id="wx-forecast">
                    <p class="wx-forecast__loading">Loading forecast...</p>
                </div>
            </div>

            {{-- MANDI PRICE TRACKER --}}
            <div class="panel panel--compact">
                <div class="panel__head">
                    <h2 class="panel__title">📈 Mandi Prices</h2>
                    <a href="{{ route('mandi.index') }}" class="panel__link">View All →</a>
                </div>
                @if($topCrops->isNotEmpty())
                <div class="mandi-mini">
                    @foreach($topCrops as $crop)
                    <div class="mandi-mini__row">
                        <span class="mandi-mini__name">{{ $crop['commodity'] }}</span>
                        <span class="mandi-mini__market">{{ $crop['market'] }}</span>
                        <span class="mandi-mini__price">₹{{ number_format($crop['modal_price']) }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="panel__empty">No mandi data available</p>
                @endif
            </div>

            {{-- FARM ALERTS --}}
            <div class="panel panel--compact">
                <h2 class="panel__title">⚠️ Farm Alerts</h2>
                <div class="alerts-list">
                    @foreach($alerts as $alert)
                    <div class="alert-item alert-item--{{ $alert['type'] }}">
                        <div class="alert-item__dot"></div>
                        <p>{{ $alert['text'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- FARM INPUT SUMMARY --}}
            <div class="fi">
    <span class="fi__label">Land Size</span>

    <span class="fi__value">
        {{ auth()->user()->land_size ?? 'N/A' }}
    </span>
</div>

<div class="fi">
    <span class="fi__label">Crop</span>

    <span class="fi__value">
        {{ auth()->user()->preferred_crop ?? 'N/A' }}
    </span>
</div>

<div class="fi">
    <span class="fi__label">Budget</span>

    <span class="fi__value">
        {{ auth()->user()->budget ?? 'N/A' }}
    </span>
</div>

<div class="fi">
    <span class="fi__label">Location</span>

    <span class="fi__value">
        {{ auth()->user()->location ?? 'N/A' }}
    </span>
</div>
{{-- Weather JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    navigator.geolocation.getCurrentPosition(async (pos) => {
        try {
            const res = await fetch('/get-weather', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ lat: pos.coords.latitude, lon: pos.coords.longitude })
            });
            const data = await res.json();
            if (data.weather?.current) {
                const c = data.weather.current;
                document.getElementById('wx-temp').textContent = Math.round(c.temperature_2m) + '°';
                document.getElementById('wx-humidity').textContent = (c.relative_humidity_2m ?? '--') + '%';
                document.getElementById('wx-rain').textContent = (c.rain ?? 0) + ' mm';
                document.getElementById('wx-wind').textContent = Math.round(c.wind_speed_10m ?? 0) + ' km/h';
            }
            if (data.weather?.daily) {
                const d = data.weather.daily;
                const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
                let html = '';
                for (let i = 0; i < Math.min(4, d.temperature_2m_max.length); i++) {
                    const date = new Date(d.time[i]);
                    const dayName = i === 0 ? 'Today' : days[date.getDay()];
                    html += `<div class="wx-day"><span class="wx-day__name">${dayName}</span><span class="wx-day__hi">${Math.round(d.temperature_2m_max[i])}°</span><span class="wx-day__lo">${Math.round(d.temperature_2m_min[i])}°</span></div>`;
                }
                document.getElementById('wx-forecast').innerHTML = html;
            }
        } catch(e) { console.error('Weather fetch failed', e); }
    }, () => {
        document.getElementById('wx-temp').textContent = '31°';
        document.getElementById('wx-humidity').textContent = '42%';
    });
});
</script>

<style>
.dash { padding:24px 28px; font-family:'Outfit','DM Sans',sans-serif; color:#2E2A25; }

/* ── Quick Stats ── */
.dash-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px; }
.qstat { display:flex; align-items:flex-start; gap:14px; background:white; border-radius:20px; padding:20px; border:1px solid rgba(0,0,0,0.04); box-shadow:0 2px 12px rgba(0,0,0,0.04); transition:transform 0.25s, box-shadow 0.25s; }
.qstat:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,0.08); }
.qstat__icon { width:44px; height:44px; border-radius:14px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.qstat__icon svg { width:20px; height:20px; }
.qstat__icon--green { background:rgba(93,110,63,0.1); color:#5D6E3F; }
.qstat__icon--red { background:rgba(220,38,38,0.08); color:#dc2626; }
.qstat__icon--blue { background:rgba(59,130,246,0.08); color:#3b82f6; }
.qstat__icon--amber { background:rgba(245,158,11,0.08); color:#d97706; }
.qstat__label { font-size:0.7rem; font-weight:600; color:#94918B; margin:0 0 4px; }
.qstat__value { font-size:1.5rem; font-weight:800; margin:0; line-height:1.1; }
.qstat__value small { font-size:0.85rem; font-weight:500; color:#94918B; }
.qstat__delta { font-size:0.6rem; color:#94918B; }
.qstat__delta--up { color:#5D6E3F; font-weight:700; }

/* ── Main Grid ── */
.dash-grid { display:grid; grid-template-columns:1.6fr 1fr; gap:20px; }
.dash-left { display:flex; flex-direction:column; gap:20px; }
.dash-right { display:flex; flex-direction:column; gap:16px; }

/* ── Panels ── */
.panel { background:white; border-radius:20px; padding:24px; border:1px solid rgba(0,0,0,0.04); box-shadow:0 2px 12px rgba(0,0,0,0.04); }
.panel--compact { padding:20px; }
.panel__head { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px; }
.panel__title { font-size:0.95rem; font-weight:700; margin:0; }
.panel__subtitle { font-size:0.65rem; color:#94918B; }
.panel__badge { font-size:0.6rem; font-weight:700; padding:4px 12px; border-radius:99px; }
.panel__badge--green { background:rgba(93,110,63,0.08); color:#5D6E3F; }
.panel__link { font-size:0.7rem; font-weight:700; color:#5D6E3F; text-decoration:none; }
.panel__link:hover { text-decoration:underline; }
.panel__empty { font-size:0.8rem; color:#B0ADA7; text-align:center; padding:20px 0; }

/* ── Profit Bars ── */
.profit-bars { display:flex; flex-direction:column; gap:10px; }
.profit-row { display:grid; grid-template-columns:80px 1fr 80px; align-items:center; gap:12px; }
.profit-row__label { font-size:0.7rem; font-weight:600; color:#94918B; }
.profit-row__bar { height:8px; background:#f0ede7; border-radius:4px; overflow:hidden; }
.profit-row__fill { height:100%; border-radius:4px; transition:width 0.6s ease; }
.profit-row__fill--green { background:linear-gradient(90deg,#7A9B57,#556B2F); }
.profit-row__fill--red { background:#e8c4a0; }
.profit-row__val { font-size:0.75rem; font-weight:700; text-align:right; }
.profit-net { display:flex; justify-content:space-between; align-items:center; margin-top:16px; padding-top:14px; border-top:2px solid #f0ede7; }
.profit-net span:first-child { font-size:0.8rem; font-weight:700; color:#94918B; }
.profit-net__amount { font-size:1.4rem; font-weight:800; color:#5D6E3F; }

/* ── Crop Intelligence ── */
.crop-intel-table { overflow-x:auto; }
.ci-header, .ci-row { display:grid; grid-template-columns:1.4fr 1fr 1fr 0.7fr 1fr; gap:8px; padding:10px 0; align-items:center; }
.ci-header { font-size:0.6rem; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:#B0ADA7; border-bottom:1px solid #f0ede7; }
.ci-row { font-size:0.75rem; border-bottom:1px solid #faf8f5; }
.ci-row:last-child { border-bottom:none; }
.ci-row__name { font-weight:700; display:flex; align-items:center; gap:6px; }
.ci-trend { font-size:0.65rem; font-weight:800; }
.ci-trend--up { color:#5D6E3F; }
.ci-trend--down { color:#dc2626; }
.ci-trend--stable { color:#94918B; }
.ci-risk { font-size:0.6rem; font-weight:700; padding:2px 8px; border-radius:99px; display:inline-block; }
.ci-risk--low { background:rgba(93,110,63,0.08); color:#5D6E3F; }
.ci-risk--medium { background:rgba(245,158,11,0.08); color:#d97706; }
.ci-risk--high { background:rgba(220,38,38,0.08); color:#dc2626; }
.ci-score-bar { width:60px; height:4px; background:#f0ede7; border-radius:4px; overflow:hidden; display:inline-block; vertical-align:middle; margin-right:4px; }
.ci-score-fill { height:100%; background:#5D6E3F; border-radius:4px; }

/* ── AI Recommendations ── */
.recs-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.rec-card { display:flex; align-items:flex-start; gap:12px; padding:16px; background:#fafaf7; border-radius:16px; border:1px solid rgba(0,0,0,0.03); transition:transform 0.2s; }
.rec-card:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,0.05); }
.rec-card__icon { font-size:1.3rem; width:42px; height:42px; display:flex; align-items:center; justify-content:center; background:white; border-radius:12px; flex-shrink:0; box-shadow:0 1px 4px rgba(0,0,0,0.04); }
.rec-card__title { font-size:0.8rem; font-weight:700; margin:0 0 4px; }
.rec-card__text { font-size:0.68rem; color:#6B7280; margin:0; line-height:1.5; }

/* ── Weather Widget ── */
.wx-current { display:flex; align-items:center; gap:20px; margin-bottom:16px; }
.wx-temp { font-size:2.8rem; font-weight:800; color:#1a1a1a; line-height:1; }
.wx-meta { flex:1; }
.wx-meta-row { display:flex; justify-content:space-between; font-size:0.7rem; padding:3px 0; border-bottom:1px solid #f5f3ef; }
.wx-meta-row span:first-child { color:#94918B; }
.wx-meta-row span:last-child { font-weight:700; }
.wx-forecast { display:flex; gap:8px; }
.wx-forecast__loading { font-size:0.7rem; color:#B0ADA7; }
.wx-day { flex:1; text-align:center; background:#fafaf7; border-radius:12px; padding:10px 6px; }
.wx-day__name { display:block; font-size:0.55rem; font-weight:700; color:#94918B; text-transform:uppercase; margin-bottom:4px; }
.wx-day__hi { display:block; font-size:0.85rem; font-weight:800; }
.wx-day__lo { display:block; font-size:0.65rem; color:#B0ADA7; }

/* ── Mandi Mini ── */
.mandi-mini { display:flex; flex-direction:column; }
.mandi-mini__row { display:flex; align-items:center; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f5f3ef; gap:8px; }
.mandi-mini__row:last-child { border-bottom:none; }
.mandi-mini__name { font-size:0.75rem; font-weight:700; flex:1; }
.mandi-mini__market { font-size:0.6rem; color:#B0ADA7; flex:1; text-align:center; }
.mandi-mini__price { font-size:0.8rem; font-weight:800; color:#5D6E3F; }

/* ── Alerts ── */
.alerts-list { display:flex; flex-direction:column; gap:10px; }
.alert-item { display:flex; align-items:flex-start; gap:10px; padding:12px; border-radius:14px; font-size:0.7rem; line-height:1.5; }
.alert-item p { margin:0; }
.alert-item__dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; margin-top:4px; }
.alert-item--warning { background:rgba(245,158,11,0.06); }
.alert-item--warning .alert-item__dot { background:#d97706; }
.alert-item--info { background:rgba(59,130,246,0.06); }
.alert-item--info .alert-item__dot { background:#3b82f6; }
.alert-item--success { background:rgba(93,110,63,0.06); }
.alert-item--success .alert-item__dot { background:#5D6E3F; }

/* ── Farm Input ── */
.panel--input { background:linear-gradient(135deg, rgba(93,110,63,0.04), rgba(93,110,63,0.01)); }
.farm-input-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
.fi { background:white; border-radius:12px; padding:12px; border:1px solid rgba(0,0,0,0.04); }
.fi__label { display:block; font-size:0.55rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#B0ADA7; margin-bottom:4px; }
.fi__value { font-size:0.85rem; font-weight:700; }

/* ── Responsive ── */
@media(max-width:1024px) {
    .dash-stats { grid-template-columns:repeat(2,1fr); }
    .dash-grid { grid-template-columns:1fr; }
    .recs-grid { grid-template-columns:1fr; }
}
@media(max-width:768px) {
    .dash { padding:16px; }
    .dash-stats { grid-template-columns:1fr; }
    .ci-header, .ci-row { grid-template-columns:1.2fr 0.8fr 0.8fr 0.6fr 0.8fr; font-size:0.65rem; }
}
</style>
@endsection