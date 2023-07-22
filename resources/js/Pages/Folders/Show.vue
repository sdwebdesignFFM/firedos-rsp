<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FileAndFolderList from './Partials/FileAndFolderList.vue';
import { Folder } from '@/types/Folder';
import { File } from '@/types/File';
const props = defineProps<{
    folder: Folder;
    folders: Folder[];
    // files: File[];
}>();
</script>

<template>
    <AuthenticatedLayout>
        <FileAndFolderList :folders="folders" :folder="folder" />
    </AuthenticatedLayout>
</template>
