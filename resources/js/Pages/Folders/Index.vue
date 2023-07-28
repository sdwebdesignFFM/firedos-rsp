<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import FileAndFolderList from './Partials/FileAndFolderList.vue';
    import { Folder } from '@/types/folder';
    import { Head } from '@inertiajs/vue3';
    import { File } from '../../types/file';
    const props = defineProps<{
        folders: Folder[];
        files: File[];
    }>();
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Data Storage" />
        <FileAndFolderList :folders="folders" :files="files" />
    </AuthenticatedLayout>
</template>
