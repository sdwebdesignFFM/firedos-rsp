@props(['icon' => 'fa-question'])

<a {{ $attributes->merge(['class' => 'group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-grey-900']) }}
   role="menuitem"
   tabindex="-1"
   id="menu-item-0">
    <span class="mr-3 flex h-5 w-5 items-center justify-center text-lg text-gray-500 group-hover:text-gray-500">
        <i class="fal {{ $icon }}"></i>
    </span>
    {{ $slot }}
</a>
