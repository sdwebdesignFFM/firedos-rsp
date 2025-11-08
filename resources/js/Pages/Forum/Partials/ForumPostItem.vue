<script setup lang="ts">
    import { NButton, NDropdown, useMessage, useDialog } from 'naive-ui';
    import { ForumPost } from '../../../types/forum-posts';
    import { useDiffForHumans } from '../../../Composables/useDiffForHumans';
    import { router, usePage } from '@inertiajs/vue3';
    import { inject } from 'vue';
    import Avatar from '../../../Components/Avatar.vue';
    import { ForumThread } from '../../../types/forum-thread';
    import { computed } from 'vue';

    // Inputs
    const props = defineProps<{
        post?: ForumPost;
        thread: ForumThread;
    }>();

    // Variables
    const openPostForm: any = inject('openPostForm');
    const message = useMessage();
    const dialog = useDialog();
    const page = usePage();
    const isSolution = computed(() => props.thread.solution_id === props.post?.id);

    // Methods
    function handleSelect(action: 'edit' | 'delete', postOrReply?: ForumPost) {
        if (action === 'edit') {
            editPost(postOrReply);
        }

        if (action === 'delete') {
            deletePost(postOrReply);
        }
    }

    function editPost(postOrReply?: ForumPost) {
        if (!postOrReply) {
            return;
        }

        openPostForm(postOrReply, true);
    }

    function deletePost(postOrReply?: ForumPost) {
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
                router.delete(route('posts.destroy', [props.post!.forum_thread_id, postOrReply!.id]), {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Post deleted successfully');
                    },
                });
            },
        });
    }

    function toggleLike(postOrReply?: ForumPost) {
        if (!postOrReply) {
            return;
        }

        const existingLike = postOrReply.likes?.find((like) => like.user_id === page.props.auth.user.data.id);
        if (existingLike) {
            router.delete(route('likes.destroy', existingLike.id), {
                preserveScroll: true,
                onSuccess: () => {
                    message.success('Post unliked successfully');
                },
            });
        } else {
            router.post(
                route('posts.likes.store', postOrReply.id),
                {},
                {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Post liked successfully');
                    },
                }
            );
        }
    }

    function toggleSolved(post?: ForumPost) {
        if (!post) {
            return;
        }

        const isSolution = post.id === props.thread.solution_id;
        router.post(
            route('threads.solution.store', props.thread?.id),
            { post_id: isSolution ? null : post.id },
            {
                preserveScroll: true,
                onSuccess: () => {
                    message.success(isSolution ? 'Post unsolved successfully' : 'Post solved successfully');
                },
            }
        );
    }
</script>

<template>
    <div class="flex flex-col">
        <div
            :id="`post-${post?.id}`"
            class="group relative flex rounded bg-white p-4 transition-all duration-300"
            :class="isSolution ? 'border-2 border-gray-700' : 'border border-gray-200/70'">
            <div
                class="absolute right-0 top-0 rounded-bl-md bg-gray-700 px-3 py-1 text-sm text-white"
                v-if="isSolution">
                Best Answer
            </div>
            <Avatar class="mr-3" :size="56" :user="post?.user" />
            <div class="flex w-full flex-1 flex-col">
                <h4 class="text-base font-bold text-gray-800">{{ post?.user?.name }}</h4>
                <span class="text-xs text-gray-500">Posted {{ useDiffForHumans(post?.created_at) }}</span>

                <p class="prose mt-4 max-w-none text-sm" v-html="post?.body"></p>
                <div class="mt-4 flex items-center justify-between">
                    <div class="flex items-center gap-x-3" v-if="post">
                        <n-button class="" @click="toggleLike(post)">
                            <fa-icon :icon="['far', 'fa-thumbs-up']" />
                            <span class="ml-2">{{ post?.likes?.length ?? '' }}</span>
                        </n-button>
                        <n-button class="invisible group-hover:visible" @click="openPostForm(post)">Reply</n-button>
                        <n-button
                            class="invisible group-hover:visible"
                            @click="toggleSolved(post)"
                            v-if="thread.user_id === $page.props.auth.user.data.id || $page.props.auth.user.data.role === 'admin'">
                            <span v-if="!isSolution">Mark as Solution</span>
                            <span v-else>Unmark as Solution</span>
                        </n-button>
                    </div>
                    <n-dropdown
                        trigger="click"
                        :show-arrow="true"
                        :options="[
                            { label: 'Edit', key: 'edit' },
                            { label: 'Delete', key: 'delete' },
                        ]"
                        @select="handleSelect($event, post)">
                        <n-button class="invisible focus:visible group-hover:visible">
                            <fa-icon :icon="['far', 'fa-ellipsis']" />
                        </n-button>
                    </n-dropdown>
                </div>
            </div>
        </div>
        <div
            class="relative ml-16 mt-3 flex flex-col gap-y-3 before:absolute before:-left-10 before:top-0 before:block before:h-full before:w-[3px] before:bg-gray-200"
            v-if="post?.replies?.length !== 0">
            <div
                :id="`post-${reply.id}`"
                class="group relative flex bg-white py-4 before:relative before:-left-10 before:top-12 before:block before:h-[3px] before:w-6 before:bg-gray-200"
                :class="reply.id === thread.solution_id ? 'border-2 border-gray-700' : 'border border-gray-200/70'"
                v-for="reply in post?.replies">
                <div
                    class="absolute right-0 top-0 rounded-bl-md bg-gray-700 px-3 py-1 text-sm text-white"
                    v-if="reply.id === thread.solution_id">
                    Best Answer
                </div>
                <Avatar class="mr-3" :size="56" :user="reply?.user" />
                <div class="flex w-full flex-1 flex-col">
                    <h4 class="text-base font-bold text-gray-800">{{ reply?.user?.name }}</h4>
                    <span class="text-xs text-gray-500">Posted {{ useDiffForHumans(reply?.created_at) }}</span>
                    <p class="prose mt-4 max-w-none text-sm" v-html="reply?.body"></p>
                    <div class="mt-4 flex items-center justify-between pr-4">
                        <div class="flex items-center gap-x-3">
                            <n-button class="" @click="toggleLike(reply)">
                                <fa-icon :icon="['far', 'fa-thumbs-up']" />
                                <span class="ml-2">{{ reply?.likes?.length ?? '' }}</span>
                            </n-button>
                            <n-button class="invisible group-hover:visible" @click="openPostForm(post)" v-if="post"
                                >Reply</n-button
                            >
                            <n-button
                                class="invisible group-hover:visible"
                                @click="toggleSolved(reply)"
                                v-if="thread.user_id === $page.props.auth.user.data.id || $page.props.auth.user.data.role === 'admin'">
                                <span v-if="reply.id !== thread.solution_id">Mark as Solution</span>
                                <span v-else>Unmark as Solution</span>
                            </n-button>
                        </div>
                        <n-dropdown
                            trigger="click"
                            :show-arrow="true"
                            :options="[
                                { label: 'Edit', key: 'edit' },
                                { label: 'Delete', key: 'delete' },
                            ]"
                            @select="handleSelect($event, reply)">
                            <n-button class="invisible focus:visible group-hover:visible">
                                <fa-icon :icon="['far', 'fa-ellipsis']" />
                            </n-button>
                        </n-dropdown>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
