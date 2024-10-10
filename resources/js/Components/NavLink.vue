<script setup lang="ts">
    import { computed } from 'vue';
    import { Link } from '@inertiajs/vue3';
    import { NTooltip } from 'naive-ui';

    const props = defineProps<{
        href: string;
        active?: boolean;
        icon?: string;
        onlyIcon?: boolean;
        secondaryLinks?: { label: string; href: string }[];
    }>();

    const classes = computed(() => {
        let classes = '';
        classes = props.active
            ? 'group flex gap-x-3 bg-gray-800 text-sm font-semibold leading-6 text-white'
            : 'group flex gap-x-3 hover:bg-gray-800 text-sm font-semibold leading-6 text-gray-400 hover:text-white';

        classes += props.onlyIcon ? ' justify-center py-3.5' : ' rounded-md p-2';

        return classes;
    });
</script>

<template>
    <n-tooltip :trigger="onlyIcon ? 'hover' : 'manual'" :placement="onlyIcon ? 'right' : 'bottom'" :duration="0">
        <template #trigger>
            <Link :href="href" :class="classes" prefetch>
                <span class="flex h-6 w-6 shrink-0 items-center justify-center text-xl">
                    <fa-icon :icon="['fal', icon]" />
                </span>
                <span v-if="!onlyIcon">
                    <slot />
                </span>
            </Link>
            <ul class="ml-14 flex flex-col gap-y-1 text-gray-400" v-if="secondaryLinks && secondaryLinks.length !== 0">
                <Link
                    as="li"
                    :href="secondaryLink.href"
                    class="relative cursor-pointer px-3 py-1.5 before:absolute before:-left-3 before:bottom-4 before:h-5 before:w-3 before:border-b before:border-l before:border-gray-600 hover:bg-gray-800"
                    v-for="secondaryLink in secondaryLinks"
                    prefetch
                    >{{ secondaryLink.label }}</Link
                >
            </ul>
        </template>
        <slot />
    </n-tooltip>
</template>
