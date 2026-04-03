@props(['href', 'current' => false, 'ariaCurrent' => false])

@php
    if ($current === true) {
        $classes = 'bg-gray-900 text-white';
        $ariaCurrent = 'page';
    } elseif ($current === false) {
        $classes = 'text-gray-300 hover:bg-white/5 hover:text-white';
    }
@endphp

<a href="{{ $href }}"
    {{ $attributes->merge(['class' => 'block rounded-md px-3 py-2 text-sm font-medium ' . $classes, 'aria-current' => $ariaCurrent]) }}>
    {{ $slot }}
</a>
