<script setup lang="ts">
    import { computed } from 'vue';
    import { Link } from '@inertiajs/vue3';

    const props = defineProps<{
        href: string;
        active?: boolean;
        icon?: string;
        secondaryLinks?: { label: string; href: string }[];
    }>();

    const classes = computed(() =>
        props.active
            ? 'group flex gap-x-3 rounded-md bg-gray-800 p-2 text-sm font-semibold leading-6 text-white'
            : 'group flex gap-x-3 rounded-md hover:bg-gray-800 p-2 text-sm font-semibold leading-6 text-gray-400 hover:text-white'
    );
</script>

<template>
    <Link :href="href" :class="classes">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center text-xl">
            <fa-icon :icon="['fal', icon]" />
        </span>
        <slot />
    </Link>
    <ul class="ml-14 flex flex-col gap-y-1 text-gray-400" v-if="secondaryLinks && secondaryLinks.length !== 0">
        <Link
            as="li"
            :href="secondaryLink.href"
            class="relative cursor-pointer px-3 py-1.5 before:absolute before:-left-3 before:bottom-4 before:h-5 before:w-3 before:border-b before:border-l before:border-gray-600 hover:bg-gray-800"
            v-for="secondaryLink in secondaryLinks"
            >{{ secondaryLink.label }}</Link
        >
    </ul>
</template>
