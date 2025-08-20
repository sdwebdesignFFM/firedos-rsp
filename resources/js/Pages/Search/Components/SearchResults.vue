<script setup>
    import { ref, computed } from 'vue';
    import { router } from '@inertiajs/vue3';
    import { NTabs, NTabPane, NSpin } from 'naive-ui';
    import FileItem from './FileItem.vue';
    import FolderItem from './FolderItem.vue';

    const props = defineProps({
        files: {
            type: Object,
            default: () => ({ data: [] }),
        },
        folders: {
            type: Array,
            default: () => [],
        },
        loading: {
            type: Boolean,
            default: false,
        },
    });

    const activeTab = ref('all');

    const totalCount = computed(() => {
        return (props.files.data?.length || 0) + props.folders.length;
    });

    const openFile = (file) => {
        // Implement file preview or download
        window.open(file.signed_url, '_blank');
    };

    const downloadFile = (file) => {
        router.visit(route('files.download', file.id));
    };

    const openFolder = (folder) => {
        router.visit(route('folders.show', folder.id));
    };
</script>

<template>
    <div>
        <n-tabs v-model:value="activeTab" type="line">
            <n-tab-pane name="all" :tab="`All (${totalCount})`">
                <n-spin :show="loading">
                    <div class="space-y-4">
                        <!-- Folders Section -->
                        <div v-if="folders.length > 0">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Folders</h4>
                            <div class="space-y-2">
                                <FolderItem
                                    v-for="folder in folders"
                                    :key="folder.id"
                                    :folder="folder"
                                    @click="openFolder(folder)" />
                            </div>
                        </div>

                        <!-- Files Section -->
                        <div v-if="files.data?.length > 0">
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Files</h4>
                            <div class="space-y-2">
                                <FileItem
                                    v-for="file in files.data"
                                    :key="file.id"
                                    :file="file"
                                    @click="openFile(file)"
                                    @download="downloadFile(file)" />
                            </div>
                        </div>
                    </div>
                </n-spin>
            </n-tab-pane>

            <n-tab-pane name="files" :tab="`Files (${files.data?.length || 0})`">
                <n-spin :show="loading">
                    <div class="space-y-2">
                        <FileItem
                            v-for="file in files.data"
                            :key="file.id"
                            :file="file"
                            @click="openFile(file)"
                            @download="downloadFile(file)" />
                    </div>
                </n-spin>
            </n-tab-pane>

            <n-tab-pane name="folders" :tab="`Folders (${folders.length})`">
                <n-spin :show="loading">
                    <div class="space-y-2">
                        <FolderItem
                            v-for="folder in folders"
                            :key="folder.id"
                            :folder="folder"
                            @click="openFolder(folder)" />
                    </div>
                </n-spin>
            </n-tab-pane>
        </n-tabs>
    </div>
</template>
