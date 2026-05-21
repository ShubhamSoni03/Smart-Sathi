<header class="topbar">

    {{-- Left: Heading + Subtitle --}}
    <div class="topbar-heading">
        <h1 class="topbar-title">Your agricultural assistant</h1>
        <p class="topbar-subtitle">Helping you to make the right decision and seed your plants.</p>
    </div>

    {{-- Right: Search + Notification + Avatar --}}
    <div class="topbar-actions">

        {{-- Search Button --}}
        <button class="topbar-icon-btn" aria-label="Search">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
        </button>

        {{-- Notification Button --}}
        <button class="topbar-icon-btn topbar-notif" aria-label="Notifications">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
            </svg>
            <span class="notif-dot"></span>
        </button>

        {{-- Profile Avatar --}}
        <button class="topbar-avatar" aria-label="Profile">
            <img
                src="https://i.pravatar.cc/80?img=47"
                alt="User profile"
                width="40"
                height="40"
            />
        </button>

    </div>

</header>