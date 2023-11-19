<script setup lang="ts">
    import { onMounted } from 'vue';
    import { watch, ref } from 'vue';

    const props = defineProps({
        modelValue: {
            type: Object,
            default: null,
        },
        label: {
            type: String,
            default: '',
        },
        isOptional: {
            type: Boolean,
            default: false,
        },
        maxPreviewHeight: {
            type: String,
            default: 'h-96',
        },
        allowedFileType: {
            type: String,
            default: 'image/*',
        },
        imageUrl: {
            type: String,
            default: '',
        },
    });
    const emit = defineEmits(['update:modelValue']);

    const previewImage = ref<string | null>(null);
    const isDragging = ref(false);
    const input = ref<HTMLInputElement>();

    function onFileChange(event: any) {
        const files = (event.target as HTMLInputElement).files as FileList;
        setFile(files[0]);
    }

    function setFile(file?: File) {
        if (!file) {
            return;
        }
        emit('update:modelValue', file);
        previewImage.value = null;
        showPreview(file);
    }

    function showPreview(file: File) {
        const reader = new FileReader();
        reader.onload = (_event) => {
            previewImage.value = reader.result as string;
        };
        reader.readAsDataURL(file);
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

        if (event.dataTransfer?.files[0].type.indexOf('image') === -1) {
            // this.showErrorModal();
            return;
        }

        setFile(event.dataTransfer?.files[0]);
    }

    function reset() {
        previewImage.value = null;
        emit('update:modelValue', null);
    }

    onMounted(() => {
        previewImage.value = props.imageUrl;
    });

    watch(
        () => props.imageUrl,
        (imageUrl) => {
            previewImage.value = imageUrl;
        }
    );
</script>

<template>
    <div class="block" @dragover="onDragOver($event)" @dragleave="onDragLeave($event)" @drop="onDrop($event)">
        <div class="block text-left text-sm font-medium text-gray-700">
            {{ label }} <small v-if="isOptional">(optional)</small>
        </div>
        <div
            class="relative mt-1 flex justify-center rounded-md border-2 border-dashed transition-colors duration-150 ease-in-out hover:bg-gray-50"
            :class="[
                previewImage ? '' : 'cursor-pointer',
                isDragging ? 'border-gray-500 bg-gray-100' : 'border-gray-200',
            ]">
            <div
                class="flex w-full justify-center px-6 pb-6 pt-5"
                :class="maxPreviewHeight ?? 'h-full'"
                v-if="previewImage">
                <div
                    class="group absolute inset-0 flex items-center justify-center rounded-md transition-colors duration-150 ease-in-out hover:bg-gray-900/30">
                    <div class="flex items-center gap-x-3">
                        <label for="file-upload">
                            <button
                                type="button"
                                class="icon hidden h-10 w-10 cursor-pointer rounded-full bg-gray-800 text-white shadow-sm hover:bg-gray-500 group-hover:inline-flex"
                                matTooltip="Bild ändern"
                                @click="input?.click()">
                                <fa-icon :icon="['far', 'fa-arrow-up-arrow-down']" />
                            </button>
                        </label>
                        <button
                            type="button"
                            class="icon hidden h-10 w-10 cursor-pointer rounded-full bg-gray-800 text-white shadow-sm hover:bg-gray-500 group-hover:inline-flex"
                            @click="reset()">
                            <fa-icon :icon="['far', 'fa-trash-alt']" />
                        </button>
                    </div>
                </div>
                <img :src="previewImage" alt="" v-if="previewImage" />
            </div>
            <label
                for="file-upload"
                class="h-full w-full cursor-pointer px-6 pb-6 pt-5"
                v-show="!modelValue && !previewImage">
                <div class="space-y-1 text-center">
                    <svg
                        class="mx-auto h-12 w-12 text-gray-400"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 48 48"
                        aria-hidden="true">
                        <path
                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <div class="flex justify-center text-sm text-gray-600">
                        <input
                            ref="input"
                            id="file-upload"
                            name="file-upload"
                            type="file"
                            class="sr-only"
                            :accept="allowedFileType === 'image' ? 'image/*' : ''"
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
            </label>
        </div>
    </div>
</template>
