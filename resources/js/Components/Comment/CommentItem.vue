<script setup lang="ts">
    import { inject } from 'vue';
    import { useDiffForHumans } from '../../Composables/useDiffForHumans';
    import { Comment } from '../../types/comment';
    import Avatar from '../Avatar.vue';
    import { NButton, NDropdown, useDialog, useMessage } from 'naive-ui';
    import { router, usePage } from '@inertiajs/vue3';

    const props = defineProps<{
        comment: Comment;
    }>();
    const emit = defineEmits<{}>();

    const commentForm: any = inject('commentForm');
    const dialog = useDialog();
    const message = useMessage();
    const page = usePage();

    function toggleLike(comment: Comment) {
        const existingLike = comment.likes?.find((like) => like.user_id === page.props.auth.user.data.id);

        if (existingLike) {
            router.delete(route('likes.destroy', existingLike.id), {
                preserveScroll: true,
                onSuccess: () => {
                    message.success('Post unliked successfully');
                },
            });
        } else {
            router.post(
                route('comments.likes.store', comment.id),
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

    function handleSelect(key: 'edit' | 'delete', comment: Comment) {
        if (key === 'edit') {
            openCommentForm(comment, true);
        }

        if (key === 'delete') {
            deleteComment(comment);
        }
    }

    function openCommentForm(comment: Comment, isEditMode?: boolean) {
        commentForm(comment, isEditMode);
    }

    function deleteComment(comment: Comment) {
        dialog.warning({
            title: 'Delete Comment?',
            content: 'Are you sure you want to delete this comment?',
            transformOrigin: 'center',
            positiveText: 'Delete',
            positiveButtonProps: {
                type: 'primary',
                size: 'medium',
            },
            onPositiveClick: () => {
                router.delete(route('comments.destroy', comment.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Comment deleted successfully.');
                    },
                });
            },
            negativeButtonProps: {
                type: 'tertiary',
                size: 'medium',
            },
            negativeText: 'Cancel',
        });
    }
</script>

<template>
    <div class="flex flex-col">
        <div class="group flex rounded border border-gray-200/70 bg-white p-4">
            <Avatar class="mr-3" :size="40" :user="comment?.user" />
            <div class="flex w-full flex-1 flex-col">
                <h4 class="text-base font-bold text-gray-800">{{ comment?.user?.name }}</h4>
                <span class="text-xs text-gray-500">Posted {{ useDiffForHumans(comment?.created_at) }}</span>
                <p class="prose mt-4 max-w-none text-sm" v-html="comment?.body"></p>
                <div class="mt-4 flex items-center justify-between">
                    <div class="flex items-center gap-x-3" v-if="comment">
                        <n-button size="small" @click="toggleLike(comment)">
                            <fa-icon :icon="['far', 'fa-thumbs-up']" />
                            <span class="ml-2">{{ comment?.likes?.length ?? '' }}</span>
                        </n-button>
                        <n-button size="small" class="invisible group-hover:visible" @click="openCommentForm(comment)"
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
                        @select="handleSelect($event, comment)">
                        <n-button size="small" class="invisible focus:visible group-hover:visible">
                            <fa-icon :icon="['far', 'fa-ellipsis']" />
                        </n-button>
                    </n-dropdown>
                </div>
            </div>
        </div>
        <div
            class="relative ml-16 mt-3 flex flex-col gap-y-3 before:absolute before:-left-10 before:top-0 before:block before:h-full before:w-[3px] before:bg-gray-200"
            v-if="comment?.replies?.length !== 0">
            <div
                class="group relative flex border border-gray-200/70 bg-white py-4 before:relative before:-left-10 before:top-12 before:block before:h-[3px] before:w-6 before:bg-gray-200"
                v-for="reply in comment?.replies">
                <Avatar class="mr-3" :size="40" :user="reply?.user" />
                <div class="flex w-full flex-1 flex-col">
                    <h4 class="text-base font-bold text-gray-800">{{ reply?.user?.name }}</h4>
                    <span class="text-xs text-gray-500">Posted {{ useDiffForHumans(reply?.created_at) }}</span>
                    <p class="prose mt-4 max-w-none text-sm" v-html="reply?.body"></p>
                    <div class="mt-4 flex items-center justify-between pr-4">
                        <div class="flex items-center gap-x-3">
                            <n-button size="small" @click="toggleLike(reply)">
                                <fa-icon :icon="['far', 'fa-thumbs-up']" />
                                <span class="ml-2">{{ reply?.likes?.length ?? '' }}</span>
                            </n-button>
                            <n-button
                                size="small"
                                class="invisible group-hover:visible"
                                @click="openCommentForm(comment)"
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
                            @select="handleSelect($event, reply)">
                            <n-button size="small" class="invisible focus:visible group-hover:visible">
                                <fa-icon :icon="['far', 'fa-ellipsis']" />
                            </n-button>
                        </n-dropdown>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
