<script setup lang="ts">
import { NButton } from 'naive-ui';
import { ref } from 'vue';
import { onMounted } from 'vue';
const props = defineProps<{}>();
const emit = defineEmits(['create', 'filter']);

const activeFilter = ref<string | null>(null);

onMounted(() => {
    const filter = route().params.filter;

    if (filter) {
        activeFilter.value = Object.keys(filter)[0];
    }
});
</script>

<template>
    <div class="flex flex-col gap-y-3">
        <n-button type="primary" :size="'large'" @click="$emit('create')">New Discussion</n-button>
    </div>
    <ul class="mt-6 flex flex-col gap-y-2 text-sm font-semibold">
        <li
            class="flex cursor-pointer items-center rounded px-3 py-2 hover:bg-gray-200"
            :class="!activeFilter ? 'bg-gray-200' : 'hover:bg-gray-200'"
            @click="$emit('filter', 'all')">
            <span class="mr-2 h-3 w-3" :class="!activeFilter ? 'bg-red-500' : 'bg-gray-200'"></span>All Threads
        </li>
        <li
            class="flex cursor-pointer items-center rounded px-3 py-2"
            :class="activeFilter === 'self-created' ? 'bg-gray-200' : 'hover:bg-gray-200'"
            @click="$emit('filter', 'self-created')">
            <span class="mr-2 h-3 w-3" :class="activeFilter === 'self-created' ? 'bg-red-500' : 'bg-gray-200'"></span>My
            Threads
        </li>
        <li
            class="flex cursor-pointer items-center rounded px-3 py-2"
            :class="activeFilter === 'popular-all-time' ? 'bg-gray-200' : 'hover:bg-gray-200'"
            @click="$emit('filter', 'popular-all-time')">
            <span
                class="mr-2 h-3 w-3"
                :class="activeFilter === 'popular-all-time' ? 'bg-red-500' : 'bg-gray-200'"></span
            >Popular all Time
        </li>
    </ul>
</template>
