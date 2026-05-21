@extends('dashboard.layout')

@section('content')
<div class="mandi-page">

    {{-- PAGE HEADER --}}
    <div class="mandi-header">
        <div style="display:flex; align-items:center; gap:12px;">
            <span class="mandi-header__icon">🌾</span>
            <div>
                <h1 class="mandi-header__title">Live Mandi Intelligence</h1>
                <p class="mandi-header__subtitle">Real-time agricultural price tracking and predictive analytics</p>
            </div>
        </div>

        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
            @if(request('state'))
                <span class="filter-badge filter-badge--state">State: {{ request('state') }}</span>
            @endif
            @if(request('commodity'))
                <span class="filter-badge filter-badge--commodity">Crop: {{ request('commodity') }}</span>
            @endif
            @if(request('state') || request('commodity'))
                <a href="{{ route('mandi.index') }}" class="filter-clear">Clear All</a>
            @endif
        </div>
    </div>

    {{-- METRIC CARDS --}}
    <div class="metric-grid">
        <div class="metric-card">
            <div class="metric-card__accent metric-card__accent--green"></div>
            <div class="metric-card__header">
                <p class="metric-card__label">Highest Selling Crop</p>
                <span class="metric-card__icon metric-card__icon--green">📈</span>
            </div>
            <h3 class="metric-card__value">{{ $bestCrop['commodity'] ?? 'N/A' }}</h3>
            <p class="metric-card__price metric-card__price--green">
                ₹{{ number_format($bestCrop['modal_price'] ?? 0) }}
                <span style="color:#B0ADA7; font-size:0.7rem; font-weight:500;">/ Quintal</span>
            </p>
            <p class="metric-card__meta">📍 {{ $bestCrop['market'] ?? 'No market data' }}</p>
        </div>

        <div class="metric-card">
            <div class="metric-card__accent metric-card__accent--amber"></div>
            <div class="metric-card__header">
                <p class="metric-card__label">Highest Price Spread</p>
                <span class="metric-card__icon metric-card__icon--amber">⚠️</span>
            </div>
            <h3 class="metric-card__value">{{ $priceAlert['commodity'] ?? 'N/A' }}</h3>
            <p class="metric-card__price metric-card__price--amber">
                Gap: ₹{{ number_format(($priceAlert['max_price'] ?? 0) - ($priceAlert['min_price'] ?? 0)) }}
            </p>
            <p class="metric-card__meta">Min: ₹{{ $priceAlert['min_price'] ?? 0 }} | Max: ₹{{ $priceAlert['max_price'] ?? 0 }}</p>
        </div>

        <div class="metric-card">
            <div class="metric-card__accent metric-card__accent--blue"></div>
            <div class="metric-card__header">
                <p class="metric-card__label">AI Forecast Window</p>
                <span class="metric-card__icon metric-card__icon--blue">🤖</span>
            </div>
            <h3 class="metric-card__value">{{ $suggestedWindow }}</h3>
            <p class="metric-card__price metric-card__price--blue">Optimized selling window</p>
            <p class="metric-card__meta">Based on historical weekly arrival velocity</p>
        </div>
    </div>

    {{-- WORKSPACE GRID --}}
    <div class="workspace-grid">

        {{-- LEFT COLUMN: FILTERS + TRENDS --}}
        <div>
            {{-- Filter Panel --}}
            <div class="filter-panel">
                <h2 class="filter-panel__title">🔎 Query Market Records</h2>

                <form method="GET" action="{{ route('mandi.index') }}" style="display:flex; flex-direction:column; gap:16px;">
                    <div>
                        <label class="filter-panel__label">Target State</label>
                        <select name="state">
                            <option value="">All Indian States</option>
                            @foreach($states as $state)
                                <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="filter-panel__label">Commodity Type</label>
                        <select name="commodity">
                            <option value="">All Commodities</option>
                            @foreach($commodities as $commodity)
                                <option value="{{ $commodity }}" {{ request('commodity') == $commodity ? 'selected' : '' }}>
                                    {{ $commodity }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="filter-panel__submit">Update Control Board</button>
                </form>
            </div>

            {{-- Weekly Trends --}}
            <div class="trends-panel">
                <h2 class="filter-panel__title">📊 Weekly Price Average</h2>
                <div class="trends-grid">
                    @foreach($weeklyTrends as $day => $price)
                        <div class="trends-day">
                            <p class="trends-day__label">{{ $day }}</p>
                            <p class="trends-day__value">
                                {{ $price > 0 ? '₹'.round($price) : '—' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: DATA TABLE --}}
        <div class="table-panel">
            <div class="table-panel__header">
                <div class="table-panel__title">📋 Mandi Price Index Board</div>
                <span class="table-panel__count">
                    Showing {{ count($mandiData) }} active entries
                </span>
            </div>

            <div style="overflow-x:auto;">
                <table class="mandi-table">
                    <thead>
                        <tr>
                            <th>State</th>
                            <th>Market</th>
                            <th>Commodity</th>
                            <th>Variety</th>
                            <th class="text-right">Min Price</th>
                            <th class="text-right">Max Price</th>
                            <th class="text-right">Modal Avg</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($mandiData as $row)
                        <tr>
                            <td>{{ $row['state'] }}</td>
                            <td>{{ $row['market'] }}</td>
                            <td class="td-commodity">{{ $row['commodity'] }}</td>
                            <td style="font-size:0.7rem; color:#6B7280;">{{ $row['variety'] }}</td>
                            <td class="text-right">₹{{ number_format($row['min_price']) }}</td>
                            <td class="text-right">₹{{ number_format($row['max_price']) }}</td>
                            <td class="text-right td-modal">₹{{ number_format($row['modal_price']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-state__icon">📭</div>
                                    <p class="empty-state__title">No Market Data Matching Filters</p>
                                    <p class="empty-state__text">The selected state currently has no active records in the API pool.</p>
                                    <a href="{{ route('mandi.index') }}" class="empty-state__link">Reset Workspace Search</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection