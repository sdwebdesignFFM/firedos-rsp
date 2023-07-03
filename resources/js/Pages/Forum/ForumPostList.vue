<script setup lang="ts">
import { ForumThread } from '../../types/forum-thread';
import ForumPostItem from './ForumPostItem.vue';

const props = defineProps<{
    thread: ForumThread;
}>();
const emit = defineEmits(['reply']);

function onReply(postId?: number) {
    emit('reply', postId);
}
</script>

<template>
    <div></div>
    <ForumPostItem class="mb-3" :thread="thread" />
    <ul class="flex flex-col gap-y-3">
        <li class="last:mb-4" v-for="post in thread.posts" :key="post.id">
            <ForumPostItem :post="post" @reply="onReply($event)" />
        </li>
    </ul>
</template>
