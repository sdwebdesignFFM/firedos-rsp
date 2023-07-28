<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import FileAndFolderList from './Partials/FileAndFolderList.vue';
    import { Folder } from '@/types/folder';
    import { Head } from '@inertiajs/vue3';
    const props = defineProps<{
        folders: Folder[];
    }>();
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Data Storage" />
        <FileAndFolderList :folders="folders" />
    </AuthenticatedLayout>
</template>
