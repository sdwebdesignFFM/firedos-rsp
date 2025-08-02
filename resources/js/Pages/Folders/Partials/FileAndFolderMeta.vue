<script setup lang="ts">
    import useDateFormat from '@/Composables/useDateFormat';
    import { useReadableFileSize } from '@/Composables/useReadableFileSize';
    import { File } from '@/types/file';
    import { Folder } from '@/types/folder';
    import { NButton } from 'naive-ui';
    import { onMounted, onUnmounted, ref, watch } from 'vue';
    import FileIcon from './FileIcon.vue';

    const props = defineProps<{
        isActiveInlayDrawer: boolean;
        item: File | Folder | null;
    }>();

    const emit = defineEmits(['close']);

    const isMounted = ref(false);
    const isFolder = ref(false);
    const downloadAnchor = ref<HTMLElement | null>(null);

    onMounted(() => {
        isMounted.value = true;
    });

    onUnmounted(() => {
        emit('close');
    });

    watch(
        () => props.item,
        (item) => {
            // check if item is a folder or file
            if (item && item.hasOwnProperty('parent_id')) {
                isFolder.value = true;
            } else {
                isFolder.value = false;
            }
        }
    );

    function download() {
        downloadAnchor.value?.setAttribute('href', route('files.download', props.item?.id));
        downloadAnchor.value?.click();
    }
</script>

<template>
    <Teleport to="#fileAndFolderMetaDrawer" v-if="isMounted">
        <Transition
            enter-active-class="transform transition ease-in-out duration-300 sm:duration-500"
            enter-from-class="translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transform transition ease-in-out duration-300 sm:duration-500"
            leave-from-class="translate-x-0"
            leave-to-class="translate-x-full">
            <div
                class="fixed bottom-0 right-0 top-16 flex h-[calc(100vh-4rem)] w-80 bg-white shadow-xl ring-1 ring-black ring-opacity-5"
                v-if="isActiveInlayDrawer">
                <div
                    class="relative flex w-full flex-col gap-y-10 border border-gray-100 px-4 pt-6 pb-16 overflow-y-auto">
                    <button class="absolute right-4 top-4 h-5 w-5 rounded hover:bg-gray-100" @click="$emit('close')">
                        <fa-icon :icon="['far', 'fa-times']" />
                    </button>
                    <h2 class="w-10/12 break-words text-base font-semibold text-gray-900">{{ item?.name }}</h2>
                    <div class="flex justify-center">
                        <fa-icon :icon="['fas', 'fa-folders']" class="text-7xl text-red-500" v-if="isFolder" />
                        <FileIcon :file="item as File" v-if="!isFolder" class="text-7xl" />
                        <video
                            :src="(item as File)?.signed_url"
                            controls
                            preload="metadata"
                            controlsList="nodownload"
                            v-if="!isFolder && (item as File)?.mime_type.includes('video')"></video>
                    </div>
                    <span class="text-xs font-semibold uppercase text-gray-600">TAGS</span>
                    <div class="flex flex-col">
                        <span class="border-b border-gray-200 pb-1 text-xs font-semibold uppercase text-gray-600"
                            >PROPERTIES</span
                        >
                        <ul class="mt-3 flex flex-col gap-y-2">
                            <li class="flex items-center">
                                <span class="w-28 text-gray-500">Saved In:</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-28 text-gray-500">Created By:</span>
                                <span class="font-semibold flex flex-col"
                                    >{{ item?.owner?.name }} <br />
                                    <small class="text-gray-500">({{ item?.owner?.email }})</small>
                                </span>
                            </li>
                            <li class="flex items-center">
                                <span class="w-28 text-gray-500">Last Modified:</span>
                                <span class="font-semibold">{{ useDateFormat(item?.updated_at!) }}</span>
                            </li>
                            <li class="flex items-center" v-if="!isFolder">
                                <span class="w-28 text-gray-500">Size:</span>
                                <span class="font-semibold">{{ useReadableFileSize((item as File).size) }}</span>
                            </li>
                            <li class="flex items-start" v-if="!isFolder">
                                <span class="w-28 text-gray-500">Type:</span>
                                <span class="font-semibold">{{ (item as File).mime_type }}</span>
                            </li>
                        </ul>
                    </div>
                    <n-button v-if="!isFolder" @click="download()">
                        <fa-icon :icon="['far', 'fa-download']" class="mr-2" />
                        <span>Download</span>
                    </n-button>
                </div>
                <a ref="downloadAnchor" href="" class="hidden"></a>
            </div>
        </Transition>
    </Teleport>
</template>
