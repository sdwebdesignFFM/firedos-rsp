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

    const isRecent = computed(() => {
        if (!props.lastActivityAt) return false;
        const lastActivity = new Date(props.lastActivityAt);
        const fiveMinutesAgo = new Date(Date.now() - 5 * 60 * 1000);
        return lastActivity > fiveMinutesAgo;
    });

    const statusClass = computed(() => {
        if (props.isOnline) return 'bg-green-500';
        if (isRecent.value) return 'bg-yellow-500';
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
        if (isRecent.value) return 'Recently active';
        if (props.lastActivityAt) {
            return formatDistanceToNow(new Date(props.lastActivityAt), { addSuffix: true });
        }
        return 'Never';
    });
</script>
