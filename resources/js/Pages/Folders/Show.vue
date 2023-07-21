<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Folder } from '@/types/Folder';
import { File } from '@/types/File';
import { Link } from '@inertiajs/vue3';
const props = defineProps<{
    folder: Folder;
    folders: Folder[];
    files: File[];
}>();
</script>

<template>
    <AuthenticatedLayout>
        <ul>
            <Link as="li" :href="route('folders.show', folder)" v-for="folder in folders">{{ folder.name }}</Link>
        </ul>
        <!--  -->
    </AuthenticatedLayout>
</template>
