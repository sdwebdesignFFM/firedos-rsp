<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ForumThread } from '../../types/forum-thread';
import { NTooltip } from 'naive-ui';

const props = defineProps<{
    threads: ForumThread[];
}>();
const emit = defineEmits<{}>();
</script>

<template>
    <ul class="flex flex-col gap-y-3">
        <li v-for="thread in props.threads" :key="thread.id">
            <Link
                class="flex cursor-pointer border border-gray-100 bg-white p-4"
                :href="route('threads.show', thread.id)">
                <div class="mr-5 h-14 w-14 bg-gray-100">
                    <!-- <img src="" alt="" class="h-full w-full" v-if="thread.user" /> -->
                </div>
                <div class="flex flex-1 flex-col space-y-2">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold hover:underline">{{ thread.title }}</h3>
                        <div class="flex items-center gap-x-4">
                            <n-tooltip trigger="hover">
                                <template #trigger>
                                    <div class="text-sm text-gray-500">
                                        <i class="fas fa-comment mr-1"></i>
                                        <span>{{ thread.posts_count }}</span>
                                    </div>
                                </template>
                                Post Count
                            </n-tooltip>
                            <div>
                                {{ thread.category?.title }}
                            </div>
                        </div>
                    </div>
                    <p class="line-clamp-2 text-sm">{{ thread.body }}</p>
                    <div class="flex items-center space-x-1 text-sm">
                        <span class="text-red-500 hover:underline">{{ thread.latest_post?.user?.name }}</span>
                        <span class="font-semibold text-gray-500">replied</span>
                        <span class="font-semibold text-gray-500">{{
                            $filters.diffForHumans(thread.latest_post?.updated_at)
                        }}</span>
                    </div>
                </div>
            </Link>
        </li>
    </ul>
</template>
