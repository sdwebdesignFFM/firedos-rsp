<script setup lang="ts">
import { NButton, NDropdown, useMessage, useDialog } from 'naive-ui';

import { ForumPost } from '../../types/forum-posts';
import { ForumThread } from '../../types/forum-thread';
import { useDiffForHumans } from '../../Composables/useDiffForHumans';
import { router } from '@inertiajs/vue3';

const props = defineProps<{
    thread?: ForumThread;
    post?: ForumPost;
}>();
const emit = defineEmits(['reply']);
const message = useMessage();
const dialog = useDialog();

function handleSelect(action: 'edit' | 'delete', postId: number) {
    if (action === 'edit') {
    }
    if (action === 'delete') {
        dialog.info({
            transformOrigin: 'center',
            title: 'Delete Post?',
            positiveText: 'Delete',
            positiveButtonProps: {
                type: 'primary',
                size: 'medium',
            },
            negativeText: 'Cancel',
            negativeButtonProps: {
                type: 'tertiary',
                size: 'medium',
            },
            content: 'Are you sure you want to delete this post?',
            onPositiveClick: () => {
                router.delete(route('posts.destroy', [props.post!.forum_thread_id, postId]), {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Post deleted successfully');
                    },
                });
            },
        });
    }
}
</script>

<template>
    <div class="flex flex-col">
        <div class="group flex rounded border border-gray-100 bg-white p-4">
            <span class="mr-3 h-14 w-14 bg-gray-100"></span>
            <div class="flex w-full flex-1 flex-col">
                <h4 class="text-lg font-bold text-gray-800">{{ post?.user?.name ?? thread?.user?.name }}</h4>
                <span class="text-xs text-gray-500"
                    >Posted {{ useDiffForHumans(post?.created_at ?? thread?.created_at) }}</span
                >
                <h2 class="mt-3 w-full border border-gray-100 bg-red-50 p-2 text-xl font-semibold" v-if="thread?.title">
                    {{ thread.title }}
                </h2>
                <p class="prose mt-4 max-w-none text-sm" v-html="post?.body ?? thread?.body"></p>
                <div class="mt-4 flex items-center justify-between">
                    <div class="flex items-center gap-x-3">
                        <n-button class="">
                            <i class="far fa-thumbs-up"></i>
                        </n-button>
                        <n-button class="invisible group-hover:visible" @click="$emit('reply', post.id)" v-if="post"
                            >Reply</n-button
                        >
                    </div>
                    <n-dropdown
                        trigger="click"
                        :show-arrow="true"
                        :options="[
                            { label: 'Edit', key: post?.id },
                            { label: 'Delete', key: 'delete' },
                        ]"
                        @select="handleSelect($event, post!.id)"
                        v-if="!thread">
                        <n-button class="invisible focus:visible group-hover:visible">
                            <i class="far fa-ellipsis"></i>
                        </n-button>
                    </n-dropdown>
                </div>
            </div>
        </div>
        <div
            class="relative ml-16 mt-3 flex flex-col gap-y-3 before:absolute before:-left-10 before:top-0 before:block before:h-full before:w-[3px] before:bg-gray-200"
            v-if="post?.replies?.length !== 0">
            <div
                class="relative flex border border-gray-100 bg-white py-4 before:relative before:-left-10 before:top-12 before:block before:h-[3px] before:w-6 before:bg-gray-200"
                v-for="reply in post?.replies">
                <span class="mr-3 h-14 w-14 bg-gray-100"></span>
                <div class="flex w-full flex-1 flex-col">
                    <h4 class="text-lg font-bold text-gray-800">{{ reply?.user?.name }}</h4>
                    <span class="text-xs text-gray-500">Posted {{ useDiffForHumans(reply?.created_at) }}</span>
                    <p class="prose mt-4 max-w-none text-sm" v-html="reply?.body"></p>
                    <div class="group mt-4 flex items-center justify-between pr-4">
                        <div class="flex items-center gap-x-3">
                            <n-button class="">
                                <i class="far fa-thumbs-up"></i>
                            </n-button>
                            <n-button
                                class="invisible group-hover:visible"
                                @click="$emit('reply', post?.id)"
                                v-if="post"
                                >Reply</n-button
                            >
                        </div>
                        <n-dropdown
                            trigger="click"
                            :show-arrow="true"
                            :options="[
                                { label: 'Edit', key: 'edit' },
                                { label: 'Delete', key: 'delete' },
                            ]"
                            @select="handleSelect($event, reply.id)">
                            <n-button class="invisible focus:visible group-hover:visible">
                                <i class="far fa-ellipsis"></i>
                            </n-button>
                        </n-dropdown>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
