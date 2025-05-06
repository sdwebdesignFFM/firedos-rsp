<script setup lang="ts">
    import { computed } from 'vue';
    import { File } from '../../../types/file';

    const props = defineProps<{
        file: File;
    }>();

    const hasThumbnail = computed(() => {
        return ['jpg', 'jpeg', 'png', 'gif', 'pdf'].includes(props.file.extension);
    });

    const icon = computed(() => {
        switch (props.file.extension) {
            case 'pdf':
                return 'fa-file-pdf';
            case 'doc':
            case 'docx':
                return 'fa-file-word';
            case 'xls':
            case 'xlsx':
                return 'fa-file-excel';
            case 'ppt':
            case 'pptx':
                return 'fa-file-powerpoint';
            case 'zip':
            case 'rar':
                return 'fa-file-archive';
            case 'mp3':
            case 'wav':
                return 'fa-file-audio';
            case 'mp4':
            case 'mov':
            case 'avi':
                return 'fa-file-video';
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
                return 'fa-file-image';
            default:
                return 'fa-file';
        }
    });
</script>

<template>
    <fa-icon :icon="['far', icon]" v-if="!hasThumbnail" />
    <img :src="file.thumbnail_url" class="inline-block max-h-full border border-gray-200 rounded-sm" alt="" v-else />
</template>
