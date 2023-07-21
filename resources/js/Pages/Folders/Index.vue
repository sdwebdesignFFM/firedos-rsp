<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FileAndFolderList from './Partials/FileAndFolderList.vue';
import { Folder } from '@/types/Folder';
const props = defineProps<{
    folders: Folder[];
}>();
</script>

<template>
    <AuthenticatedLayout>
        <FileAndFolderList :folders="folders" />
    </AuthenticatedLayout>
</template>
