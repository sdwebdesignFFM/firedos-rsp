<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import FileAndFolderList from './Partials/FileAndFolderList.vue';
    import { Folder } from '@/types/folder';
    import { File } from '@/types/file';
    const props = defineProps<{
        folder: Folder;
        folders: Folder[];
        files: File[];
    }>();
</script>

<template>
    <AuthenticatedLayout>
        <FileAndFolderList :folders="folders" :folder="folder" :files="files" />
    </AuthenticatedLayout>
</template>
