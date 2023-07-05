<script setup lang="ts">
import { ref } from 'vue';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { ForumThread } from '../../types/forum-thread';
import ForumPostList from './ForumPostList.vue';
import PostForm from './PostForm.vue';
import ForumPostSideBar from './ForumPostSideBar.vue';
import { Head, useForm } from '@inertiajs/vue3';
import ThreadMeta from './ThreadMeta.vue';
import { useDiffForHumans } from '../../Composables/useDiffForHumans';

const props = defineProps<{
    thread: ForumThread;
}>();

const active = ref(false);
const parentId = ref<number | null>(null);

const form = useForm({
    parent_id: null as number | null,
    body: '',
});

function activateReplyDrawer(postId?: number) {
    active.value = true;
    parentId.value = postId ?? null;
}

function createReply(body: string) {
    form.body = body;
    form.parent_id = parentId.value;
    form.post(route('posts.store', props.thread.id), {
        preserveScroll: true,
        onSuccess: () => {
            reset();
        },
    });
}

function reset() {
    active.value = false;
    parentId.value = null;

    if (!form.parent_id) {
        window.scrollTo({
            top: document.body.scrollHeight,
            behavior: 'smooth',
        });
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="thread.title" />
        <div class="container mx-auto flex gap-x-10">
            <aside class="sticky top-24 hidden w-56 shrink-0 md:block">
                <ForumPostSideBar @reply="activateReplyDrawer()" />
            </aside>
            <section class="flex-1 lg:max-w-4xl">
                <div
                    class="relative mb-3 ml-14 flex items-center justify-between rounded bg-white py-3 pl-5 pr-6 before:absolute before:-left-8 before:top-1/2 before:block before:h-[26px] before:w-6 before:border-[3px] before:border-b-0 before:border-r-0">
                    <div class="hidden items-center gap-x-1 lg:flex">
                        <span>{{ thread.user?.name }}</span>
                        <span>started this conversation</span>
                        <span>{{ useDiffForHumans(thread.created_at) }}.</span>
                        <span>{{ thread.posts?.length }} people have replied</span>
                    </div>
                    <ThreadMeta :thread="thread" />
                </div>
                <ForumPostList :thread="thread" @reply="activateReplyDrawer($event)" />
                <button
                    class="mb-8 flex w-full cursor-pointer items-center rounded border border-dashed border-gray-500 bg-white px-12 py-8 transition-colors duration-150 ease-in-out hover:border-gray-700 hover:bg-gray-50"
                    @click="activateReplyDrawer()">
                    <span class="mr-3 h-14 w-14 bg-gray-200"></span>
                    <span>Write a reply</span>
                </button>
            </section>
        </div>
        <PostForm v-model:show="active" @reply="createReply($event)" />
    </AuthenticatedLayout>
</template>
