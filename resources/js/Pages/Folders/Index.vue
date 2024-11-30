<script setup lang="ts">
    import { Folder } from '@/types/folder';
    import { Head, useForm } from '@inertiajs/vue3';
    import { File } from '@models/file';
    import { NButton } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import Breadcrumb from './Partials/Breadcrumb.vue';
    import FileAndFolderGrid from './Partials/FileAndFolderGrid.vue';
    import FileAndFolderTable from './Partials/FileAndFolderTable.vue';
    import FileModal from './Partials/FileModal.vue';
    import FolderFileUpload from './Partials/FolderFileUpload.vue';
    import FolderModal from './Partials/FolderModal.vue';
    import MoveFileOrFolderModal from './Partials/MoveFileOrFolderModal.vue';
    import ShareModal from './Partials/ShareModal.vue';

    const props = defineProps<{
        folders: Folder[];
        folder: Folder;
        files: File[];
        isRootFolder?: boolean;
    }>();

    const form = useForm({
        files: [] as File[],
    });

    const fileUpload = ref<InstanceType<typeof FolderFileUpload> | null>(null);
    const folderModal = ref<InstanceType<typeof FolderModal>>();
    const shareModal = ref<InstanceType<typeof ShareModal>>();
    const fileModal = ref<InstanceType<typeof FileModal>>();
    const moveFileOrFolderModal = ref<InstanceType<typeof MoveFileOrFolderModal>>();
    const downloadAnchor = ref<HTMLElement | null>(null);
    const isGridView = ref<boolean>(false);
    const isDragging = ref<boolean>(false);

    onMounted(() => {
        isGridView.value = localStorage.getItem('isGridView') === 'true';
    });

    function download(id: number, asFolder = false) {
        if (!asFolder) {
            downloadAnchor.value?.setAttribute('href', route('files.download', id));
        } else {
            downloadAnchor.value?.setAttribute('href', route('folders.download', id));
        }
        downloadAnchor.value?.click();
    }

    function openFolderModal() {
        folderModal.value?.showModal();
    }

    function renameFolder(folder: Folder) {
        folderModal.value?.showModal(folder);
    }

    function renameFile(file: File) {
        fileModal.value?.showModal(file);
    }

    function shareFolder(folder: Folder) {
        shareModal.value?.showModal(folder);
    }

    function shareFile(file: File) {
        shareModal.value?.showModal(file);
    }

    function uploadFile() {
        fileUpload.value?.input?.click();
    }

    function enableGridView() {
        isGridView.value = true;
        localStorage.setItem('isGridView', 'true');
    }

    function enableTableView() {
        isGridView.value = false;
        localStorage.setItem('isGridView', 'false');
    }

    function moveFileOrFolder(item: Folder | File, type: 'folder' | 'file' = 'folder') {
        moveFileOrFolderModal.value?.open(props.folder, item, type);
    }

    const onDragOver = (event: DragEvent) => {
        event.preventDefault();
        isDragging.value = true;
    };

    const onDragLeave = (event: DragEvent) => {
        event.preventDefault();
        isDragging.value = false;
    };

    const onDrop = (event: DragEvent) => {
        event.preventDefault();
        isDragging.value = false;

        const files = event.dataTransfer?.files;
        if (files) {
            for (let i = 0; i < files.length; i++) {
                // setFile(files[i]);
            }
        }
    };

    function syncFileOrFolder(item: Folder | File) {
        console.log(item);
    }

    const setFile = (file?: File) => {
        // if (!file) {
        //     return;
        // }
        // if (form.files === null) {
        //     form.files = [];
        // }
        // form.files?.push(file);
        // form.post(props.routeTo, {
        //     preserveScroll: true,
        //     onSuccess: () => {
        //         form.reset();
        //     },
        //     onError: (err) => {
        //         form.reset();
        //         showErrorDialog(err);
        //     },
        // });
    };
</script>

