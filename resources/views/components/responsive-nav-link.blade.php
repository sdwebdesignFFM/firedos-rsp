@props(['active', 'icon'])

@php
    $classes = $active ?? false ? 'group flex gap-x-3 rounded-md bg-gray-800 p-2 text-sm font-semibold leading-6 text-white' : 'group flex gap-x-3 rounded-md hover:bg-gray-800 p-2 text-sm font-semibold leading-6 text-gray-400 hover:text-white';
@endphp
<li>
    <a {{ $attributes->merge(['class' => $classes]) }}>
        <span class="flex h-6 w-6 shrink-0 items-center justify-center text-xl">
            <i class="fal {{ $icon ?? '' }}"></i>
        </span>
        {{ $slot }}
    </a>
</li>
