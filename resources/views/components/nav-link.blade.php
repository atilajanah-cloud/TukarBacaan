@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-emerald-700 dark:border-emerald-400 text-sm font-medium leading-5 text-stone-900 dark:text-stone-100 focus:outline-none focus:border-emerald-800 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-stone-600 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:border-emerald-300 dark:hover:border-emerald-700 focus:outline-none focus:text-stone-900 focus:border-emerald-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
