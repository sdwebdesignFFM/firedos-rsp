<script setup lang="ts">
    import { router, usePage } from '@inertiajs/vue3';
    import { NButton, NTooltip, useDialog, useMessage } from 'naive-ui';
    import { computed } from 'vue';
    import useDateFormat from '../../../../Composables/useDateFormat';
    import { StickyNote } from '../../../../types/sticky-note';

    const props = defineProps<{
        stickyNote: StickyNote;
    }>();
    const emit = defineEmits(['edit']);
    const message = useMessage();
    const dialog = useDialog();
    const page = usePage();

    const likedByMe = computed(() => {
        return props.stickyNote.likes?.some((like) => like.user_id === page.props.auth.user.data.id);
    });

    function edit() {
        emit('edit');
    }
    function deleteStickyNote() {
        dialog.warning({
            title: 'Delete Sticky Note',
            content: 'Are you sure you want to delete this sticky note?',
            transformOrigin: 'center',
            positiveText: 'Delete',
            positiveButtonProps: {
                type: 'primary',
                size: 'medium',
            },
            negativeButtonProps: {
                size: 'medium',
            },
            negativeText: 'Cancel',
            onPositiveClick: () => {
                router.delete(route('sticky-notes.destroy', props.stickyNote.id));
            },
        });
    }

    function toggleLike() {
        if (!likedByMe.value) {
            router.post(
                route('sticky-notes.likes.store', props.stickyNote.id),
                {},
                {
                    onSuccess: () => {
                        message.success('Post-It saved as favorite');
                    },
                }
            );
        } else {
            const like = props.stickyNote.likes?.find((like) => like.user_id === page.props.auth.user.data.id);
            router.delete(route('likes.destroy', like?.id));
            message.success('Post-It removed from favorites');
        }
    }

    function approve() {
        dialog.warning({
            title: 'Approve Post-It?',
            transformOrigin: 'center',
            content: 'Are you sure you want to approve this post-it?',
            positiveText: 'Approve',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.patch(
                    route('sticky-notes.publish', props.stickyNote.id),
                    {},
                    {
                        preserveScroll: true,
                        onSuccess: () => {
                            message.success('Post-It approved successfully.');
                        },
                    }
                );
            },
        });
    }
</script>

<template>
    <aside class="sticky top-0 hidden xl:block xl:pl-8">
        <h2 class="sr-only">Sticky Note details</h2>
        <div class="space-y-5">
            <div class="flex flex-col gap-3 md:mt-0">
                <div class="flex space-x-3">
                    <n-button type="primary" @click="edit()" v-if="$can('edit news')">Edit</n-button>
                    <n-button @click="deleteStickyNote()" v-if="$can('edit news')">
                        <fa-icon :icon="['far', 'fa-trash']" />
                    </n-button>
                    <n-tooltip trigger="hover" v-if="stickyNote.type !== 'news'">
                        <template #trigger>
                            <n-button type="tertiary" @click="toggleLike()">
                                <span v-if="likedByMe">
                                    <fa-icon :icon="['fas', 'fa-star']" class="text-yellow-500" />
                                </span>
                                <span v-else>
                                    <fa-icon :icon="['far', 'fa-star']" class="text-yellow-500" />
                                </span>
                            </n-button>
                        </template>
                        Save as favorite
                    </n-tooltip>
                </div>
                <n-button
                    class="w-full"
                    size="large"
                    @click="approve()"
                    v-if="!stickyNote.is_public && $can('publish sticky notes')">
                    Approve Post-It
                </n-button>
            </div>
            <div class="flex items-center space-x-2" v-if="stickyNote.is_public">
                <fa-icon :icon="['far', 'fa-lock-open']" class="w-5 text-green-500" />
                <span class="text-sm font-medium text-green-700">Published</span>
            </div>
            <div class="flex items-center space-x-2" v-else>
                <fa-icon :icon="['far', 'fa-lock']" class="w-5 text-yellow-500" />
                <span class="text-sm font-medium text-yellow-700">Pending Approval</span>
            </div>
            <div class="flex items-center space-x-2">
                <fa-icon :icon="['far', 'fa-comments']" class="w-5 text-gray-400" />
                <a href="#comments" class="text-sm font-medium text-gray-900 hover:underline"
                    >{{ stickyNote.comments_count }} comment<em
                        v-if="stickyNote.comments_count && stickyNote.comments_count > 1"
                        >s</em
                    ></a
                >
            </div>
            <div class="flex items-center space-x-2">
                <fa-icon :icon="['far', 'fa-calendar']" class="w-5 text-gray-400" />
                <span class="text-sm font-medium text-gray-900"
                    >Created on
                    <time :datetime="stickyNote.created_at">{{ useDateFormat(stickyNote.created_at) }}</time>
                </span>
            </div>
        </div>
        <!-- <div class="mt-6 space-y-8 border-t border-gray-200 py-6">
            <div>
                <h2 class="text-sm font-medium text-gray-500">Assignees</h2>
                <ul role="list" class="mt-3 space-y-3">
                    <li class="flex justify-start">
                        <a href="#" class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <img
                                    class="h-5 w-5 rounded-full"
                                    src="https://images.unsplash.com/photo-1520785643438-5bf77931f493?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=256&h=256&q=80"
                                    alt="" />
                            </div>
                            <div class="text-sm font-medium text-gray-900">Eduardo Benz</div>
                        </a>
                    </li>
                </ul>
            </div>
            <div>
                <h2 class="text-sm font-medium text-gray-500">Tags</h2>
                <ul role="list" class="mt-2 leading-8">
                    <li class="inline">
                        <a
                            href="#"
                            class="relative inline-flex items-center rounded-full px-2.5 py-1 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                            <div class="absolute flex flex-shrink-0 items-center justify-center">
                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500" aria-hidden="true" />
                            </div>
                            <div class="ml-3 text-xs font-semibold text-gray-900">Bug</div>
                        </a>
                        {{ ' ' }}
                    </li>
                    <li class="inline">
                        <a
                            href="#"
                            class="relative inline-flex items-center rounded-full px-2.5 py-1 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                            <div class="absolute flex flex-shrink-0 items-center justify-center">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500" aria-hidden="true" />
                            </div>
                            <div class="ml-3 text-xs font-semibold text-gray-900">Accessibility</div>
                        </a>
                        {{ ' ' }}
                    </li>
                </ul>
            </div>
        </div> -->
    </aside>
</template>
