<script setup lang="ts">
    import { ForumThread } from '../../../types/forum-thread';
    import { NTooltip, NTag } from 'naive-ui';

    const props = defineProps<{
        thread: ForumThread;
    }>();
    const emit = defineEmits<{}>();
</script>

<template>
    <div class="flex items-center gap-x-4">
        <n-tooltip trigger="hover">
            <template #trigger>
                <div class="text-sm text-gray-400">
                    <fa-icon :icon="['fas', 'fa-eye']" class="mr-1" />
                    <span>{{ thread.view_count }}</span>
                </div>
            </template>
            Viewed
        </n-tooltip>
        <n-tooltip trigger="hover">
            <template #trigger>
                <div class="text-sm text-gray-400">
                    <fa-icon :icon="['fas', 'fa-comment']" class="mr-1" />
                    <span>{{ thread.posts_count }}</span>
                </div>
            </template>
            Post Count
        </n-tooltip>
        <n-tag round>{{ thread.category?.title }}</n-tag>
    </div>
</template>
