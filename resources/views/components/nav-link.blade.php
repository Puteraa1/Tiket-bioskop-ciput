@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-cinema-red text-sm font-semibold leading-5 text-cinema-dark focus:outline-none transition duration-200 ease-in-out font-display tracking-wide'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-slate-500 hover:text-cinema-dark hover:border-slate-300 focus:outline-none focus:text-slate-700 transition duration-200 ease-in-out font-display tracking-wide';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

