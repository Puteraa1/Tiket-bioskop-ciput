@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'px-4 py-3 bg-cinema-surface border border-gray-200 rounded-2xl text-cinema-dark text-sm font-semibold placeholder:text-gray-400 focus:outline-none focus:border-cinema-red focus:ring-2 focus:ring-cinema-red/20 transition-all duration-200 disabled:opacity-60 disabled:bg-gray-100 disabled:cursor-not-allowed']) }}>

