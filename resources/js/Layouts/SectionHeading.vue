<script setup lang="ts">
    const props = defineProps<{
        title: string;
        subTitle?: string;
        icon?: string;
    }>();
</script>

<template>
    <div class="mb-8 flex items-center px-2 md:justify-between">
        <div class="min-w-0 flex-1">
            <div class="flex items-center">
                <!-- <span class="mr-2 h-3.5 w-3.5 bg-red-500" v-if="!icon"></span> -->
                <fa-icon :icon="icon" class="mr-2" v-if="icon" />
                <h2 class="text-xl font-bold leading-7 tracking-tight text-gray-700 sm:truncate sm:text-xl">
                    {{ title }}
                    <small class="font-medium" v-if="subTitle">
                        <span class="ml-1.5 mr-2">/</span>
                        <span>{{ subTitle }}</span>
                    </small>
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
