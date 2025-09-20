<script setup lang="ts">
    import { Folder } from '@/types/folder';
    import { router } from '@inertiajs/vue3';
    import { File } from '../../../types/file';
    import FileAndFolderGridItem from './FileAndFolderGridItem.vue';
    import { inject, ref, Ref } from 'vue';
    import FileAndFolderMeta from './FileAndFolderMeta.vue';
    import { useMessage } from 'naive-ui';

    defineProps<{
        folder?: Folder;
        isRootFolder?: boolean;
        folders: Folder[];
        files?: File[];
        selectedItems?: Set<string>;
        isSelectionMode?: boolean;
    }>();

    const message = useMessage();
    const selectedItem = ref<Folder | File | null>(null);
    const toggleInlayDrawer = inject<(isActive: boolean) => void>('toggleInlayDrawer');
    const isActiveInlayDrawer = inject<Ref<boolean>>('isActiveInlayDrawer')!;

    const emit = defineEmits([
        'download',
        'renameFolder',
        'renameFile',
        'shareFolder',
        'shareFile',
        'move',
        'toggleSelection',
        'internalDragStart',
        'internalDragEnd',
    ]);

    function showMetaData(item: Folder | File, type: 'folder' | 'file') {
        if (type === 'folder') {
            selectedItem.value = item as Folder;
        } else {
            selectedItem.value = item as File;
        }
        isActiveInlayDrawer.value = true;
    }

    function dragStart(e: DragEvent, fileOrFolder: Folder | File) {
        if (!e.dataTransfer || !e.target) {
            return;
        }
        e.dataTransfer.setData('text/plain', JSON.stringify(fileOrFolder));
        emit('internalDragStart');
    }

    function dragEnd(e: DragEvent) {
        e.preventDefault();
        emit('internalDragEnd');
    }

    function dragOver(e: DragEvent, target?: Folder | File) {
        e.preventDefault();

        // Don't show hover effect for shared root folders
        if (target && 'is_shared_root' in target && (target as Folder).is_shared_root) {
            return;
        }

        if (e.target && (e.target as HTMLElement).tagName !== 'TR') {
            (e.target as HTMLElement).parentElement?.classList.add('bg-gray-200');
        }
    }

    function dragLeave(e: DragEvent) {
        e.preventDefault();

        if (e.target && (e.target as HTMLElement).tagName !== 'TR') {
            (e.target as HTMLElement).parentElement?.classList.remove('bg-gray-200');
        }
    }

    function drop(e: DragEvent, target: Folder | File) {
        e.preventDefault();

        if (!e.dataTransfer) {
            return;
        }

        const fileOrFolder = JSON.parse(e.dataTransfer.getData('text/plain')) as Folder | File;

        if (!fileOrFolder) {
            return;
        }

        // Prevent dropping into shared root folders
        if ('is_shared_root' in target && (target as Folder).is_shared_root) {
            message.warning('Cannot move items into shared folders');
            if (e.target && (e.target as HTMLElement).tagName !== 'TR') {
                (e.target as HTMLElement).parentElement?.classList.remove('bg-gray-200');
            }
            return;
        }

        if (e.target && (e.target as HTMLElement).tagName !== 'TR') {
            (e.target as HTMLElement).parentElement?.classList.add('bg-gray-200');
        }

        moveFileOrFolder(fileOrFolder, target);
    }

    function moveFileOrFolder(item: Folder | File, target: Folder | File) {
        if ('folder_id' in item) {
            router.put(
                route('files.update', item.id),
                {
                    name: item.name,
                    folderId: target.id,
                },
                {
                    invalidateCacheTags: ['folders'],
                    preserveScroll: true,
                }
            );
        } else {
            router.put(
                route('folders.update', item.id),
                {
                    name: item.name,
                    parentId: target.id,
                },
                {
                    invalidateCacheTags: ['folders'],
                    preserveScroll: true,
                }
            );
        }
    }

    function closeDrawer() {
        toggleInlayDrawer!(false);
        selectedItem.value = null;
    }
</script>

<template>
    <div class="mt-8 flex flex-wrap gap-4 overflow-x-hidden overflow-y-auto">
        <FileAndFolderGridItem
            v-for="folder in folders"
            draggable="true"
            @dragstart="dragStart($event, folder)"
            @dragend="dragEnd($event)"
            @dragover="dragOver($event, folder)"
            @dragleave="dragLeave"
            @drop="drop($event, folder)"
            :key="folder.id"
            :item="folder"
            :asFolder="true"
            :selected="selectedItems?.has(String(folder.id))"
            :is-selection-mode="isSelectionMode"
            @download="$emit('download', $event, true)"
            @rename="$emit('renameFolder', folder)"
            @share="$emit('shareFolder', folder)"
            @select="showMetaData(folder, 'folder')"
            @move="$emit('move', folder)"
            @toggle-selection="(itemId, type) => emit('toggleSelection', itemId, type)" />
        <FileAndFolderGridItem
            v-for="file in files"
            draggable="true"
            @dragstart="dragStart($event, file)"
            @dragend="dragEnd($event)"
            @dragover="dragOver($event, file)"
            @dragleave="dragLeave"
            @drop="drop($event, file)"
            :key="file.id"
            :item="file"
            :asFolder="false"
            :selected="selectedItems?.has(String(file.id))"
            :is-selection-mode="isSelectionMode"
            @download="$emit('download', file.id, false)"
            @rename="$emit('renameFile', file)"
            @share="$emit('shareFile', file)"
            @select="showMetaData(file, 'file')"
            @move="$emit('move', file, 'file')"
            @toggle-selection="(itemId, type) => emit('toggleSelection', itemId, type)" />
    </div>
    <FileAndFolderMeta :item="selectedItem" :is-active-inlay-drawer="!!selectedItem" @close="closeDrawer()" />
</template>
