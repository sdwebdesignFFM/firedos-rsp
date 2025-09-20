<script setup lang="ts">
    import { Folder } from '@/types/folder';
    import { Head } from '@inertiajs/vue3';
    import { File } from '@models/file';
    import { NButton } from 'naive-ui';

    import { onMounted, ref, computed } from 'vue';
    import { router } from '@inertiajs/vue3';
    import Breadcrumb from './Partials/Breadcrumb.vue';
    import FileAndFolderGrid from './Partials/FileAndFolderGrid.vue';
    import FileAndFolderTable from './Partials/FileAndFolderTable.vue';
    import FileModal from './Partials/FileModal.vue';
    import FolderFileUpload from './Partials/FolderFileUpload.vue';
    import FolderModal from './Partials/FolderModal.vue';
    import MoveFileOrFolderModal from './Partials/MoveFileOrFolderModal.vue';
    import ShareModal from './Partials/ShareModal.vue';
    import FileFeedSlideOver from '../FileFeed/Partials/FileFeedSlideOver.vue';
    import { NInput } from 'naive-ui';
    import FontAwesomeIcon from '@/Layouts/font-awesome-icons';

    const props = defineProps<{
        folders: Folder[];
        folder: Folder;
        files: File[];
        isRootFolder?: boolean;
    }>();

    const fileUpload = ref<InstanceType<typeof FolderFileUpload> | null>(null);
    const folderModal = ref<InstanceType<typeof FolderModal>>();
    const shareModal = ref<InstanceType<typeof ShareModal>>();
    const fileModal = ref<InstanceType<typeof FileModal>>();
    const moveFileOrFolderModal = ref<InstanceType<typeof MoveFileOrFolderModal>>();
    const downloadAnchor = ref<HTMLElement | null>(null);
    const isGridView = ref<boolean>(false);
    const isDragging = ref<boolean>(false);
    const isUploading = ref<boolean>(false);
    const isFileFeedOpen = ref<boolean>(false);

    const selectedItems = ref<Set<string>>(new Set());
    const isSelectionMode = ref<boolean>(false);
    const isInternalDrag = ref<boolean>(false);

    onMounted(() => {
        isGridView.value = localStorage.getItem('isGridView') === 'true';
    });

    const isSharedRootFolder = computed(() => {
        return props.folder.is_shared_root;
    });

    function download(id: number, asFolder = false) {
        if (!asFolder) {
            downloadAnchor.value?.setAttribute('href', route('files.download', id));
        } else {
            downloadAnchor.value?.setAttribute('href', route('folders.download', id));
        }
        downloadAnchor.value?.click();
    }

    function bulkDownload() {
        const selectedFileIds = Array.from(selectedItems.value);

        if (selectedFileIds.length === 0) {
            return;
        }

        downloadAnchor.value?.setAttribute('href', route('files.bulk-download', { file_ids: selectedFileIds }));
        downloadAnchor.value?.click();

        clearSelection();
    }

    function toggleFileSelection(itemId: string, type: 'folder' | 'file') {
        if (type === 'folder') {
            return;
        }

        if (selectedItems.value.has(itemId)) {
            selectedItems.value.delete(itemId);
        } else {
            selectedItems.value.add(itemId);
        }

        // Enable selection mode if we have selections
        if (selectedItems.value.size > 0 && !isSelectionMode.value) {
            isSelectionMode.value = true;
        } else if (selectedItems.value.size === 0 && isSelectionMode.value) {
            isSelectionMode.value = false;
        }
    }

    function clearSelection() {
        selectedItems.value.clear();
        isSelectionMode.value = false;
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

    function openFileFeed() {
        isFileFeedOpen.value = true;
    }

    function closeFileFeed() {
        isFileFeedOpen.value = false;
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

    const onDragEnter = (event: DragEvent) => {
        event.preventDefault();
        event.stopPropagation();
        // Only show upload overlay for external file drags, not internal drag operations
        if (!isInternalDrag.value) {
            isDragging.value = true;
        }
    };

    const onDragOver = (event: DragEvent) => {
        event.preventDefault();
        event.stopPropagation();
        // Only show upload overlay for external file drags, not internal drag operations
        if (!isInternalDrag.value) {
            isDragging.value = true;
        }
    };

    const onDragLeave = (event: DragEvent) => {
        event.preventDefault();
        event.stopPropagation();
        // Only set isDragging to false if we're leaving the container
        // and not entering a child element
        const rect = (event.currentTarget as HTMLElement).getBoundingClientRect();
        const x = event.clientX;
        const y = event.clientY;

        if (x <= rect.left || x >= rect.right || y <= rect.top || y >= rect.bottom) {
            isDragging.value = false;
        }
    };

    const onInternalDragStart = () => {
        isInternalDrag.value = true;
    };

    const onInternalDragEnd = () => {
        isInternalDrag.value = false;
    };

    // Navigate to search page with context
    const goToSearch = () => {
        const params: any = {};

        // If not in root folder, add folder context
        if (!props.isRootFolder && props.folder.id) {
            params.folder_id = props.folder.id;
            params.folder_name = props.folder.name;
        }

        router.visit(route('search.index', params));
    };
</script>

<template>
    <Head :title="isRootFolder ? 'Data Storage' : folder?.name" />
    <FolderModal ref="folderModal" :folder="folder" />
    <FileModal ref="fileModal" />
    <ShareModal ref="shareModal" :folder="folder" />
    <MoveFileOrFolderModal ref="moveFileOrFolderModal" />
    <div
        class="container mx-auto flex h-full flex-1 flex-col sm:px-6 lg:px-8 relative"
        @dragenter="onDragEnter($event)"
        @dragover="onDragOver($event)"
        @dragleave="onDragLeave($event)"
        @drop.prevent="isDragging = false">
        <Breadcrumb
            :breadcrumbs="folder?.breadcrumbs"
            :current-folder="folder"
            :with-menu="true"
            @download="download"
            @rename="renameFolder"
            @share="shareFolder"
            @move="moveFileOrFolder" />

        <!-- Search Bar Trigger -->
        <div class="mt-4">
            <div class="search-trigger cursor-pointer" @click="goToSearch">
                <n-input
                    :placeholder="isRootFolder ? 'Search for keywords, people, and tags' : `Search in ${folder.name}`"
                    size="large"
                    readonly
                    class="cursor-pointer"
                    @focus="goToSearch">
                    <template #prefix>
                        <font-awesome-icon icon="fa-regular fa-search" class="text-gray-400" />
                    </template>
                </n-input>
            </div>
        </div>

        <div class="mt-4 sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <p class="mt-2 text-sm text-gray-700" v-if="isRootFolder">
                    Store, share, and manage your files easily with our cloud storage feature. Keep your documents,
                    photos, and videos secure and accessible from anywhere.
                </p>
            </div>
            <div class="mt-4 flex items-center gap-x-3 sm:ml-16 sm:mt-0">
                <NButton @click="openFileFeed" secondary>
                    <fa-icon icon="fa-solid fa-clock-rotate-left" />
                </NButton>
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
                <template
                    v-if="
                        !isSharedRootFolder &&
                        (folder.can_write_by_user || (folder.can_delete_by_user && folder.onedrive_id === null))
                    ">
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

        <!-- Selection Toolbar -->
        <Transition
            enter-active-class="transition-all duration-300 ease-out"
            enter-from-class="opacity-0 transform -translate-y-2 scale-95"
            enter-to-class="opacity-100 transform translate-y-0 scale-100"
            leave-active-class="transition-all duration-200 ease-in"
            leave-from-class="opacity-100 transform translate-y-0 scale-100"
            leave-to-class="opacity-0 transform -translate-y-2 scale-95">
            <div
                v-if="selectedItems.size > 0"
                class="mt-3 flex items-center justify-between bg-white border border-gray-200 rounded-lg px-4 py-3 shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center space-x-2">
                        <fa-icon icon="far fa-check-square" class="text-sm text-gray-600" />
                        <span class="text-sm font-medium text-gray-900">
                            {{ selectedItems.size }} file{{ selectedItems.size !== 1 ? 's' : '' }} selected
                        </span>
                    </div>
                    <div class="h-4 w-px bg-gray-300"></div>
                    <span class="text-sm text-gray-500"> Ready for bulk download </span>
                </div>
                <div class="flex items-center space-x-2">
                    <n-button size="small" @click="clearSelection">
                        <template #icon>
                            <fa-icon icon="far fa-times" class="text-sm" />
                        </template>
                        <span>Clear Selection</span>
                    </n-button>
                    <n-button size="small" type="primary" @click="bulkDownload">
                        <template #icon>
                            <fa-icon icon="far fa-download" class="text-sm" />
                        </template>
                        <span>Download {{ selectedItems.size }} file{{ selectedItems.size !== 1 ? 's' : '' }}</span>
                    </n-button>
                </div>
            </div>
        </Transition>
        <FolderFileUpload
            ref="fileUpload"
            :class="{
                'absolute inset-0 z-40 bg-white/50 backdrop-blur-sm':
                    (isDragging || isUploading) && (files.length > 0 || folders.length > 0) && !isInternalDrag,
                'mt-6': files.length === 0 && folders.length === 0,
                hidden: (!isDragging && !isUploading && (files.length > 0 || folders.length > 0)) || isInternalDrag,
            }"
            :folderId="folder.id"
            :is-dragging="isDragging"
            :has-files="files.length > 0 || folders.length > 0"
            @uploading-change="(value) => (isUploading = value)"
            v-if="
                !isSharedRootFolder &&
                (folder.can_write_by_user || (folder.can_delete_by_user && folder.onedrive_id === null))
            ">
            <div class="mt-4 flex flex-col items-center gap-y-4" v-if="files.length === 0 && folders.length === 0">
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
                :selected-items="selectedItems"
                :is-selection-mode="isSelectionMode"
                @download="download"
                @renameFile="renameFile"
                @renameFolder="renameFolder"
                @shareFile="shareFile"
                @shareFolder="shareFolder"
                @move="moveFileOrFolder"
                @toggle-selection="toggleFileSelection"
                @internal-drag-start="onInternalDragStart"
                @internal-drag-end="onInternalDragEnd"
                v-if="!isGridView" />
            <!-- GridView -->
            <FileAndFolderGrid
                :folders="folders"
                :folder="folder"
                :files="files"
                :isRootFolder="true"
                :selected-items="selectedItems"
                :is-selection-mode="isSelectionMode"
                @download="download"
                @renameFile="renameFile"
                @renameFolder="renameFolder"
                @shareFile="shareFile"
                @shareFolder="shareFolder"
                @move="moveFileOrFolder"
                @toggle-selection="toggleFileSelection"
                @internal-drag-start="onInternalDragStart"
                @internal-drag-end="onInternalDragEnd"
                v-if="isGridView" />
        </template>
    </div>
    <a ref="downloadAnchor" href="" class="hidden"></a>

    <!-- File Feed Slide-Over -->
    <FileFeedSlideOver :is-open="isFileFeedOpen" @close="closeFileFeed" />
</template>
