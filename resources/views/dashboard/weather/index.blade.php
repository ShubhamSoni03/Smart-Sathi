@extends('dashboard.layout')

@section('content')
<div class="weather-page-wrapper">
    <!-- Animated Cloud Background Layer -->
    <div class="clouds-container">
        <div class="cloud cloud-1"></div>
        <div class="cloud cloud-2"></div>
        <div class="cloud cloud-3"></div>
        <div class="cloud cloud-4"></div>
        <div class="cloud cloud-5"></div>
        <div class="sun-glow"></div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="weather-dashboard">
        
        <!-- SECTION 1: HERO WEATHER CARD -->
        <div class="hero-weather-card glassmorphic-card">
            <div class="hero-top-row">
                <div class="hero-left">
                    <div class="temperature-large" id="temperature">--°</div>
                    <div class="location-text">
                        <svg class="icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span id="location-name">Fetching location...</span>
                    </div>
                </div>
                <svg class="weather-icon-hero" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2"></path>
                    <path d="M12 20v2"></path>
                    <path d="m4.93 4.93 1.41 1.41"></path>
                    <path d="m17.66 17.66 1.41 1.41"></path>
                    <path d="M2 12h2"></path>
                    <path d="M20 12h2"></path>
                    <path d="m6.34 17.66-1.41 1.41"></path>
                    <path d="m19.07 4.93-1.41 1.41"></path>
                </svg>
            </div>

            <!-- Hero Metrics Grid -->
            <div class="hero-metrics-grid">
                <div class="hero-metric">
                    <span class="metric-label">Humidity</span>
                    <span class="metric-value" id="humidity">--%</span>
                </div>
                <div class="hero-metric">
                    <span class="metric-label">Pressure</span>
                    <span class="metric-value" id="pressure">-- hpa</span>
                </div>
                <div class="hero-metric">
                    <span class="metric-label">Rain Chance</span>
                    <span class="metric-value" id="rain">--%</span>
                </div>
                <div class="hero-metric">
                    <span class="metric-label">Cloud Cover</span>
                    <span class="metric-value" id="cloud-cover">--%</span>
                </div>
            </div>
        </div>

        <!-- SECTION 2: RESPONSIVE METRIC CARDS GRID -->
        <div class="metric-cards-grid">

            <!-- CARD 1: AIR QUALITY METER -->
            <div class="metric-card aqi-card glassmorphic-card">
                <h3 class="card-title">Air Quality</h3>
                <div class="circular-gauge aqi-gauge-container">
                    <svg class="circular-meter" viewBox="0 0 220 220" xmlns="http://www.w3.org/2000/svg">
                        <!-- Background ring -->
                        <circle cx="110" cy="110" r="95" stroke="#e5e7eb" stroke-width="8" fill="none" opacity="0.3"/>
                        
                        <!-- Gradient ring (will be animated) -->
                        <defs>
                            <linearGradient id="aqi-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:#22c55e"/>
                                <stop offset="33%" style="stop-color:#fbbf24"/>
                                <stop offset="66%" style="stop-color:#f97316"/>
                                <stop offset="100%" style="stop-color:#ef4444"/>
                            </linearGradient>
                        </defs>
                        <circle class="aqi-ring" cx="110" cy="110" r="95" stroke="url(#aqi-gradient)" stroke-width="8" fill="none" stroke-dasharray="0 600" stroke-linecap="round"/>
                        
                        <!-- Center glow -->
                        <circle cx="110" cy="110" r="50" fill="rgba(157, 178, 140, 0.05)"/>
                    </svg>
                    <div class="gauge-center">
                        <div class="aqi-number" id="aqi-value">--</div>
                        <div class="aqi-label">AQI</div>
                    </div>
                </div>
                <div class="status-display">
                    <span class="status-badge" id="aqi-status">--</span>
                </div>
            </div>

            <!-- CARD 2: WIND SPEED METER -->
            <div class="metric-card wind-card glassmorphic-card">
                <h3 class="card-title">Wind Speed</h3>
                <div class="speedometer-container">
                    <svg class="speedometer" viewBox="0 0 240 160" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="wind-gradient" x1="0%" y1="50%" x2="100%" y2="50%">
                                <stop offset="0%" style="stop-color:#b8c9a3"/>
                                <stop offset="100%" style="stop-color:#5d6e3f"/>
                            </linearGradient>
                        </defs>
                        
                        <!-- Tick marks -->
                        <g stroke="#d1d5db" stroke-width="1">
                            <line x1="32" y1="140" x2="38" y2="140"/>
                            <line x1="44" y1="88" x2="49" y2="91"/>
                            <line x1="84" y1="45" x2="88" y2="50"/>
                            <line x1="120" y1="32" x2="120" y2="38"/>
                            <line x1="152" y1="45" x2="156" y2="50"/>
                            <line x1="191" y1="88" x2="196" y2="91"/>
                            <line x1="202" y1="140" x2="208" y2="140"/>
                        </g>
                        <!-- Scale labels -->
                        <text x="26" y="154" font-size="8" fill="#c5c2bc" text-anchor="middle" font-family="sans-serif">0</text>
                        <text x="120" y="26" font-size="8" fill="#c5c2bc" text-anchor="middle" font-family="sans-serif">25</text>
                        <text x="214" y="154" font-size="8" fill="#c5c2bc" text-anchor="middle" font-family="sans-serif">50</text>

                        <!-- Background arc -->
                        <path d="M 30 140 A 110 110 0 0 1 210 140" stroke="#e8e6e1" stroke-width="5" fill="none" stroke-linecap="round"/>
                        
                        <!-- Active arc -->
                        <path class="wind-arc" d="M 30 140 A 110 110 0 0 1 30 140" stroke="url(#wind-gradient)" stroke-width="5" fill="none" stroke-linecap="round"/>
                        
                        <!-- Needle -->
                        <g class="wind-needle-group" transform="rotate(-90, 120, 140)">
                            <line x1="120" y1="135" x2="120" y2="50" stroke="#5d6e3f" stroke-width="1.5" stroke-linecap="round"/>
                            <polygon points="118.5,55 120,44 121.5,55" fill="#5d6e3f"/>
                        </g>
                        <!-- Center hub -->
                        <circle cx="120" cy="140" r="5" fill="#5d6e3f"/>
                        <circle cx="120" cy="140" r="2.5" fill="white"/>
                    </svg>
                </div>
                <div class="wind-display">
                    <div class="wind-speed-value" id="wind-speed">-- km/h</div>
                    <div class="wind-direction-value">
                        <span class="wind-dir-label">Direction:</span>
                        <span id="wind-direction">--°</span>
                    </div>
                </div>
            </div>

            <!-- CARD 3: RAINFALL PREDICTION -->
            <div class="metric-card rainfall-card glassmorphic-card">
                <h3 class="card-title">Rainfall Prediction</h3>
                <div class="rainfall-mini-chart">
                    <div class="chart-axis-y">
                        <span>100%</span>
                        <span>50%</span>
                        <span>0%</span>
                    </div>
                    <div class="chart-container">
                        <svg class="rainfall-graph" viewBox="0 0 300 120" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <linearGradient id="rainfall-fill" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" style="stop-color:#9db28c;stop-opacity:0.4"/>
                                    <stop offset="100%" style="stop-color:#9db28c;stop-opacity:0.1"/>
                                </linearGradient>
                            </defs>
                            <polygon id="rainfall-polygon" points="" fill="url(#rainfall-fill)" stroke="#9db28c" stroke-width="1.5" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="chart-axis-x" id="rainfall-labels">
                        <span>Now</span>
                        <span>2h</span>
                        <span>4h</span>
                        <span>6h</span>
                    </div>
                </div>
            </div>

            <!-- CARD 4: 7-DAY FORECAST -->
            <div class="metric-card forecast-card glassmorphic-card">
                <h3 class="card-title">7-Day Forecast</h3>
                <div class="forecast-tiles" id="forecast-container">
                    <!-- Dynamically populated by JS -->
                </div>
            </div>

            <!-- CARD 5: FARMING TIPS -->
            <div class="metric-card farming-tips-card glassmorphic-card">
                <h3 class="card-title">🤖 AI Farming Tips</h3>
                <ul class="tips-list">
                    <li>Monitor soil moisture during this weather window</li>
                    <li>Optimal planting conditions in next 2-3 days</li>
                    <li>Pesticide application best after rain clears</li>
                </ul>
            </div>

            <!-- CARD 6: FARM ALERTS -->
            <div class="metric-card alerts-card glassmorphic-card">
                <h3 class="card-title">⚠️ Farm Alerts</h3>
                <div class="alerts-ticker" id="alerts-container">
                    <div class="alert-item alert-info">
                        <span class="alert-dot"></span>
                        <span>Soil moisture optimal for irrigation</span>
                    </div>
                    <div class="alert-item alert-warning">
                        <span class="alert-dot"></span>
                        <span>Light wind - spray carefully</span>
                    </div>
                    <div class="alert-item alert-info">
                        <span class="alert-dot"></span>
                        <span>Good window for crop treatment</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- SVG Defs -->
