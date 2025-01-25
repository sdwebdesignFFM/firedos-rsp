<script setup lang="ts">
    import { router, useForm } from '@inertiajs/vue3';
    import { useDialog } from 'naive-ui';
    import { h, ref, computed } from 'vue';
    // Import FilePond
    import vueFilePond from 'vue-filepond';

    // Import plugins
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';

    // Import styles
    import 'filepond/dist/filepond.min.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import { FilePond as FilePondComponent, FilePondFile } from 'filepond';

    // Create FilePond component
    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    const props = defineProps({
        label: {
            type: String,
            default: '',
        },
        isOptional: {
            type: Boolean,
            default: false,
        },
        folderId: {
            type: String,
            default: '',
            required: true,
        },
    });

    const dialog = useDialog();
    const isDragging = ref(false);
    const input = ref<HTMLInputElement>();

    const filePondRef = ref<any>();
    const uploadProgress = ref<Record<string, { loaded: number; total: number; filename: string }>>({});
    const isUploading = ref(false);
    const totalProgress = computed(() => {
        const uploads = Object.values(uploadProgress.value);
        if (uploads.length === 0) return 0;
        const totalLoaded = uploads.reduce((sum, curr) => sum + curr.loaded, 0);
        const totalSize = uploads.reduce((sum, curr) => sum + curr.total, 0);
        return totalLoaded / totalSize;
    });
    const activeUploads = computed(() => Object.keys(uploadProgress.value).length);
    const activeFiles = ref<string[]>([]);

    defineExpose({
        input,
    });

    const showErrorDialog = (err: any) => {
        dialog.error({
            title: 'Error',
            content: () =>
                h(
                    'ul',
                    {},
                    Object.values(err).map((error: any) => h('li', { class: 'list-disc ml-6' }, error))
                ),
            positiveText: "OK, I'm sorry",
        });
    };

    const onDragOver = (event: DragEvent) => {
        event.preventDefault();
        isDragging.value = true;
    };

    const onDragLeave = (event: DragEvent) => {
        event.preventDefault();
        isDragging.value = false;
    };

    const onProcessed = () => {
        router.reload();
        isUploading.value = false;
        isDragging.value = false;
        activeFiles.value = [];
        filePondRef.value?.removeFiles();
        uploadProgress.value = {};
    };

    const onAddFile = (error: any, file: FilePondFile) => {
        if (error) {
            showErrorDialog(error);
            return;
        }

        activeFiles.value.push(file.id);
        file.setMetadata('filename', file.filename);
        file.setMetadata('contentType', file.fileType);

        // Initialize progress tracking for this file
        uploadProgress.value[file.id] = {
            loaded: 0,
            total: file.fileSize,
            filename: file.filename,
        };
    };

    const handleFileInput = (event: Event) => {
        const files = (event.target as HTMLInputElement).files;
        if (files) {
            addFilesToPond(Array.from(files));
        }
    };

    const handleDrop = (event: DragEvent) => {
        event.preventDefault();
        isDragging.value = false;

        const files = event.dataTransfer?.files;
        if (files) {
            addFilesToPond(Array.from(files));
        }
    };

    const addFilesToPond = (files: File[]) => {
        files.forEach((file) => {
            filePondRef.value.addFile(file);
        });
    };

    const onFileProgress = (file: FilePondFile, progress: any) => {
        if (uploadProgress.value[file.id]) {
            uploadProgress.value[file.id] = {
                ...uploadProgress.value[file.id],
                loaded: progress * file.fileSize,
            };
        }
    };

    const onFileProcessStart = () => {
        isUploading.value = true;
    };
</script>

<template>
    <div>
        <!-- Hidden FilePond instance -->
        <file-pond
            ref="filePondRef"
            class="hidden"
            allow-multiple="true"
            :chunk-uploads="true"
            :chunk-size="5 * 1024 * 1024"
            :chunk-force="true"
            :server="{
                url: route('file-chunks.store'),
                withCredentials: true,
                headers: {
                    'X-CSRF-TOKEN': $page.props.csrf_token,
                },
                patch: {
                    url: '/' + props.folderId + '?uploadId=',
                },
                revert: null,
            }"
            :credits="null"
            @addfile="onAddFile"
            @processfilestart="onFileProcessStart"
            @processfileprogress="onFileProgress"
            @processfiles="onProcessed"
            @error="onProcessed" />

        <!-- Your custom UI -->
        <div class="block" @dragover="onDragOver($event)" @dragleave="onDragLeave($event)" @drop="handleDrop($event)">
            <div class="block text-left text-sm font-medium text-gray-700">
                {{ label }} <small v-if="isOptional">(optional)</small>
            </div>
            <div
                class="relative mt-1 flex cursor-pointer justify-center rounded-md border-2 border-dashed bg-white transition-colors duration-150 ease-in-out hover:bg-gray-50"
                :class="[isDragging ? 'border-gray-500 bg-gray-100' : 'border-gray-200']">
                <label for="file-upload" class="h-full w-full cursor-pointer px-6 py-6">
                    <div v-if="!isUploading" class="space-y-1 text-center">
                        <fa-icon :icon="['fal', 'fa-upload']" class="mx-auto h-12 w-12 text-gray-400" />
                        <div class="flex justify-center text-sm text-gray-600">
                            <input
                                ref="input"
                                id="file-upload"
                                name="file-upload"
                                type="file"
                                class="sr-only"
                                multiple
                                @input="handleFileInput($event)" />
                        </div>
                        <div class="text-center">
                            <strong class="hover:underline">Click here</strong> to upload a file or drag and drop a file
                            from your computer. (max 50MB)
                        </div>
                        <div class="flex w-full justify-center">
                            <slot />
                        </div>
                    </div>
                    <div v-else class="space-y-4 text-center px-4">
                        <div class="text-sm text-gray-600">
                            Uploading {{ activeUploads }} {{ activeUploads === 1 ? 'file' : 'files' }}...
                            <span class="text-gray-500">({{ Math.round(totalProgress * 100) }}% complete)</span>
                        </div>

                        <!-- Individual file progress -->
                        <div v-for="(progress, fileId) in uploadProgress" :key="fileId" class="text-left mb-3">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span class="truncate max-w-[200px]">{{ progress.filename }}</span>
                                <span>{{ Math.round((progress.loaded / progress.total) * 100) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div
                                    class="bg-red-400 h-1.5 rounded transition-all duration-300"
                                    :style="{ width: `${(progress.loaded / progress.total) * 100}%` }"></div>
                            </div>
                        </div>
                    </div>
                </label>
            </div>
        </div>
    </div>
</template>
