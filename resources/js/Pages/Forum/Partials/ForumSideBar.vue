<script setup lang="ts">
    import { NButton, useMessage } from 'naive-ui';
    import { ForumThread } from '../../../types/forum-thread';
    import { inject, onMounted, ref } from 'vue';
    import { router } from '@inertiajs/vue3';

    const props = defineProps<{
        thread?: ForumThread;
    }>();
    const emit = defineEmits(['create', 'filter']);

    const openPostForm: any = inject('openPostForm', null);
    const activeFilter = ref<string | null>(null);
    const message = useMessage();

    onMounted(() => {
        const filter = route().params.filter;

        if (filter) {
            activeFilter.value = Object.keys(filter)[0];
        }
    });

    function filterBy(filter: string) {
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
            onSuccess: () => {
                message.success('You are no longer following this thread.', {
                    closable: true,
                });
            },
        });
    }
</script>

<template>
    <div class="flex flex-col gap-y-3">
        <template v-if="route().current('threads.index') || route().current('forumCategory.show')">
            <n-button type="primary" :size="'large'" @click="$emit('create')">New Discussion</n-button>
        </template>
        <template v-else>
            <n-button type="primary" class="w-full" :size="'large'" @click="openPostForm()">Reply to Thread</n-button>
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
            class="flex cursor-pointer items-center rounded px-3 py-2 hover:bg-gray-200"
            :class="!activeFilter ? 'bg-gray-200' : 'hover:bg-gray-200'"
            @click="filterBy('all')">
            <span class="mr-2 h-3 w-3" :class="!activeFilter ? 'bg-red-500' : 'bg-gray-200'"></span>All Threads
        </li>
        <li
            class="flex cursor-pointer items-center rounded px-3 py-2"
            :class="activeFilter === 'self-created' ? 'bg-gray-200' : 'hover:bg-gray-200'"
            @click="filterBy('self-created')">
            <span class="mr-2 h-3 w-3" :class="activeFilter === 'self-created' ? 'bg-red-500' : 'bg-gray-200'"></span>My
            Threads
        </li>
        <li
            class="flex cursor-pointer items-center rounded px-3 py-2"
            :class="activeFilter === 'popular-all-time' ? 'bg-gray-200' : 'hover:bg-gray-200'"
            @click="filterBy('popular-all-time')">
            <span
                class="mr-2 h-3 w-3"
                :class="activeFilter === 'popular-all-time' ? 'bg-red-500' : 'bg-gray-200'"></span
            >Popular all Time
        </li>
    </ul>
</template>
