<script setup lang="ts">
    const props = defineProps<{
        title: string;
        icon?: string;
    }>();
</script>

<template>
    <div class="mb-8 flex items-center px-2 md:justify-between">
        <div class="min-w-0 flex-1">
            <div class="flex items-center">
                <span class="mr-2 h-3.5 w-3.5 bg-red-500" v-if="!icon"></span>
                <fa-icon :icon="icon" class="mr-2" v-if="icon" />
                <h2 class="text-xl font-bold uppercase leading-7 text-gray-900 sm:truncate sm:text-xl">
                    {{ title }}
                </h2>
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
