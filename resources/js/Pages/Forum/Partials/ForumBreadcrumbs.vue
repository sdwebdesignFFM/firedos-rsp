<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { ForumCategory } from '../../../types/forum-category';
    import { ForumThread } from '../../../types/forum-thread';

    const props = defineProps<{
        thread?: ForumThread;
        category?: ForumCategory;
    }>();
</script>

<template>
    <div
        class="mb-8 flex w-full shrink-0 items-center border-b sticky top-16 py-4 bg-gray-100 z-10 border-gray-200 px-2 pb-4">
        <Link
            as="h2"
            :href="route('threads.index')"
            class="cursor-pointer text-xl font-bold leading-7 tracking-tight text-gray-700 hover:underline sm:truncate sm:text-xl"
            prefetch
            >Forum</Link
        >
        <span class="ml-1.5 mr-2 font-medium" v-if="thread || category">/</span>
        <Link
            as="h2"
            :href="route('forum-categories.show', { forumCategory: thread?.category?.slug ?? category?.slug })"
            class="cursor-pointer text-lg font-medium leading-7 tracking-tight text-gray-700 hover:underline sm:truncate"
            v-if="thread || category"
            prefetch>
            <span>{{ thread?.category?.title ?? category?.title }}</span>
        </Link>
        <span class="ml-1.5 mr-2 font-medium" v-if="thread">/</span>
        <h2
            :href="route('threads.index')"
            class="text-lg font-medium leading-7 tracking-tight text-gray-700 sm:truncate"
            v-if="thread">
            <span>{{ thread?.title }}</span>
        </h2>
    </div>
</template>
