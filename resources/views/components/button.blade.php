{{--
    Workshop 6: one place for every button style (replaces the old "btn" CSS classes).

    <x-button type="submit">Save</x-button>                      primary (blue)
    <x-button variant="secondary" :href="...">Cancel</x-button>  renders an <a> link that looks like a button
    <x-button variant="outline" size="sm" :href="...">View</x-button>

    variant: primary | secondary | outline | danger
    size:    md (forms, page actions) | sm (inside table rows)
--}}
@props([
'type' => 'button',
'variant' => 'primary',
'size' => 'md',
'href' => null,
])

@php
    $base = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-md font-medium whitespace-nowrap transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50';

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2.5 text-sm',
    ];

    $variants = [
        'primary' => 'bg-blue-600 text-white shadow-sm hover:bg-blue-700 focus-visible:ring-blue-500',
        'secondary' => 'border border-gray-300 bg-gray-100 text-gray-800 hover:bg-gray-200 focus-visible:ring-gray-400',
        'outline' => 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 focus-visible:ring-gray-400',
        'danger' => 'border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus-visible:ring-red-500',
    ];

    $classes = $base . ' ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
