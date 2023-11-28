<script setup lang="ts">
    import { NButton, NDropdown, useMessage, useDialog } from 'naive-ui';
    import { ForumThread } from '../../../types/forum-thread';
    import { useDiffForHumans } from '../../../Composables/useDiffForHumans';
    import { router } from '@inertiajs/vue3';
    import { ref } from 'vue';
    import Avatar from '../../../Components/Avatar.vue';
    import ThreadForm from './ThreadForm.vue';
    import { ForumCategory } from '../../../types/forum-category';

    // Inputs
    const props = defineProps<{
        thread: ForumThread;
        categories: ForumCategory[];
    }>();

    // Variables
    const message = useMessage();
    const dialog = useDialog();
    const isActive = ref(false);

    // Methods
    function handleSelect(action: 'edit' | 'delete', thread: ForumThread) {
        if (action === 'edit') {
            editPost(thread);
        }

        if (action === 'delete') {
            deleteThread(thread);
        }
    }

    function editPost(postOrReply?: ForumThread) {
        if (!postOrReply) {
            return;
        }

        isActive.value = true;
    }

    function deleteThread(thread: ForumThread) {
        dialog.info({
            transformOrigin: 'center',
            title: 'Delete Thread?',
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
            content: 'Are you sure you want to delete this thread? All replies will be deleted as well.',
            onPositiveClick: () => {
                router.delete(route('threads.destroy', thread.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Thread deleted successfully.');
                    },
                });
            },
        });
    }
</script>

<template>
    <div class="flex flex-col">
        <div class="group flex rounded border border-gray-200/70 bg-white p-4 pr-6">
            <Avatar class="mr-3" :size="56" :user="thread?.user" />
            <div class="flex w-full flex-1 flex-col">
                <h4 class="text-base font-bold text-gray-800">{{ thread?.user?.name }}</h4>
                <span class="text-xs text-gray-500">Posted {{ useDiffForHumans(thread?.created_at) }}</span>
                <h2 class="mt-3 w-full border border-gray-100 bg-red-50 p-2 text-xl font-semibold" v-if="thread?.title">
                    {{ thread.title }}
                </h2>
                <p class="prose mt-4 max-w-none text-sm" v-html="thread?.body"></p>
                <div class="mt-4 flex items-center justify-end">
                    <n-dropdown
                        trigger="click"
                        :show-arrow="true"
                        :options="[
                            { label: 'Edit', key: 'edit' },
                            { label: 'Delete', key: 'delete' },
                        ]"
                        @select="handleSelect($event, thread)">
                        <n-button class="invisible focus:visible group-hover:visible">
                            <fa-icon :icon="['far', 'fa-ellipsis']" />
                        </n-button>
                    </n-dropdown>
                </div>
            </div>
        </div>
        <ThreadForm v-model:show="isActive" :thread="thread" :categories="categories" />
    </div>
</template>
