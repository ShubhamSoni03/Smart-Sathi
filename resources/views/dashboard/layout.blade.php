<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Crop Guidance Dashboard')</title>
    <meta name="description" content="Smart farming dashboard for crop guidance, market prices, and weather analytics.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/css/sidebar.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>
<body class="dashboard-body">

{{-- Sidebar --}}
@include('components.sidebar')

{{-- Main Content --}}
<main class="dashboard-main">
    <div class="dashboard-content">
        @yield('content')
    </div>
</main>

@stack('scripts')

<style>
    .dashboard-body {
        margin: 0;
        padding: 0;
        font-family: 'Outfit', 'DM Sans', sans-serif;
        background: #F7F4ED;
        min-height: 100vh;
    }

    /* The sidebar is position:fixed, so offset the main area */
    @media (min-width: 1024px) {
        .dashboard-main {
            margin-left: 290px;
        }
    }

    .dashboard-main {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .dashboard-content {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Scrollbar */
    .dashboard-content::-webkit-scrollbar { width: 6px; }
    .dashboard-content::-webkit-scrollbar-track { background: transparent; }
    .dashboard-content::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 99px; }
    .dashboard-content::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
</style>

</body>
</html>
