<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ForumThread } from '../../types/forum-thread';
import { NTooltip } from 'naive-ui';
import ThreadMeta from './ThreadMeta.vue';
import { useDiffForHumans } from '../../Composables/useDiffForHumans';

const props = defineProps<{
    threads: ForumThread[];
}>();
const emit = defineEmits<{}>();
</script>

<template>
    <ul class="flex flex-col gap-y-3">
        <li v-for="thread in props.threads" :key="thread.id">
            <Link
                class="flex cursor-pointer rounded border border-gray-100 bg-white p-4"
                :href="route('threads.show', thread.id)">
                <div class="mr-5 h-14 w-14 bg-gray-100">
                    <!-- <img src="" alt="" class="h-full w-full" v-if="thread.user" /> -->
                </div>
                <div class="flex flex-1 flex-col">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold hover:underline">{{ thread.title }}</h3>
                        <ThreadMeta :thread="thread" />
                    </div>
                    <p class="mt-3 line-clamp-2 text-sm">{{ thread.body }}</p>
                    <div class="mt-3 flex items-center space-x-1 text-sm" v-if="thread.latest_post">
                        <span class="text-red-500 hover:underline">{{ thread.latest_post?.user?.name }}</span>
                        <span class="font-semibold text-gray-500">replied</span>
                        <span class="font-semibold text-gray-500">{{
                            useDiffForHumans(thread.latest_post?.updated_at)
                        }}</span>
                    </div>
                    <div class="mt-3 flex items-center space-x-1 text-sm" v-else>
                        <span class="text-red-500 hover:underline">{{ thread.user?.name }}</span>
                        <span class="font-semibold text-gray-500">posted</span>
                        <span class="font-semibold text-gray-500">{{ useDiffForHumans(thread.created_at) }}</span>
                    </div>
                </div>
            </Link>
        </li>
    </ul>
</template>
