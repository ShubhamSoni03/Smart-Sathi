

<aside id="ai-sidebar" class="ai-sidebar" aria-label="Navigation">
    <!-- Animated Background Gradients -->
    <div class="sidebar-bg-glow"></div>
    <div class="sidebar-floating-blob blob-1"></div>
    <div class="sidebar-floating-blob blob-2"></div>

    <div class="sidebar-container">
        <!-- Logo Section -->
        <div class="sidebar-logo-section">
            <a href="{{ route('dashboard') }}" class="logo-link" aria-label="Crop Guidance Home">
                <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.9C15.5 4.9 17 3.5 17 3.5s1.5 2 1.5 6.5c0 3-1.5 5.5-3 7"/>
                        <path d="M11.7 13.2c-.4-1.6-1.2-2.7-2.2-3.7"/>
                        <path d="M14 21c-1.5-1-2.5-3.5-2.5-6"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <span class="logo-name">CropAI</span>
                    <span class="logo-tagline">Guidance</span>
                </div>
            </a>
            <div class="logo-glow-effect"></div>
        </div>

        <!-- Navigation Menu -->
        <nav class="sidebar-nav" aria-label="Primary Navigation">
            <ul class="nav-list">
                <li class="nav-item-wrapper">
                    <a href="{{ route('dashboard') }}" 
                       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       data-nav="dashboard">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                            </svg>
                        </span>
                        <span class="nav-label">Dashboard</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>

                <li class="nav-item-wrapper">
                    <a href="{{ route('crops') }}" 
                       class="nav-item {{ request()->routeIs('crops.*') ? 'active' : '' }}"
                       data-nav="crops">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 20h10"/>
                                <path d="M10 20c5.5-2.5.8-6.4 3-10"/>
                                <path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/>
                                <path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>
                            </svg>
                        </span>
                        <span class="nav-label">My Crops</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>

                <li class="nav-item-wrapper">
                    <a href="{{ route('estimator.index') }}" 
                       class="nav-item {{ request()->routeIs('estimator.*') ? 'active' : '' }}"
                       data-nav="estimator">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                        </span>
                        <span class="nav-label">Crop Estimator</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>

                <li class="nav-item-wrapper">
                    <a href="{{ route('mandi.index') }}" 
                       class="nav-item {{ request()->routeIs('mandi') ? 'active' : '' }}"
                       data-nav="market">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"/>
                                <line x1="12" y1="20" x2="12" y2="4"/>
                                <line x1="6" y1="20" x2="6" y2="14"/>
                                <path d="M3 20h18"/>
                            </svg>
                        </span>
                        <span class="nav-label">Market Trends</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>

                <li class="nav-item-wrapper">
                    <a href="{{ route('weather') }}" 
                       class="nav-item {{ request()->routeIs('weather') ? 'active' : '' }}"
                       data-nav="weather">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>
                                <path d="M22 10a2 2 0 0 0-2-2h-1"/>
                            </svg>
                        </span>
                        <span class="nav-label">Weather</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>

                <li class="nav-item-wrapper">
                    <a href="{{ route('schemes.index') }}" 
                       class="nav-item {{ request()->routeIs('schemes.*') ? 'active' : '' }}"
                       data-nav="schemes">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                                <line x1="10" y1="9" x2="8" y2="9"/>
                            </svg>
                        </span>
                        <span class="nav-label">Gov. Schemes</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>

                <li class="nav-divider"></li>


                <li class="nav-item-wrapper">
                    <a href="{{ route('settings') }}" 
                       class="nav-item {{ request()->routeIs('settings') ? 'active' : '' }}"
                       data-nav="settings">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </span>
                        <span class="nav-label">Settings</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>

                <li class="nav-item-wrapper">
                    <a href="{{ route('help') }}" 
                       class="nav-item {{ request()->routeIs('help') ? 'active' : '' }}"
                       data-nav="help">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                <line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                        </span>
                        <span class="nav-label">Help</span>
                        <span class="nav-indicator"></span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Bottom Profile Section -->
        <div class="sidebar-bottom">
            <!-- Profile Card -->
            <div class="profile-card">
                <div class="profile-avatar-container">
                    <img 
                        src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Farmer') }}&background=5D8A3D&color=fff&bold=true"
                        alt="User avatar"
                        class="profile-avatar"
                    >
                    <span class="profile-status-dot"></span>
                </div>
                
                <div class="profile-info">
                    <p class="profile-name">{{ auth()->user()->name ?? 'Farmer' }}</p>
                    <p class="profile-role">{{ auth()->user()->farm_name ?? 'Smart Farm' }}</p>
                </div>

                <a href="{{ route('logout') }}" 
                   class="profile-logout"
                   aria-label="Logout"
                   title="Logout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="sidebar-overlay" aria-hidden="true"></div>

<!-- Animated Hamburger Menu -->
<button id="sidebar-toggle" 
        class="hamburger-btn"
        aria-label="Toggle navigation menu"
        aria-expanded="false"
        aria-controls="ai-sidebar">
    <span class="hamburger-line line-1"></span>
    <span class="hamburger-line line-2"></span>
    <span class="hamburger-line line-3"></span>
</button>

<script src="{{ asset('resources/js/sidebar.js') }}"></script>