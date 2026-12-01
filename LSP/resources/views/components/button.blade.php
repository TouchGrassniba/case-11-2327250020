@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2
        rounded-lg px-5 py-3
        text-sm font-semibold
        transition-colors duration-150
        focus-visible:outline-2
        focus-visible:outline-offset-2
        focus-visible:outline-indigo-600
        disabled:cursor-not-allowed
        disabled:opacity-50';

    $variants = [
        'primary' =>
            'bg-indigo-600 text-white hover:bg-indigo-700',

        'secondary' =>
            'border border-slate-200 bg-white
             text-slate-700 hover:bg-slate-50',

        'success' =>
            'bg-emerald-600 text-white hover:bg-emerald-700',

        'danger' =>
            'bg-rose-600 text-white hover:bg-rose-700',

        'ghost' =>
            'text-slate-600 hover:bg-slate-100',
    ];

    $classes = $base . ' ' .
        ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </button>
@endif