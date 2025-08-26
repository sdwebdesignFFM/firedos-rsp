<script setup lang="ts">
    import { NButton } from 'naive-ui';
    import { router } from '@inertiajs/vue3';
    import { useReadableFileSize } from '@/Composables/useReadableFileSize';
    import { computed } from 'vue';
    import FileIcon from '@/Pages/Folders/Partials/FileIcon.vue';
    import type { FileFeedItem } from '@/types/fileFeed';

    const props = defineProps<{
        item: FileFeedItem;
        isLast?: boolean;
    }>();

    // Activity indicator color
    const activityColor = computed(() => {
        return props.item.activity_type === 'upload' ? 'bg-blue-500' : 'bg-green-500';
    });

    // Activity icon
    const activityIcon = computed(() => {
        return props.item.activity_type === 'upload' ? 'far fa-upload' : 'far fa-share';
    });

    function handleDownload() {
        window.location.href = props.item.download_url;
    }

    function openInFolder() {
        if (props.item.folder) {
            router.visit(route('folders.show', { folder: props.item.folder.id }));
        }
    }
</script>

<template>
    <div class="relative pb-8">
        <!-- Timeline line (hidden for last item) -->
        <span v-if="!isLast" class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true" />

        <div class="relative flex space-x-3">
            <!-- Activity icon -->
            <div>
                <span
                    :class="[activityColor, 'flex h-8 w-8 items-center justify-center rounded-full ring-8 ring-white']">
                    <fa-icon :icon="activityIcon" class="text-white" aria-hidden="true" />
                </span>
            </div>

            <!-- Content -->
            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                <div class="min-w-0 flex-1">
                    <!-- File info with icon/thumbnail -->
                    <div class="flex items-start gap-3">
                        <!-- File thumbnail or icon -->
                        <div class="flex-shrink-0">
                            <div v-if="item.thumbnail_url" class="w-10 h-10 rounded overflow-hidden bg-gray-100">
                                <img :src="item.thumbnail_url" :alt="item.name" class="w-full h-full object-cover" />
                            </div>
                            <div v-else class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center">
                                <FileIcon :file="item" class="text-gray-500 text-sm" />
                            </div>
                        </div>

                        <!-- File details -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-500">
                                <span v-if="item.actor" class="font-semibold text-gray-900">
                                    {{ item.actor.name }}
                                </span>
                                <span v-if="item.actor">
                                    {{ item.activity_type === 'upload' ? ' uploaded ' : ' shared ' }}
                                </span>
                                <span v-else>File {{ item.activity_type === 'upload' ? 'uploaded' : 'shared' }}</span>
                                <a
                                    href="#"
                                    class="font-semibold text-gray-900 hover:underline"
                                    @click.prevent="openInFolder">
                                    {{ item.name }}
                                </a>
                            </p>

                            <!-- Metadata -->
                            <p class="mt-1 text-xs text-gray-500">
                                {{ useReadableFileSize(item.size) }}
                                <span v-if="item.folder" class="mx-1">•</span>
                                <span v-if="item.folder">in {{ item.folder.name }}</span>
                            </p>

                            <!-- Quick actions -->
                            <div class="mt-2 flex items-center gap-2">
                                <NButton
                                    v-if="item.permissions.can_download"
                                    size="tiny"
                                    @click="handleDownload"
                                    quaternary>
                                    <template #icon>
                                        <fa-icon icon="far fa-download" />
                                    </template>
                                    Download
                                </NButton>

                                <!-- <NButton v-if="item.permissions.can_share" size="tiny" @click="handleShare" quaternary>
                                    <template #icon>
                                        <fa-icon icon="far fa-share" />
                                    </template>
                                    Share
                                </NButton> -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timestamp -->
                <div class="whitespace-nowrap text-right text-sm text-gray-500">
                    <time :datetime="item.activity_date">{{ item.activity_date_formatted }}</time>
                </div>
            </div>
        </div>
    </div>
</template>
