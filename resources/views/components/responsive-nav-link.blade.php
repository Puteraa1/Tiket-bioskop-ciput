@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2.5 border-l-4 border-cinema-red text-start text-base font-semibold text-cinema-red bg-rose-50/50 focus:outline-none transition duration-150 ease-in-out font-display'
            : 'block w-full ps-3 pe-4 py-2.5 border-l-4 border-transparent text-start text-base font-medium text-slate-600 hover:text-cinema-dark hover:bg-slate-50 hover:border-slate-300 focus:outline-none transition duration-150 ease-in-out font-display';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

