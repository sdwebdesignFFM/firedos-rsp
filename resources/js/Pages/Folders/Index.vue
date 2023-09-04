<script setup lang="ts">
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import FileAndFolderTable from './Partials/FileAndFolderTable.vue';
    import { Folder } from '@/types/folder';
    import { Head } from '@inertiajs/vue3';
    import { File } from '../../types/file';
    import { ref } from 'vue';
    import FolderModal from './Partials/FolderModal.vue';
    import ShareModal from './Partials/ShareModal.vue';
    import FileModal from './Partials/FileModal.vue';
    import Breadcrumb from './Partials/Breadcrumb.vue';
    import FileUpload from '../../Components/FileUpload.vue';
    import { NButton } from 'naive-ui';

    const props = defineProps<{
        folders: Folder[];
        folder: Folder;
        files: File[];
        isRootFolder?: boolean;
    }>();

    const fileUpload = ref<InstanceType<typeof FileUpload> | null>(null);
    const folderModal = ref<InstanceType<typeof FolderModal>>();
    const shareModal = ref<InstanceType<typeof ShareModal>>();
    const fileModal = ref<InstanceType<typeof FileModal>>();
    const downloadAnchor = ref<HTMLElement | null>(null);
    const isGridView = ref<boolean>(false);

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
        console.log('share file', file);
    }

    function uploadFile() {
        fileUpload.value?.input?.click();
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="isRootFolder ? 'Data Storage' : folder?.name" />
        <FolderModal ref="folderModal" :folder="folder" />
        <FileModal ref="fileModal" />
        <ShareModal ref="shareModal" :folder="folder" />
        <div class="flex h-full flex-1 flex-col">
            <Breadcrumb :breadcrumbs="folder?.breadcrumbs" />
            <div class="mt-4 sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <p class="mt-2 text-sm text-gray-700">
                        A list of all the users in your account including their name, title, email and role.
                    </p>
                </div>
                <div class="mt-4 flex items-center gap-x-3 sm:ml-16 sm:mt-0">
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
                </div>
            </div>
            <FileUpload
                ref="fileUpload"
                class="mt-6"
                :class="folders.length === 0 && files?.length === 0 ? 'order-last' : ''"
                :routeTo="route('folders.files.store', folder)" />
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
                v-if="!isGridView" />
        </div>
        <a ref="downloadAnchor" href="" class="hidden"></a>
    </AuthenticatedLayout>
</template>