<svg class="hidden" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="aqi-gradient-main" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" style="stop-color:#22C55E;stop-opacity:1" />
            <stop offset="33%" style="stop-color:#FBBF24;stop-opacity:1" />
            <stop offset="66%" style="stop-color:#F97316;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#EF4444;stop-opacity:1" />
        </linearGradient>
    </defs>
</svg>

<style>
    @import url('./weather.css');
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    navigator.geolocation.getCurrentPosition(
        async (position) => {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;

            try {
                /* ===== FETCH WEATHER DATA ===== */
                const response = await fetch('/get-weather', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ lat: lat, lon: lon })
                });

                const data = await response.json();
                console.log('Weather Data:', data);

                /* ===== LOCATION ===== */
                const locationEl = document.getElementById('location-name');
                if (locationEl) {
                    const lat_str = lat.toFixed(2);
                    const lon_str = lon.toFixed(2);
                    locationEl.innerHTML = `${lat_str}° N, ${lon_str}° E`;
                }

                /* ===== CURRENT WEATHER ===== */
                const tempEl = document.getElementById('temperature');
                if (tempEl && data.weather?.current) {
                    tempEl.innerHTML = `${Math.round(data.weather.current.temperature_2m)}°`;
                }

                const humidityEl = document.getElementById('humidity');
                if (humidityEl && data.weather?.current) {
                    humidityEl.innerHTML = `${data.weather.current.relative_humidity_2m}%`;
                }

                const pressureEl = document.getElementById('pressure');
                if (pressureEl && data.weather?.current) {
                    pressureEl.innerHTML = `${data.weather.current.surface_pressure} hpa`;
                }

                const rainEl = document.getElementById('rain');
                if (rainEl && data.weather?.current) {
                    rainEl.innerHTML = `${data.weather.current.rain ?? 0}%`;
                }

                const cloudEl = document.getElementById('cloud-cover');
                if (cloudEl && data.weather?.current) {
                    cloudEl.innerHTML = `${data.weather.current.cloud_cover ?? 0}%`;
                }

                /* ===== WIND ===== */
                const windSpeedEl = document.getElementById('wind-speed');
                if (windSpeedEl && data.weather?.current) {
                    windSpeedEl.innerHTML = `${Math.round(data.weather.current.wind_speed_10m)} km/h`;
                }

                const windDirEl = document.getElementById('wind-direction');
                if (windDirEl && data.weather?.current) {
                    const dir = data.weather.current.wind_direction_10m ?? 0;
                    const directions = ['N','NNE','NE','ENE','E','ESE','SE','SSE','S','SSW','SW','WSW','W','WNW','NW','NNW'];
                    const dirLabel = directions[Math.round(dir / 22.5) % 16];
                    windDirEl.innerHTML = `${dirLabel} (${Math.round(dir)}°)`;
                }

                /* ===== AQI ===== */
                const aqiEl = document.getElementById('aqi-value');
                if (aqiEl && data.air_quality?.hourly?.us_aqi) {
                    const aqi = data.air_quality.hourly.us_aqi[0];
                    aqiEl.innerHTML = Math.round(aqi);
                    
                    // Animate AQI ring
                    const aqiRing = document.querySelector('.aqi-ring');
                    if (aqiRing) {
                        const percentage = Math.min((aqi / 200) * 100, 100);
                        const circumference = 2 * Math.PI * 95;
                        aqiRing.style.strokeDasharray = `${(percentage / 100) * circumference} ${circumference}`;
                    }
                }

                /* ===== AQI STATUS ===== */
                const aqiStatusEl = document.getElementById('aqi-status');
                if (aqiStatusEl && data.air_quality?.hourly?.us_aqi) {
                    const aqi = data.air_quality.hourly.us_aqi[0];
                    let status = 'Good';
                    let statusClass = 'status-good';

                    if (aqi <= 50) {
                        status = 'Good';
                        statusClass = 'status-good';
                    } else if (aqi <= 100) {
                        status = 'Moderate';
                        statusClass = 'status-moderate';
                    } else if (aqi <= 150) {
                        status = 'Sensitive';
                        statusClass = 'status-sensitive';
                    } else if (aqi <= 200) {
                        status = 'Unhealthy';
                        statusClass = 'status-unhealthy';
                    } else {
                        status = 'Hazardous';
                        statusClass = 'status-hazardous';
                    }

                    aqiStatusEl.innerHTML = status;
                    aqiStatusEl.className = `status-badge ${statusClass}`;
                }

                /* ===== WIND SPEEDOMETER ===== */
                const windSpeedValue = data.weather?.current?.wind_speed_10m ?? 0;
                const needleGroup = document.querySelector('.wind-needle-group');
                const windArc = document.querySelector('.wind-arc');
                if (needleGroup && windArc) {
                    const maxSpeed = 50;
                    const clampedSpeed = Math.min(windSpeedValue, maxSpeed);
                    const ratio = clampedSpeed / maxSpeed;

                    // SVG-native rotate: from -90 (far left) to +90 (far right)
                    const needleAngle = -90 + ratio * 180;
                    needleGroup.setAttribute('transform', `rotate(${needleAngle}, 120, 140)`);

                    // Active arc: calculate endpoint on the semicircle
                    const arcAngle = Math.PI * (1 - ratio);
                    const endX = 120 + 110 * Math.cos(arcAngle);
                    const endY = 140 - 110 * Math.sin(arcAngle);
                    const largeArc = ratio > 0.5 ? 1 : 0;
                    if (ratio > 0.01) {
                        windArc.setAttribute('d', `M 30 140 A 110 110 0 ${largeArc} 1 ${endX.toFixed(1)} ${endY.toFixed(1)}`);
                    } else {
                        windArc.setAttribute('d', 'M 30 140 A 110 110 0 0 1 30 140');
                    }
                }

                /* ===== RAINFALL GRAPH ===== */
                if (data.weather?.hourly?.precipitation_probability) {
                    const rainfallData = data.weather.hourly.precipitation_probability;
                    const rainfallTimes = data.weather.hourly.time;
                    const polygon = document.getElementById('rainfall-polygon');
                    const labelsContainer = document.getElementById('rainfall-labels');

                    if (polygon) {
                        let points = '0,120 ';
                        rainfallData.slice(0, 12).forEach((value, index) => {
                            const x = (index / 11) * 300;
                            const y = 120 - (value * 1.2);
                            points += `${x},${y} `;
                        });
                        points += '300,120';
                        polygon.setAttribute('points', points);
                    }

                    if (labelsContainer) {
                        labelsContainer.innerHTML = '';
                        rainfallTimes.slice(0, 4).forEach((time, index) => {
                            const hour = new Date(time).getHours();
                            labelsContainer.innerHTML += `<span>${index === 0 ? 'Now' : hour + 'h'}</span>`;
                        });
                    }
                }

                /* ===== FORECAST ===== */
                const forecastContainer = document.getElementById('forecast-container');
                if (forecastContainer && data.weather?.daily) {
                    forecastContainer.innerHTML = '';
                    data.weather.daily.time.slice(0, 7).forEach((date, index) => {
                        const dayName = new Date(date).toLocaleDateString('en-US', { weekday: 'short' });
                        const maxTemp = Math.round(data.weather.daily.temperature_2m_max[index]);
                        const minTemp = Math.round(data.weather.daily.temperature_2m_min[index]);
                        
                        forecastContainer.innerHTML += `
                            <div class="forecast-tile">
                                <div class="forecast-day">${dayName}</div>
                                <svg class="forecast-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 14.899a7 7 0 1 1 14.667-2.752"></path>
                                    <path d="M7.5 6h5m-2-2v4"></path>
                                </svg>
                                <div class="forecast-temps">
                                    <span class="temp-max">${maxTemp}°</span>
                                    <span class="temp-min">${minTemp}°</span>
                                </div>
                            </div>
                        `;
                    });
                }

            } catch (error) {
                console.error('Weather Fetch Error:', error);
            }
        },
        (error) => {
            console.error('Geolocation Error:', error);
            const locationEl = document.getElementById('location-name');
            if (locationEl) {
                locationEl.innerHTML = 'Location Access Denied';
            }
        }
    );
});
</script>

@endsection