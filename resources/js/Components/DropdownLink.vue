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
        class="flex items-center w-full px-4 py-2 text-left text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out"
    >
        <span class="mr-3 flex h-5 w-5 items-center justify-center text-lg text-gray-500 group-hover:text-gray-500">
            <i class="fal" :class="icon"></i>
        </span>
        <slot />
    </Link>
</template>
