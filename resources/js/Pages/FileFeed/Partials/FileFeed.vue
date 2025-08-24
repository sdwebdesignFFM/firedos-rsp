<script setup lang="ts">
    import FileFeedItem from './FileFeedItem.vue';
    import { computed, onMounted } from 'vue';
    import { useFileFeed } from '@/Composables/useFileFeed';
    import { NSkeleton, NEmpty } from 'naive-ui';
    import type { FileFeedResponse, ActivityType } from '@/types/fileFeed';

    const props = defineProps<{
        feedItems: FileFeedResponse;
        activityFilter: 'all' | ActivityType;
    }>();

    const { isLoading, hasMore, observerTarget, loadMore } = useFileFeed();

    // Filter items based on activity type
    const filteredItems = computed(() => {
        if (props.activityFilter === 'all') {
            return props.feedItems.data;
        }
        return props.feedItems.data.filter((item) => item.activity_type === props.activityFilter);
    });

    // Group items by date
    const groupedItems = computed(() => {
        const groups: Record<string, any[]> = {};
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);

        filteredItems.value.forEach((item) => {
            const itemDate = new Date(item.activity_date);
            let dateKey: string;

            if (itemDate.toDateString() === today.toDateString()) {
                dateKey = 'Today';
            } else if (itemDate.toDateString() === yesterday.toDateString()) {
                dateKey = 'Yesterday';
            } else {
                dateKey = itemDate.toLocaleDateString('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: itemDate.getFullYear() !== today.getFullYear() ? 'numeric' : undefined,
                });
            }

            if (!groups[dateKey]) {
                groups[dateKey] = [];
            }
            groups[dateKey].push(item);
        });

        return groups;
    });

    // Check if item is last in the entire feed
    const isLastItem = (dateKey: string, index: number) => {
        const dateKeys = Object.keys(groupedItems.value);
        const isLastDate = dateKey === dateKeys[dateKeys.length - 1];
        const isLastInGroup = index === groupedItems.value[dateKey].length - 1;
        return isLastDate && isLastInGroup;
    };

    onMounted(() => {
        // Update hasMore based on meta
        if (props.feedItems.meta) {
            hasMore.value = props.feedItems.meta.has_more;
        }
    });
</script>

<template>
    <div class="relative">
        <!-- Empty State -->
        <div v-if="!isLoading && filteredItems.length === 0" class="p-8">
            <NEmpty description="No file activities found" />
        </div>

        <!-- Feed Items -->
        <div v-else class="flow-root">
            <!-- Grouped items -->
            <div v-for="(items, dateKey) in groupedItems" :key="dateKey">
                <!-- Date separator -->
                <div class="sticky top-0 z-10 bg-white px-6 py-2">
                    <span
                        class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-800">
                        {{ dateKey }}
                    </span>
                </div>

                <!-- Items for this date as a list -->
                <ul role="list" class="-mb-8 px-6">
                    <li v-for="(item, index) in items" :key="`${item.id}-${item.activity_type}`">
                        <FileFeedItem :item="item" :is-last="isLastItem(dateKey, index)" />
                    </li>
                </ul>
            </div>

            <!-- Loading indicator for infinite scroll -->
            <div ref="observerTarget" class="p-4">
                <div v-if="isLoading" class="space-y-4">
                    <div v-for="i in 3" :key="i" class="flex gap-4 p-4">
                        <NSkeleton height="40px" width="40px" />
                        <div class="flex-1 space-y-2">
                            <NSkeleton height="20px" width="60%" />
                            <NSkeleton height="16px" width="40%" />
                        </div>
                    </div>
                </div>
                <div v-else-if="!hasMore && filteredItems.length > 0" class="text-center text-sm text-gray-500 py-4">
                    No more activities
                </div>
            </div>
        </div>
    </div>
</template>
