<script setup lang="ts">
import { NButton } from 'naive-ui';
import { ForumThread } from '../../../types/forum-thread';
import { inject } from 'vue';

const props = defineProps<{
    thread?: ForumThread;
}>();
const openPostForm: any = inject('openPostForm');
</script>

<template>
    <div class="flex flex-col gap-y-3">
        <n-button type="primary" class="w-full" :size="'large'" @click="openPostForm()">Reply to Thread</n-button>
        <n-button class="w-full" :size="'large'" @click="$emit('reply')">Follow Thread</n-button>
    </div>
</template>
