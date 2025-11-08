<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import { computed, ref } from 'vue';
    import { NButton, NModal, useMessage } from 'naive-ui';
    import { Folder } from '../../../types/folder';
    import { File } from '../../../types/file';
    import Breadcrumb from './Breadcrumb.vue';

    const showModal = ref(false);
    const message = useMessage();
    const startingFolder = ref<Folder | null>(null);

    const selectedFolder = ref<Folder | null>(null);

    const itemToMove = ref<Folder | File | null>(null);
    const folders = ref<Folder[]>([]);
    const type = ref<'folder' | 'file'>('folder');

    // TODO: temp fix for Folder | null type: https://github.com/inertiajs/inertia/pull/2181
    const form = useForm({
        targetFolder: null as any,
    });

    const open = (folder: Folder, fileOrFolder: Folder | File, itemType: 'folder' | 'file') => {
        showModal.value = true;
        startingFolder.value = folder;
        selectedFolder.value = folder;
        itemToMove.value = fileOrFolder;
        type.value = itemType;

        fetchFolderStructure(startingFolder.value);
    };

    const itemIsFolder = computed(() => {
        return type.value === 'folder';
    });

    const close = () => {
        showModal.value = false;
    };

    defineExpose({
        open,
    });

    const onClose = () => {
        form.reset();
        form.clearErrors();
        type.value = 'folder';
        itemToMove.value = null;
        folders.value = [];
    };

    const move = () => {
        if (!itemToMove.value) {
            return;
        }

        if ('folder_id' in itemToMove.value) {
            router.put(
                route('files.update', itemToMove.value.id),
                {
                    name: itemToMove.value?.name,
                    folderId: selectedFolder.value?.id,
                },
                {
                    invalidateCacheTags: ['folders'],
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('File moved successfully to ' + selectedFolder.value?.name);
                        close();
                    },
                }
            );
        } else {
            router.put(
                route('folders.update', itemToMove.value.id),
                {
                    name: itemToMove.value.name,
                    parentId: selectedFolder.value?.id,
                },
                {
                    invalidateCacheTags: ['folders'],
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Folder moved successfully');
                        close();
                        router.reload();
                    },
                }
            );
        }
    };

    function fetchFolderStructure(folder?: Folder) {
        window.axios.get(getFolderURL(folder)).then((response) => {
            folders.value = response.data.folders ?? [];
            selectedFolder.value = response.data.folder;
            form.targetFolder = response.data.folder;
        });
    }

    function getFolderURL(folder?: Folder): string {
        const baseURL = !folder ? route('folders.index') : route('folders.show', folder.id);

        // Append moving_folder_id query param when moving a folder (not a file)
        if (itemIsFolder.value && itemToMove.value) {
            const separator = baseURL.includes('?') ? '&' : '?';
            return `${baseURL}${separator}moving_folder_id=${itemToMove.value.id}`;
        }

        return baseURL;
    }

    function changeFolder(folder?: Folder) {
        if (folder?.id === itemToMove.value?.id) {
            return;
        }

        if (folder) {
            form.targetFolder = folder;
            selectedFolder.value = folder;
        }

        fetchFolderStructure(folder);
    }
</script>

<template>
    <n-modal v-model:show="showModal" preset="dialog" title="Dialog" transform-origin="center" @after-leave="onClose()">
        <template #header> Move {{ itemToMove?.name }} to ... </template>
        <div class="mt-6 flex flex-col">
            <div class="flex flex-col">
                <!-- Breadcrumbs -->
                <Breadcrumb
                    :breadcrumbs="selectedFolder?.breadcrumbs"
                    size="sm"
                    :withRouting="false"
                    @select="changeFolder" />
                <ul class="mt-2">
                    <template v-for="folder in folders" :key="folder.id">
                        <li
                            class="flex items-center px-3 py-2 hover:bg-gray-100"
                            :class="[
                                form.targetFolder?.id === folder?.id ? 'bg-red-50' : '',
                                itemToMove?.id === folder.id || folder.is_shared_root ? 'cursor-not-allowed opacity-50' : 'cursor-pointer',
                            ]"
                            @click="!folder.is_shared_root && changeFolder(folder)"
                            v-if="!itemIsFolder || folder.id !== itemToMove?.id">
                            <fa-icon icon="fas fa-folders" class="mr-2 w-6 text-xl text-red-500" />
                            <span>{{ folder.name }}</span>
                            <span v-if="folder.is_shared_root" class="ml-auto text-xs text-gray-500">(Shared - cannot move here)</span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
        <template #action>
            <n-button @click="close()"> Cancel </n-button>
            <n-button
                type="primary"
                :disabled="!form.targetFolder || form.targetFolder?.id === itemToMove?.id"
                @click="move()">
                Move
            </n-button>
        </template>
    </n-modal>
</template>
