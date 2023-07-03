<script setup lang="ts">
import { NButton } from 'naive-ui';
const props = defineProps<{}>();
const emit = defineEmits(['create']);
</script>

<template>
    <div class="flex flex-col gap-y-3">
        <n-button type="primary" :size="'large'" @click="$emit('create')">New Discussion</n-button>
    </div>
    <ul class="mt-6 flex flex-col gap-y-2 text-sm font-semibold">
        <li class="flex cursor-pointer items-center rounded px-3 py-2 hover:bg-gray-200">
            <span class="mr-2 h-3 w-3 bg-red-500"></span>All Threads
        </li>
        <li class="flex cursor-pointer items-center rounded px-3 py-2 hover:bg-gray-200">
            <span class="mr-2 h-3 w-3 bg-red-500"></span>My Threads
        </li>
        <li class="flex cursor-pointer items-center rounded px-3 py-2 hover:bg-gray-200">
            <span class="mr-2 h-3 w-3 bg-red-500"></span>Popular all Time
        </li>
    </ul>
</template>
