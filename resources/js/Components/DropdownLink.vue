<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';

    defineProps<{
        href: string;
        icon?: string;
    }>();
</script>

<template>
    <Link
        :href="href"
        class="flex w-full items-center px-4 py-2 text-left text-sm leading-5 text-gray-700 transition duration-150 ease-in-out hover:bg-gray-100 focus:bg-gray-100 focus:outline-none"
        prefetch>
        <span class="mr-3 flex h-5 w-5 items-center justify-center text-lg text-gray-500 group-hover:text-gray-500">
            <fa-icon :icon="['fal', icon]" />
        </span>
        <slot />
    </Link>
</template>
