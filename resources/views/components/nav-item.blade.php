{{--
    Reusable sidebar navigation item component.

    Props:
      $route  — href for the anchor
      $active — boolean: true = active/highlighted state
      $label  — accessible tooltip label
      $icon   — raw SVG string for the icon
--}}

<li class="nav-item-wrap">
    <a
        href="{{ $route }}"
        class="nav-item {{ $active ? 'nav-item--active' : '' }}"
        aria-label="{{ $label }}"
        title="{{ $label }}"
    >
        {{-- Active indicator ring --}}
        @if ($active)
            <span class="nav-active-ring" aria-hidden="true"></span>
        @endif

        {{-- Icon --}}
        <span class="nav-icon" aria-hidden="true">
            {!! $icon !!}
        </span>
    </a>
</li>