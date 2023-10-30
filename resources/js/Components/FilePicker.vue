<script setup lang="ts">
    import { ref } from 'vue';
    import { NButton, NModal } from 'naive-ui';
    import { Folder } from '../types/folder';
    import { File } from '../types/file';
    import Breadcrumb from '../Pages/Folders/Partials/Breadcrumb.vue';
    import FileIcon from '../Pages/Folders/Partials/FileIcon.vue';

    const emit = defineEmits(['selected']);

    const showModal = ref(false);
    const currentFolder = ref<Folder | null>(null);
    const selectedFile = ref<File | null>(null);

    const folders = ref<Folder[]>([]);
    const files = ref<File[]>([]);

    function open() {
        showModal.value = true;

        fetchFolderStructure();
    }

    function close() {
        showModal.value = false;
    }

    defineExpose({
        open,
    });

    function onClose() {
        folders.value = [];
        files.value = [];
        currentFolder.value = null;
        selectedFile.value = null;
    }

    function selectFile(file: File) {
        selectedFile.value = file;
    }

    function confirm() {
        emit('selected', selectedFile.value);
        close();
    }

    function fetchFolderStructure() {
        window.axios.get(getFolderURL()).then((response) => {
            console.log(response.data);
            folders.value = response.data.folders ?? [];
            files.value = response.data.files ?? [];
        });
    }

    function getFolderURL(): string {
        if (currentFolder.value) {
            return route('folders.show', currentFolder.value.id);
        }

        return route('folders.index');
    }

    function changeFolder(folder: Folder) {
        currentFolder.value = folder;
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
        <template #header> Select File </template>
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
                        :class="currentFolder?.id === folder?.id ? 'bg-red-50' : ''"
                        v-for="folder in folders"
                        @click="changeFolder(folder)">
                        <fa-icon icon="fas fa-folders" class="mr-2 w-6 text-xl text-red-500" />
                        <span>{{ folder.name }}</span>
                    </li>
                    <li
                        class="flex cursor-pointer items-center px-3 py-2 hover:bg-gray-100"
                        :class="selectedFile?.id === file?.id ? 'bg-red-50' : ''"
                        v-for="file in files"
                        @click="selectFile(file)">
                        <FileIcon :file="file" class="mr-2 w-6 text-xl text-red-500" />
                        <span>{{ file.name }}</span>
                    </li>
                </ul>
            </div>
        </div>
        <template #action>
            <n-button @click="close()"> Cancel </n-button>
            <n-button type="primary" :disabled="!selectedFile" @click="confirm()"> Confirm </n-button>
        </template>
    </n-modal>
</template>
