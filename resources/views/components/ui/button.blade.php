@props(['variant' => 'primary'])

@php
    // Decide styling based on variant (primary vs google)
    $classes = $variant === 'google' ? 'auth-btn-google' : 'auth-btn-primary';
@endphp

<button {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>