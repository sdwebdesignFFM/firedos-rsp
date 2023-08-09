<script setup lang="ts">
    import { Folder } from '@/types/folder';
    import { Head, Link, router } from '@inertiajs/vue3';
    import Breadcrumb from './Breadcrumb.vue';
    import { NButton } from 'naive-ui';
    import FileUploadVue from '@/Components/FileUpload.vue';
    import { File } from '../../../types/file';
    import { ref, inject, Ref } from 'vue';
    import FileAndFolderItem from './FileAndFolderItem.vue';
    import FolderModal from './FolderModal.vue';
    import FileModal from './FileModal.vue';
    import FileAndFolderMeta from './FileAndFolderMeta.vue';

    const props = defineProps<{
        folder?: Folder;
        folders: Folder[];
        files?: File[];
    }>();

    const fileUpload = ref<InstanceType<typeof FileUploadVue> | null>(null);
    const folderModal = ref<InstanceType<typeof FolderModal>>();
    const fileModal = ref<InstanceType<typeof FileModal>>();

    const downloadAnchor = ref<HTMLElement | null>(null);
    const isActiveInlayDrawer = inject<Ref<boolean>>('isActiveInlayDrawer')!;
    const toggleInlayDrawer = inject<(isActive: boolean) => void>('toggleInlayDrawer');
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

    function renameFile(file: File) {
        console.log(file);

        fileModal.value?.showModal(file);
    }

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
    }

    function dragEnd(e: DragEvent) {
        e.preventDefault();
    }

    function dragOver(e: DragEvent) {
        e.preventDefault();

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

        if (e.target && (e.target as HTMLElement).tagName !== 'TR') {
            (e.target as HTMLElement).parentElement?.classList.add('bg-gray-200');
        }

        moveFileOrFolder(fileOrFolder, target);
    }

    function moveFileOrFolder(item: Folder | File, target: Folder | File) {
        if ('folder_id' in item) {
            router.put(route('files.update', item.id), {
                name: item.name,
                folderId: target.id,
            });
        } else {
            router.put(route('folders.update', item.id), {
                name: item.name,
                parentId: target.id,
            });
        }
    }

    function closeDrawer() {
        toggleInlayDrawer!(false);
        selectedItem.value = null;
    }
</script>

<template>
    <Head :title="folder?.name" v-if="folder" />
    <FolderModal ref="folderModal" :folder="folder" />
    <FileModal ref="fileModal" />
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
                    <!-- <tr
                        class="hover:bg-gray-200"
                        v-if="folder"
                        @click="showMetaData(folder, 'folder')"
                        @drop="drop($event, folder)"
                        @dragover="dragOver"
                        @dragleave="dragLeave">
                        <td class="px-3 py-4" colspan="4">
                            <fa-icon icon="fas fa-folders" class="mr-2 w-6 text-xl text-red-500" />
                            <Link
                                @click="$event.stopPropagation()"
                                class="font-semibold text-gray-900 hover:underline"
                                :href="route('folders.show', (folder as Folder).virtual_path)"
                                >...</Link
                            >
                        </td>
                    </tr> -->
                    <FileAndFolderItem
                        v-for="folder in folders"
                        draggable="true"
                        @dragstart="dragStart($event, folder)"
                        @dragend="dragEnd($event)"
                        @dragover="dragOver"
                        @dragleave="dragLeave"
                        @drop="drop($event, folder)"
                        :key="folder.id"
                        :item="folder"
                        :asFolder="true"
                        @download="download"
                        @rename="renameFolder"
                        @select="showMetaData(folder, 'folder')" />
                    <FileAndFolderItem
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
                        @download="download"
                        @rename="renameFile"
                        @select="showMetaData(file, 'file')" />
                </tbody>
            </table>
        </div>
        <a ref="downloadAnchor" href="" class="hidden"></a>
    </div>
    <FileAndFolderMeta :item="selectedItem" :is-active-inlay-drawer="!!selectedItem" @close="closeDrawer()" />
</template>
