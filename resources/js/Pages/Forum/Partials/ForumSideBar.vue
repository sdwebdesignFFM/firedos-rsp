<script setup lang="ts">
    import { router } from '@inertiajs/vue3';
    import { NButton, useDialog, useMessage } from 'naive-ui';
    import { inject, onMounted, ref } from 'vue';
    import { ForumThread } from '../../../types/forum-thread';

    const props = defineProps<{
        thread?: ForumThread;
    }>();
    const emit = defineEmits(['create', 'filter']);

    const openPostForm: any = inject('openPostForm', null);
    const activeFilter = ref<string | null>(null);
    const message = useMessage();
    const dialog = useDialog();
    const filters: { value: string | null; label: string | null }[] = [
        {
            value: 'all',
            label: 'All Threads',
        },
        {
            value: 'solved',
            label: 'Solved',
        },
        {
            value: 'unsolved',
            label: 'Unsolved',
        },
        {
            value: 'no-replies',
            label: 'No Replies',
        },
        {
            value: 'popular-all-time',
            label: 'Popular all Time',
        },
        {
            value: 'most-liked',
            label: 'Most Liked',
        },
        {
            label: null,
            value: null,
        },
        {
            value: 'self-created',
            label: 'My Threads',
        },
        {
            value: 'participating',
            label: 'Participating',
        },
        {
            value: 'unpublished',
            label: 'Unpublished',
        },
    ];

    onMounted(() => {
        if (route().current() !== 'threads.index') {
            activeFilter.value = null;
            return;
        }

        const filter = route().params.filter;

        if (filter) {
            activeFilter.value = Object.keys(filter)[0];
        } else {
            activeFilter.value = 'all';
        }
    });

    function filterBy(filter: string | null) {
        if (filter === null) {
            return;
        }

        if (filter === 'all') {
            router.visit(route('threads.index'));
        } else {
            router.visit(route('threads.index', { filter: { [filter]: 1 } }));
        }
    }

    function follow() {
        router.post(
            route('threads.follow.store', props.thread?.id),
            {},
            {
                preserveScroll: true,
                onSuccess: () => {
                    message.success(
                        'You are now following this thread. You will receive notifications when someone replies.',
                        {
                            closable: true,
                        }
                    );
                },
            }
        );
    }

    function unfollow() {
        router.delete(route('threads.follow.destroy', props.thread?.id), {
            preserveScroll: true,
            onSuccess: () => {
                message.success('You are no longer following this thread.', {
                    closable: true,
                });
            },
        });
    }

    const approve = () => {
        dialog.warning({
            title: 'Approve Thread?',
            transformOrigin: 'center',
            content: 'Are you sure you want to approve this thread?',
            positiveText: 'Approve',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.patch(
                    route('threads.publish', props.thread?.id),
                    {},
                    {
                        preserveScroll: true,
                        onSuccess: () => {
                            message.success('Thread approved successfully.');
                        },
                    }
                );
            },
        });
    };
</script>

<template>
    <div class="flex flex-col gap-y-3">
        <template v-if="route().current('threads.index') || route().current('forum-categories.show')">
            <n-button type="primary" :size="'large'" @click="$emit('create')">New Discussion</n-button>
        </template>
        <template v-else>
            <n-button type="primary" class="w-full" :size="'large'" @click="openPostForm()">Reply to Thread</n-button>
            <n-button
                class="group w-full"
                :size="'large'"
                @click="approve()"
                v-if="!thread?.published_at && $can('publish threads')">
                Approve Thread
            </n-button>
            <n-button class="group w-full" :size="'large'" @click="follow()" v-if="!thread?.isFollowing">
                <fa-icon :icon="['far', 'heart']" class="mr-2 group-hover:hidden" />
                <fa-icon :icon="['fas', 'heart']" class="mr-2 hidden group-hover:flex" />
                Follow Thread
            </n-button>
            <n-button class="group w-full" :size="'large'" @click="unfollow()" v-if="thread?.isFollowing">
                <fa-icon :icon="['fas', 'heart']" class="mr-2 group-hover:hidden" />
                <fa-icon :icon="['fas', 'heart-broken']" class="mr-2 hidden group-hover:flex" />
            </n-button>
        </template>
    </div>
    <ul class="mt-6 flex flex-col gap-y-2 text-sm font-semibold">
        <li
            class="flex items-center"
            :class="[
                filter.value ? 'cursor-pointer rounded px-3 py-2 hover:bg-gray-200' : '',
                activeFilter && activeFilter === filter.value ? 'bg-gray-200' : 'hover:bg-gray-200',
            ]"
            @click="filterBy(filter.value)"
            v-for="filter in filters">
            <template v-if="filter.value">
                <span class="mr-2 h-3 w-3" :class="activeFilter === filter.value ? 'bg-red-500' : 'bg-gray-200'"></span>
                <span>{{ filter.label }}</span>
            </template>
            <template v-else>
                <span class="mx-4 my-2 h-px w-full bg-gray-200"></span>
            </template>
        </li>
    </ul>
</template>
