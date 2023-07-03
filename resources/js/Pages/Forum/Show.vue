<script setup lang="ts">
import { ref } from 'vue';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { ForumThread } from '../../types/forum-thread';
import ForumPostList from './ForumPostList.vue';
import PostForm from './PostForm.vue';
import ForumPostSideBar from './ForumPostSideBar.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps<{
    thread: ForumThread;
}>();
const emit = defineEmits<{}>();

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
        <div class="mx-auto flex gap-x-10">
            <aside class="sticky top-24 shrink-0">
                <ForumPostSideBar @reply="activateReplyDrawer()" />
            </aside>
            <section class="flex-1">
                <div>Header</div>
                <ForumPostList :thread="thread" @reply="activateReplyDrawer($event)" />
                <button
                    class="mb-8 mt-6 flex w-full cursor-pointer items-center border border-dashed border-gray-500 bg-white p-8 transition-colors duration-150 ease-in-out hover:border-gray-700 hover:bg-gray-50"
                    @click="activateReplyDrawer()">
                    <span class="mr-3 h-14 w-14 bg-gray-200"></span>
                    <span>Write a reply</span>
                </button>
            </section>
        </div>
        <PostForm v-model:show="active" @reply="createReply($event)" />
    </AuthenticatedLayout>
</template>
