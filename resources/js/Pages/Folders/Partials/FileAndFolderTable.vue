<script setup lang="ts">
    import { Folder } from '@/types/folder';
    import { router } from '@inertiajs/vue3';
    import { File } from '../../../types/file';
    import FileAndFolderTableItem from './FileAndFolderTableItem.vue';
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
        'sync',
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
        const preview = document.createElement('div');
        preview.classList.add(
            'w-60',
            'relative',
            'text-sm',
            'truncate',
            'h-6',
            'bg-white',
            'rounded-md',
            'flex',
            'items-center',
            'drag-preview',
            'px-2',
            'py-1.5',
            'shadow-md'
        );
        preview.style.top = '-1000px';
        preview.style.left = '-1000px';
        preview.innerHTML = fileOrFolder.name;
        document.body.appendChild(preview);
        e.dataTransfer.setDragImage(preview, 0, 0);
        emit('internalDragStart');
    }

    function dragEnd(e: DragEvent) {
        e.preventDefault();

        const preview = document.querySelector('.drag-preview');
        preview?.remove();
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

        if (!e.dataTransfer || !e.target) {
            return;
        }

        const fileOrFolder = JSON.parse(e.dataTransfer.getData('text/plain')) as Folder | File;

        if (!fileOrFolder) {
            return;
        }

        if (fileOrFolder.id === target.id) {
            return;
        }

        if ('folder_id' in fileOrFolder && 'folder_id' in target) {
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
                    onSuccess: () => {
                        message.success('File moved successfully to ' + target.name);
                    },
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
                    onSuccess: () => {
                        message.success('Folder moved successfully');
                    },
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
    <div class="mt-8 flow-root overflow-y-auto overflow-x-hidden">
        <table class="w-full text-left">
            <thead class="bg-white">
                <tr>
                    <th
                        scope="col"
                        class="relative isolate w-8/12 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                        Name
                        <div class="absolute inset-y-0 right-full -z-10 w-screen border-b border-b-gray-200" />
                        <div class="absolute inset-y-0 left-0 -z-10 w-screen border-b border-b-gray-200" />
                    </th>
                    <th
                        scope="col"
                        class="hidden w-1/12 px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">
                        Type
                    </th>
                    <th
                        scope="col"
                        class="hidden w-1/12 px-3 py-3.5 text-left text-sm font-semibold text-gray-900 md:table-cell">
                        Who can access
                    </th>
                    <th scope="col" class="w-2/12 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                        <span v-if="folder?.onedrive_id === null">Modified</span>
                        <span v-else>Synced On</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                <FileAndFolderTableItem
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
                    @sync="$emit('sync', folder)"
                    @toggle-selection="(itemId, type) => emit('toggleSelection', itemId, type)" />
                <FileAndFolderTableItem
                    v-for="file in files"
                    draggable="true"
                    @dragstart="dragStart($event, file)"
                    @dragend="dragEnd($event)"
                    @dragover="dragOver"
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
            </tbody>
        </table>
    </div>
    <FileAndFolderMeta :item="selectedItem" :is-active-inlay-drawer="!!selectedItem" @close="closeDrawer()" />
</template>
