<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import { ref } from 'vue';
    import InputError from '../../../Components/InputError.vue';
    import { NButton, NModal } from 'naive-ui';
    import { Folder } from '../../../types/folder';
    import { File } from '../../../types/file';
    import Breadcrumb from './Breadcrumb.vue';

    const showModal = ref(false);
    const currentFolder = ref<Folder | null>(null);

    const item = ref<Folder | File | null>(null);
    const folders = ref<Folder[]>([]);
    const type = ref<'folder' | 'file'>('folder');
    const form = useForm({
        folder: null as Folder | null,
    });

    function open(folder: Folder, fileOrFolder: Folder | File, itemType: 'folder' | 'file') {
        showModal.value = true;
        currentFolder.value = folder;
        item.value = fileOrFolder;
        type.value = itemType;

        fetchFolderStructure();
    }

    function close() {
        showModal.value = false;
    }

    defineExpose({
        open,
    });

    function onClose() {
        form.reset();
        form.clearErrors();
        type.value = 'folder';
        item.value = null;
        folders.value = [];
    }

    function move() {
        // if ('folder_id' in item) {
        //     router.put(route('files.update', item.id), {
        //         name: form.folder?.name,
        //         folderId: target.id,
        //     });
        // } else {
        //     router.put(route('folders.update', item.id), {
        //         name: item.name,
        //         parentId: target.id,
        //     });
        // }
    }

    function fetchFolderStructure() {
        window.axios.get(getFolderURL()).then((response) => {
            console.log(response.data);
            if (response.data.folders?.length !== 0) {
                folders.value = response.data.folders;
            }
        });
    }

    function getFolderURL(): string {
        return route('folders.show', currentFolder.value?.id);
    }

    function changeFolder(folder: Folder) {
        console.log(folder);

        currentFolder.value = folder;
        form.folder = folder;
        fetchFolderStructure();
    }
</script>

<template>
    <n-modal
        v-model:show="showModal"
        preset="dialog"
        title="Dialog"
        transform-origin="center"
        @before-leave="onClose()">
        <template #header> Move {{ item?.name }} to ... </template>
        <div class="mt-6 flex flex-col">
            <div class="flex flex-col">
                <!-- Breadcrumbs -->
                <Breadcrumb
                    :breadcrumbs="currentFolder?.breadcrumbs"
                    size="sm"
                    :withRouting="false"
                    @select="changeFolder" />
                <ul class="mt-2">
                    <li
                        class="flex cursor-pointer items-center px-3 py-2 hover:bg-gray-100"
                        :class="form.folder?.id === folder?.id ? 'bg-red-50' : ''"
                        v-for="folder in folders"
                        @click="changeFolder(folder)">
                        <fa-icon icon="fas fa-folders" class="mr-2 w-6 text-xl text-red-500" />
                        <span>{{ folder.name }}</span>
                    </li>
                </ul>
            </div>
        </div>
        <template #action>
            <n-button @click="close()"> Cancel </n-button>
            <n-button type="primary" :disabled="!form.folder" @click="move()"> Move </n-button>
        </template>
    </n-modal>
</template>
