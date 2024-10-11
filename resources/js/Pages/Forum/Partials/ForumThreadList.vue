<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { ForumThread } from '../../../types/forum-thread';
    import { NTooltip, NTag } from 'naive-ui';
    import ThreadMeta from './ThreadMeta.vue';
    import { useDiffForHumans } from '../../../Composables/useDiffForHumans';
    import Avatar from '../../../Components/Avatar.vue';

    const props = defineProps<{
        threads: ForumThread[];
    }>();
    const emit = defineEmits<{}>();
</script>

<template>
    <ul class="flex flex-col gap-y-3">
        <li v-for="thread in props.threads" :key="thread.id">
            <Link
                class="flex cursor-pointer rounded border border-gray-200/70 bg-white p-4"
                :href="route('threads.show', thread.id)"
                prefetch>
                <Avatar class="mr-5" :size="56" :user="thread.user" />
                <div class="flex flex-1 flex-col">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <h3 class="text-xl font-semibold hover:underline">
                                <small class="mr-1.5" v-if="thread.pinned_at">[Pinned] </small>
                                {{ thread.title }}
                            </h3>
                            <n-tag class="ml-2" v-if="!thread.published_at" type="error" size="small"
                                >Waiting for approval</n-tag
                            >
                        </div>
                        <ThreadMeta :thread="thread" />
                    </div>
                    <p class="mt-3 line-clamp-2 text-sm">{{ thread.strippedBody }}</p>
                    <div class="mt-3 flex items-center space-x-1 text-xs" v-if="thread.latest_post">
                        <span class="text-red-500 hover:underline">{{
                            thread.latest_post?.user?.id === $page.props.auth.user.data.id
                                ? 'You'
                                : thread.latest_post?.user?.name
                        }}</span>
                        <span class="font-semibold text-gray-500">replied</span>
                        <span class="font-semibold text-gray-500">{{
                            useDiffForHumans(thread.latest_post?.updated_at)
                        }}</span>
                    </div>
                    <div class="mt-3 flex items-center space-x-1 text-xs" v-else>
                        <span class="text-red-500 hover:underline">{{
                            thread.user_id === $page.props.auth.user.data.id ? 'You' : thread.user?.name
                        }}</span>
                        <span class="font-semibold text-gray-500">posted</span>
                        <span class="font-semibold text-gray-500">{{ useDiffForHumans(thread.created_at) }}</span>
                    </div>
                </div>
            </Link>
        </li>
    </ul>
</template>
