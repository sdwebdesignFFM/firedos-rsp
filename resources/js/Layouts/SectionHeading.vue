<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';

    const props = defineProps<{
        title: string;
        subTitle?: string;
        link?: string;
        icon?: string;
    }>();
</script>

<template>
    <div class="mb-8 flex items-center px-2 md:justify-between">
        <div class="min-w-0 flex-1">
            <div class="flex items-center">
                <!-- <span class="mr-2 h-3.5 w-3.5 bg-red-500" v-if="!icon"></span> -->
                <div class="flex items-center">
                    <fa-icon :icon="icon" class="mr-2" v-if="icon" />
                    <Link
                        as="h2"
                        :href="link"
                        class="cursor-pointer text-xl font-bold leading-7 tracking-tight text-gray-700 hover:underline sm:truncate sm:text-xl"
                        v-if="link"
                        prefetch>
                        {{ title }}
                    </Link>
                    <h2
                        as="h2"
                        :href="link"
                        class="text-xl font-bold leading-7 tracking-tight text-gray-700 sm:truncate sm:text-xl"
                        v-else>
                        {{ title }}
                    </h2>
                    <span class="text-base font-medium" v-if="subTitle">
                        <span class="ml-1.5 mr-2">/</span>
                        <span>{{ subTitle }}</span>
                    </span>
                </div>
                <div v-if="$slots.filter" class="ml-4">
                    <slot name="filter" />
                </div>
            </div>
        </div>
        <div class="flex justify-end">
            <slot />
        </div>
    </div>
</template>
