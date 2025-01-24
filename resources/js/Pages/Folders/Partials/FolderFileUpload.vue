<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { useDialog } from 'naive-ui';
    import { h, ref } from 'vue';
    // Import FilePond
    import vueFilePond from 'vue-filepond';

    // Import plugins
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';

    // Import styles
    import 'filepond/dist/filepond.min.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import { FilePondFile, LoadServerConfigFunction, ProgressServerConfigFunction } from 'filepond';
    import { ProcessServerChunkTransferOptions } from 'filepond';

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
    const form = useForm({
        files: null as File[] | null,
    });

    defineExpose({
        input,
    });

    const onFileChange = (event: any) => {
        const files = (event.target as HTMLInputElement).files as FileList;
        // iterate over the files and add them to the form
        for (let i = 0; i < files.length; i++) {
            setFile(files[i]);
        }
    };

    const setFile = (file?: File) => {
        if (!file) {
            return;
        }

        if (form.files === null) {
            form.files = [];
        }

        form.files?.push(file);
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

    function showErrorDialog(err: any) {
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
    }

    function onDragOver(event: DragEvent) {
        event.preventDefault();
        isDragging.value = true;
    }

    function onDragLeave(event: DragEvent) {
        event.preventDefault();
        isDragging.value = false;
    }

    function onDrop(event: DragEvent) {
        event.preventDefault();
        isDragging.value = false;

        const files = event.dataTransfer?.files;
        if (files) {
            for (let i = 0; i < files.length; i++) {
                setFile(files[i]);
            }
        }
    }

    const onProcessed = (error: any, file: any) => {
        console.log(error, file);
    };

    const onAddFile = (error: Error | null, file: FilePondFile) => {
        if (!error) {
            file.setMetadata('filename', file.filename);
            file.setMetadata('contentType', file.fileType);
        }
    };
</script>

<template>
    <div>
        <div class="h-40">
            <file-pond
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
                }"
                @addfile="onAddFile"
                @processfile="onProcessed"
                @error="onProcessed" />
        </div>

        <div class="block" @dragover="onDragOver($event)" @dragleave="onDragLeave($event)" @drop="onDrop($event)">
            <div class="block text-left text-sm font-medium text-gray-700">
                {{ label }} <small v-if="isOptional">(optional)</small>
            </div>
            <div
                class="relative mt-1 flex cursor-pointer justify-center rounded-md border-2 border-dashed bg-white transition-colors duration-150 ease-in-out hover:bg-gray-50"
                :class="[isDragging ? 'border-gray-500 bg-gray-100' : 'border-gray-200']">
                <label for="file-upload" class="h-full w-full cursor-pointer px-6 py-6">
                    <div class="space-y-1 text-center">
                        <fa-icon :icon="['fal', 'fa-upload']" class="mx-auto h-12 w-12 text-gray-400" />
                        <div class="flex justify-center text-sm text-gray-600">
                            <input
                                ref="input"
                                id="file-upload"
                                name="file-upload"
                                type="file"
                                class="sr-only"
                                multiple
                                @input="onFileChange($event)" />
                            <!-- <p class="pl-1">
                            <span
                                class="relative cursor-pointer font-medium text-gray-700 hover:text-gray-500 hover:underline"
                                >{{ t('upload_info.drag_and_drop_message_1') }}</span
                            >
                            {{ t('upload_info.drag_and_drop_message_2') }}
                        </p> -->
                        </div>
                        <!-- <p class="text-xs text-gray-500">{{ t('upload_info.upload_restriction') }}</p> -->
                    </div>
                    <div class="text-center">
                        <strong class="hover:underline">Click here</strong> to upload a file or drag and drop a file
                        from your computer. (max 50MB)
                    </div>
                    <div class="flex w-full justify-center">
                        <slot />
                    </div>
                </label>
            </div>
        </div>
    </div>
</template>
