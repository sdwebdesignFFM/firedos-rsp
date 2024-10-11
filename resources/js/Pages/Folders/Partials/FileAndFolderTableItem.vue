<script setup lang="ts">
    import useDateFormat from '../../../Composables/useDateFormat';
    import { File } from '../../../types/file';
    import { Folder } from '../../../types/folder';
    import { Link } from '@inertiajs/vue3';
    import FileIcon from './FileIcon.vue';
    import FileAndFolderMenu from './FileAndFolderMenu.vue';

    const props = defineProps<{
        item: File | Folder;
        asFolder: boolean;
    }>();

    const emit = defineEmits(['download', 'rename', 'select', 'share', 'move', 'sync']);
</script>

<template>
    <tr class="group focus-within:bg-gray-200 hover:bg-gray-200" @click="$emit('select')">
        <td class="relative px-3 py-4 text-sm font-medium text-gray-900">
            <fa-icon
                icon="fas fa-folders"
                class="mr-2 w-6 text-xl text-red-500"
                v-if="asFolder && item.onedrive_id === null && item.name !== 'Synced OneDrive'" />
            <fa-icon
                icon="fas fa-cloud"
                class="mr-2 w-6 text-xl text-red-500"
                v-if="asFolder && (item.onedrive_id !== null || item.name === 'Synced OneDrive')" />
            <FileIcon :file="item as File" class="mr-2 w-6 shrink-0 text-xl text-red-500" v-if="!asFolder" />
            <Link
                @click="$event.stopPropagation()"
                class="font-semibold text-gray-900 hover:underline"
                :href="route('folders.show', (item as Folder).id)"
                v-if="asFolder"
                prefetch
                >{{ item.name }}</Link
            >
            <span class="truncate font-semibold text-gray-900 hover:underline" v-else>{{ item.name }}</span>
            <div class="absolute bottom-0 right-full h-px w-screen bg-gray-300" />
            <div class="absolute bottom-0 left-0 h-px w-screen bg-gray-300" />
        </td>
        <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">
            <span v-if="asFolder">Folder</span>
            <span v-else>File</span>
        </td>
        <td class="px-3 py-4 text-sm text-gray-500">
            <span v-if="item.shares?.length === 0">Only you</span>
            <span v-else>Shared</span>
        </td>
        <td class="relative py-3 pl-3 text-sm font-medium">
            <span class="group-focus-within:hidden group-hover:hidden">
                {{ useDateFormat(item.updated_at) }}
            </span>
            <div class="hidden focus-within:flex group-hover:flex">
                <FileAndFolderMenu
                    :item="item"
                    :asFolder="asFolder"
                    @download="$emit('download')"
                    @rename="$emit('rename')"
                    @share="$emit('share')"
                    @move="$emit('move')"
                    @sync="$emit('sync')" />
            </div>
        </td>
    </tr>
</template>
