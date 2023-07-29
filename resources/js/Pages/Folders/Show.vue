<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import FileAndFolderTable from './Partials/FileAndFolderTable.vue';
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
        <FileAndFolderTable :folders="folders" :folder="folder" :files="files" />
    </AuthenticatedLayout>
</template>
