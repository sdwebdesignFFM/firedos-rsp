<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import FileAndFolderTable from './Partials/FileAndFolderTable.vue';
    import { Folder } from '@/types/folder';
    import { Head } from '@inertiajs/vue3';
    import { File } from '../../types/file';
    const props = defineProps<{
        folders: Folder[];
        folder: Folder;
        files: File[];
    }>();
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Data Storage" />
        <FileAndFolderTable :folders="folders" :folder="folder" :files="files" :isRootFolder="true" />
    </AuthenticatedLayout>
</template>
