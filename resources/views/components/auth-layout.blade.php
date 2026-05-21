<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Crop Guidance Authentication' }}</title>
    <!-- Use Vite to load your CSS -->
    @vite(['resources/css/auth.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <!-- Floating Background Particles / Blobs that apply to all auth pages -->
    <div class="auth-bg-blobs">
        <div class="auth-blob auth-blob-1"></div>
        <div class="auth-blob auth-blob-2"></div>
        <div class="auth-blob auth-blob-3"></div>
    </div>

    <div class="auth-container">
        <!-- LEFT SIDE (Hero) -->
        <div class="auth-left">
            @if(isset($hero))
                {{ $hero }}
            @endif
        </div>

        <!-- RIGHT SIDE (Form contents passed from login/register) -->
        <div class="auth-right">
            {{ $slot }}
        </div>
    </div>
</body>
</html>