<script setup lang="ts">
    import { Sheet, SheetContent, SheetHeader, SheetTitle, SheetDescription } from '@/Components/ui/sheet';
    import FileFeed from './FileFeed.vue';
    import { ref, computed, watch } from 'vue';
    import axios from 'axios';
    import type { FileFeedResponse, ActivityType } from '@/types/fileFeed';

    const props = defineProps<{
        isOpen: boolean;
    }>();

    const emit = defineEmits<{
        close: [];
    }>();

    const open = computed({
        get: () => props.isOpen,
        set: (value) => {
            if (!value) {
                emit('close');
            }
        },
    });

    // Data state
    const feedItems = ref<FileFeedResponse>({
        data: [],
        meta: {
            has_more: false,
            next_cursor: undefined,
        },
    });
    const isLoading = ref(false);
    const activityFilter = ref<'all' | ActivityType>('all');

    // Fetch data when slide-over opens
    const fetchFeedData = async () => {
        if (!props.isOpen) return;

        isLoading.value = true;
        try {
            const response = await axios.get<FileFeedResponse>(route('files.feed'), {
                params: {
                    activity_type: activityFilter.value,
                    limit: 20,
                },
            });

            feedItems.value = response.data;
        } catch (error) {
            console.error('Failed to fetch file feed:', error);
            feedItems.value = {
                data: [],
                meta: {
                    has_more: false,
                    next_cursor: undefined,
                },
            };
        } finally {
            isLoading.value = false;
        }
    };

    // Watch for when slide-over opens
    watch(
        () => props.isOpen,
        (newValue) => {
            if (newValue) {
                fetchFeedData();
            }
        }
    );

    // Watch for filter changes
    watch(activityFilter, () => {
        if (props.isOpen) {
            fetchFeedData();
        }
    });
</script>

<template>
    <Sheet v-model:open="open">
        <SheetContent side="right" class="w-[480px] sm:w-[740px] p-0 overflow-hidden !bg-white !max-w-xl">
            <SheetHeader class="px-6 py-4 border-b bg-white">
                <SheetTitle>File Feed</SheetTitle>
                <SheetDescription> Recent file activities across your organization </SheetDescription>

                <!-- Activity Type Filter -->
                <div class="flex gap-2 mt-4">
                    <button
                        @click="activityFilter = 'all'"
                        :class="[
                            'px-3 py-1 rounded-md text-sm font-medium transition-colors',
                            activityFilter === 'all'
                                ? 'bg-gray-900 text-white'
                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                        ]">
                        All
                    </button>
                    <button
                        @click="activityFilter = 'upload'"
                        :class="[
                            'px-3 py-1 rounded-md text-sm font-medium transition-colors',
                            activityFilter === 'upload'
                                ? 'bg-gray-900 text-white'
                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                        ]">
                        Uploads
                    </button>
                    <button
                        @click="activityFilter = 'share'"
                        :class="[
                            'px-3 py-1 rounded-md text-sm font-medium transition-colors',
                            activityFilter === 'share'
                                ? 'bg-gray-900 text-white'
                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                        ]">
                        Shares
                    </button>
                </div>
            </SheetHeader>

            <div class="overflow-y-auto h-[calc(100vh-140px)] bg-white">
                <div v-if="isLoading" class="flex items-center justify-center h-full">
                    <div class="text-gray-500">Loading...</div>
                </div>
                <FileFeed v-else :feed-items="feedItems" :activity-filter="activityFilter" />
            </div>
        </SheetContent>
    </Sheet>
</template>
