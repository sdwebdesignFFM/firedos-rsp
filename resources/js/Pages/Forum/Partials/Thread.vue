<script setup lang="ts">
    import { inject } from 'vue';
    import { ForumThread } from '../../../types/forum-thread';
    import ForumPostItem from './ForumPostItem.vue';
    import Avatar from '../../../Components/Avatar.vue';
    import ForumThreadItem from './ForumThreadItem.vue';
    import { ForumCategory } from '../../../types/forum-category';

    const props = defineProps<{
        thread: ForumThread;
        categories: ForumCategory[];
    }>();
    const openPostForm: any = inject('openPostForm');
</script>

<template>
    <ForumThreadItem class="mb-3" :thread="thread" :categories="categories" />
    <ul class="flex flex-col gap-y-3">
        <li class="last:mb-4" v-for="post in thread.posts" :key="post.id">
            <ForumPostItem :post="post" :thread="thread" />
        </li>
    </ul>
    <button
        class="mb-8 flex w-full cursor-pointer items-center rounded border border-dashed border-gray-500 bg-white px-12 py-8 transition-colors duration-150 ease-in-out hover:border-gray-700 hover:bg-gray-50"
        @click="openPostForm()">
        <Avatar class="mr-3" :size="56" :user="$page.props.auth.user.data" />
        <span>Write a reply</span>
    </button>
</template>
