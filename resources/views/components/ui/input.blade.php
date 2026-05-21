@props(['label', 'id', 'type' => 'text', 'icon' => null])

<div class="auth-input-group">
    @if($label)
        <label for="{{ $id }}" class="auth-label">{{ $label }}</label>
    @endif
    
    <div class="auth-input-wrapper">
        <input 
            type="{{ $type }}" 
            id="{{ $id }}" 
            name="{{ $id }}" 
            {{ $attributes->merge(['class' => 'auth-input ' . ($icon ? 'has-icon' : '')]) }}
        >
        
        @if($icon)
            <div class="auth-input-icon">
                {{ $icon }}
            </div>
        @endif
    </div>
    @error($id)
        <span style="color: #dc2626; font-size: 0.75rem; margin-top: 4px; display: block;">{{ $message }}</span>
    @enderror
</div>