<template>
    <Head :title="isRootFolder ? 'Data Storage' : folder?.name" />
    <FolderModal ref="folderModal" :folder="folder" />
    <FileModal ref="fileModal" />
    <ShareModal ref="shareModal" :folder="folder" />
    <MoveFileOrFolderModal ref="moveFileOrFolderModal" />
    <div
        class="container mx-auto flex h-full flex-1 flex-col sm:px-6 lg:px-8"
        :class="
            isDragging
                ? 'before:border-2 before:border-dashed before:border-gray-300 before:absolute before:inset-0'
                : ''
        "
        @dragover="onDragOver($event)"
        @dragleave="onDragLeave($event)"
        @drop="onDrop($event)">
        <Breadcrumb
            :breadcrumbs="folder?.breadcrumbs"
            :current-folder="folder"
            :with-menu="true"
            @download="download"
            @rename="renameFolder"
            @share="shareFolder"
            @move="moveFileOrFolder" />
        <div class="mt-4 sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <p class="mt-2 text-sm text-gray-700" v-if="isRootFolder">
                    Store, share, and manage your files easily with our cloud storage feature. Keep your documents,
                    photos, and videos secure and accessible from anywhere.
                </p>
            </div>
            <div class="mt-4 flex items-center gap-x-3 sm:ml-16 sm:mt-0">
                <div class="flex space-x-1 rounded border-gray-300 bg-gray-200 p-0.5 text-gray-400">
                    <button
                        class="rounded p-1.5"
                        :class="isGridView ? 'bg-gray-50 shadow-sm' : 'hover:bg-gray-50'"
                        matTooltip="Gallery View"
                        @click="enableGridView()">
                        <svg
                            class="h-5 w-5"
                            x-description="Heroicon name: solid/view-grid"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                            aria-hidden="true">
                            <path
                                d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                    </button>
                    <button
                        class="icon h-8 w-8 text-xl hover:bg-gray-50"
                        :class="!isGridView ? 'bg-gray-50 shadow-sm' : 'hover:bg-gray-50'"
                        @click="enableTableView()">
                        <fa-icon :icon="['far', 'fa-th-list']" class="text-xl" />
                    </button>
                </div>
                <template v-if="folder.can_write_by_user && folder.onedrive_id === null">
                    <n-button @click="openFolderModal">
                        <template #icon>
                            <fa-icon icon="far fa-plus" class="text-sm" />
                        </template>
                        <span>Create Folder</span>
                    </n-button>
                    <n-button type="primary" @click="uploadFile">
                        <template #icon>
                            <fa-icon icon="far fa-upload" class="text-sm" />
                        </template>
                        <span>Upload</span>
                    </n-button>
                </template>
            </div>
        </div>
        <FolderFileUpload
            ref="fileUpload"
            class="mt-6"
            :routeTo="route('folders.files.store', folder.id)"
            v-show="
                files.length === 0 && folders.length === 0 && folder.can_write_by_user && folder.onedrive_id === null
            ">
            <div class="mt-4 flex flex-col items-center gap-y-4">
                <span class="italic">or</span>
                <n-button @click="openFolderModal()">
                    <fa-icon :icon="['far', 'fa-plus']" class="mr-2" />
                    <span>Create New Folder</span>
                </n-button>
            </div>
        </FolderFileUpload>

        <template v-if="folders.length > 0 || files.length > 0">
            <!-- TableView -->
            <FileAndFolderTable
                :folders="folders"
                :folder="folder"
                :files="files"
                :isRootFolder="true"
                @download="download"
                @renameFile="renameFile"
                @renameFolder="renameFolder"
                @shareFile="shareFile"
                @shareFolder="shareFolder"
                @move="moveFileOrFolder"
                @sync="syncFileOrFolder"
                v-if="!isGridView" />
            <!-- GridView -->
            <FileAndFolderGrid
                :folders="folders"
                :folder="folder"
                :files="files"
                :isRootFolder="true"
                @download="download"
                @renameFile="renameFile"
                @renameFolder="renameFolder"
                @shareFile="shareFile"
                @shareFolder="shareFolder"
                @move="moveFileOrFolder"
                v-if="isGridView" />
        </template>
    </div>
    <a ref="downloadAnchor" href="" class="hidden"></a>
</template>
