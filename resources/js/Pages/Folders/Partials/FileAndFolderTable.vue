<script setup lang="ts">
    import { Folder } from '@/types/folder';
    import { Head } from '@inertiajs/vue3';
    import Breadcrumb from './Breadcrumb.vue';
    import { NButton } from 'naive-ui';
    import FileUploadVue from '@/Components/FileUpload.vue';
    import { File } from '../../../types/file';
    import { ref, inject, Ref } from 'vue';
    import FileAndFolderItem from './FileAndFolderItem.vue';
    import FolderModal from './FolderModal.vue';
    import {} from 'vue';
    import FileAndFolderMeta from './FileAndFolderMeta.vue';

    const props = defineProps<{
        folder?: Folder;
        folders: Folder[];
        files?: File[];
    }>();

    const fileUpload = ref<InstanceType<typeof FileUploadVue> | null>(null);
    const folderModal = ref<InstanceType<typeof FolderModal>>();
    const downloadAnchor = ref<HTMLElement | null>(null);
    const isActiveInlayDrawer = inject<Ref<boolean>>('isActiveInlayDrawer')!;
    const selectedItem = ref<Folder | File | null>(null);

    function download(id: number, asFolder = false) {
        if (!asFolder) {
            downloadAnchor.value?.setAttribute('href', route('files.download', id));
        } else {
            downloadAnchor.value?.setAttribute('href', route('folders.download', id));
        }
        downloadAnchor.value?.click();
    }

    function uploadFile() {
        fileUpload.value?.input?.click();
    }

    function openFolderModal() {
        folderModal.value?.showModal();
    }

    function renameFolder(folder: Folder) {
        folderModal.value?.showModal(folder);
    }

    function showMetaData(item: Folder | File, type: 'folder' | 'file') {
        if (type === 'folder') {
            selectedItem.value = item as Folder;
        } else {
            selectedItem.value = item as File;
        }
        isActiveInlayDrawer.value = true;
    }
</script>

<template>
    <Head :title="folder?.name" v-if="folder" />
    <FolderModal ref="folderModal" :folder="folder" />
    <div class="flex h-full flex-1 flex-col">
        <Breadcrumb :virtual_path="folder?.virtual_path" />
        <div class="mt-4 sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <p class="mt-2 text-sm text-gray-700">
                    A list of all the users in your account including their name, title, email and role.
                </p>
            </div>
            <div class="mt-4 flex items-center gap-x-3 sm:ml-16 sm:mt-0">
                <n-button @click="openFolderModal()">
                    <template #icon>
                        <fa-icon icon="far fa-plus" class="text-sm" />
                    </template>
                    <span>Create Folder</span>
                </n-button>
                <n-button type="primary" @click="uploadFile()">
                    <template #icon>
                        <fa-icon icon="far fa-upload" class="text-sm" />
                    </template>
                    <span>Upload</span>
                </n-button>
            </div>
        </div>
        <FileUploadVue
            ref="fileUpload"
            class="mt-6"
            :routeTo="folder ? route('folders.files.store', folder) : route('files.store')" />
        <div class="mt-8 flow-root overflow-hidden">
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
                            Modified
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <FileAndFolderItem
                        v-for="folder in folders"
                        :key="folder.id"
                        :item="folder"
                        :asFolder="true"
                        @download="download"
                        @rename="renameFolder"
                        @select="showMetaData(folder, 'folder')" />
                    <FileAndFolderItem
                        v-for="file in files"
                        :key="file.id"
                        :item="file"
                        :asFolder="false"
                        @download="download"
                        @select="showMetaData(file, 'file')" />
                </tbody>
            </table>
        </div>
        <a ref="downloadAnchor" href="" class="hidden"></a>
    </div>
    <FileAndFolderMeta :item="selectedItem" :is-active-inlay-drawer="!!selectedItem" />
</template>
