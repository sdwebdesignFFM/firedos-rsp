<script setup lang="ts">
    import { ref } from 'vue';

    const props = defineProps({
        maxFiles: {
            type: Number,
            default: 5,
        },
        asButton: {
            type: Boolean,
            default: false,
        },
        withList: {
            type: Boolean,
            default: true,
        },
    });

    const _uid = Math.random().toString(36).substr(2, 9);
    const model = defineModel<File[]>({ default: [] });
    const emit = defineEmits(['update:modelValue']);
    const isDragging = ref(false);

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
        setFile(event.dataTransfer?.files[0]);
    };

    const onFileChange = (event: any) => {
        if (props.maxFiles && model.value.length >= props.maxFiles) {
            return;
        }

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

        model.value.push(file);
        emit('update:modelValue', model.value);
    };

    const removeFile = (index: number) => {
        model.value.splice(index, 1);
        emit('update:modelValue', model.value);
    };
</script>

<template>
    <div class="block" @dragover="onDragOver($event)" @dragleave="onDragLeave($event)" @drop="onDrop($event)">
        <div
            :class="[
                !asButton
                    ? 'relative mt-1 flex cursor-pointer justify-center rounded-md border-2 border-dashed bg-white transition-colors duration-150 ease-in-out hover:bg-gray-50'
                    : '',
                isDragging ? 'border-gray-500 bg-gray-100' : 'border-gray-200',
            ]">
            <label :for="`file-upload-${_uid}`" :class="!asButton ? 'h-full w-full cursor-pointer px-6 py-6' : ''">
                <div class="mt-2">
                    <span
                        class="px-4 py-2 font-bold hover:border-red-600 transition-colors ease-in-out duration-300 rounded-sm hover:text-red-600 cursor-pointer border-gray-200 border"
                        >Upload File<i v-if="maxFiles !== 1">s</i></span
                    >
                </div>
                <div class="space-y-1 text-center">
                    <fa-icon :icon="['fal', 'fa-upload']" class="mx-auto h-12 w-12 text-gray-400" v-if="!asButton" />
                    <div class="flex justify-center text-sm text-gray-600">
                        <input
                            ref="input"
                            :id="`file-upload-${_uid}`"
                            :name="`file-upload-${_uid}`"
                            type="file"
                            class="sr-only"
                            multiple
                            @input="onFileChange($event)" />
                    </div>
                </div>
                <div class="text-center" v-if="!asButton">
                    <strong class="hover:underline">Click here</strong> or drag and drop a file from your computer. (max
                    50MB)
                </div>
            </label>
        </div>
    </div>
    <ul class="mt-4" v-if="withList">
        <li class="group flex items-center hover:bg-gray-100 py-1 px-2" v-for="item in model" :key="item.name">
            <fa-icon :icon="['far', 'fa-paperclip']" class="mr-2" />
            <span>{{ item.name }}</span>
            <button
                type="button"
                class="ml-auto hidden group-hover:flex size-5 hover:bg-gray-200 rounded items-center justify-center"
                @click="removeFile(model.indexOf(item))">
                <fa-icon :icon="['far', 'fa-times']" />
            </button>
        </li>
    </ul>
</template>
