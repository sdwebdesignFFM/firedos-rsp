<template>
    <div class="flex items-center gap-x-1">
        <div class="rounded-full" :class="[statusClass, size]" :title="statusTitle" />
        <span v-if="showText" class="text-xs text-gray-500">
            {{ statusText }}
        </span>
    </div>
</template>

<script setup lang="ts">
    import { computed } from 'vue';
    import { formatDistanceToNow } from 'date-fns';

    const props = defineProps<{
        isOnline: boolean;
        lastActivityAt?: string | null;
        showText?: boolean;
        size: string;
    }>();

    const isWithin6Hours = computed(() => {
        if (!props.lastActivityAt) return false;
        const lastActivity = new Date(props.lastActivityAt);
        const sixHoursAgo = new Date(Date.now() - 6 * 60 * 60 * 1000);
        return lastActivity > sixHoursAgo;
    });

    const isWithin24Hours = computed(() => {
        if (!props.lastActivityAt) return false;
        const lastActivity = new Date(props.lastActivityAt);
        const twentyFourHoursAgo = new Date(Date.now() - 24 * 60 * 60 * 1000);
        return lastActivity > twentyFourHoursAgo;
    });

    const statusClass = computed(() => {
        if (props.isOnline || isWithin6Hours.value) return 'bg-green-500';
        if (isWithin24Hours.value) return 'bg-orange-500';
        return 'bg-gray-300';
    });

    const statusTitle = computed(() => {
        if (props.isOnline) return 'Online now';
        if (props.lastActivityAt) {
            return `Last seen ${formatDistanceToNow(new Date(props.lastActivityAt), { addSuffix: true })}`;
        }
        return 'Offline';
    });

    const statusText = computed(() => {
        if (props.isOnline) return 'Online';
        if (isWithin6Hours.value) return 'Active within 6 hours';
        if (isWithin24Hours.value) return 'Active within 24 hours';
        if (props.lastActivityAt) {
            return formatDistanceToNow(new Date(props.lastActivityAt), { addSuffix: true });
        }
        return 'Never';
    });
</script>
