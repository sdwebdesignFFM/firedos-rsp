<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Folder } from '@/types/Folder';
import { File } from '@/types/File';
import { Link } from '@inertiajs/vue3';
const props = defineProps<{
    folder: Folder;
    folders: Folder[];
    // files: File[];
}>();
</script>

<template>
    <AuthenticatedLayout>
        <ul class="flex flex-col gap-y-3">
            <Link
                as="li"
                class="flex cursor-pointer flex-col hover:underline"
                :href="route('folders.show', childFolder.virtual_path)"
                v-for="childFolder in folders"
                >{{ childFolder.name }} <span>{{ childFolder.virtual_path }}</span></Link
            >
        </ul>
        <!--  -->
    </AuthenticatedLayout>
</template>
