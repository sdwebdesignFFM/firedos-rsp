<script setup lang="ts">
    import { ref } from 'vue';
    import { NModal, NButton, c } from 'naive-ui';
    import { Cropper, CropperResult } from 'vue-advanced-cropper';
    import 'vue-advanced-cropper/dist/style.css';

    const emit = defineEmits(['close', 'change']);

    const showModal = ref(false);
    const img = ref<string>('');
    const currentCanvas = ref<HTMLCanvasElement | null>(null);

    defineExpose({
        showModal: () => {
            showModal.value = true;
        },
    });

    const onClose = () => {
        emit('close');
    };

    const onInput = (event: Event) => {
        const file = (event.target as HTMLInputElement).files?.[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = (e) => {
                img.value = e.target?.result as string;
            };

            reader.readAsDataURL(file);
        }
    };

    const change = (results: CropperResult) => {
        if (!results.canvas) {
            return;
        }
        currentCanvas.value = results.canvas;
    };

    const submit = () => {
        if (!currentCanvas.value) {
            return;
        }

        emit('change', currentCanvas.value);
        close();
    };

    const reset = () => {
        img.value = '';
        currentCanvas.value = null;
    };

    const close = () => {
        showModal.value = false;
        reset();
    };
</script>

<template>
    <n-modal
        v-model:show="showModal"
        preset="dialog"
        title="Dialog"
        transform-origin="center"
        @before-leave="onClose()">
        <template #header> Change Avatar </template>
        <div class="my-8">
            <label
                for="file-upload"
                class="ml-2 cursor-pointer rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                <span>Select Image</span>
                <input
                    id="file-upload"
                    @input="onInput"
                    name="file-upload"
                    type="file"
                    accept="image/*"
                    class="sr-only" />
            </label>
        </div>
        <cropper
            :src="img"
            :transitions="true"
            :stencil-props="{
                aspectRatio: 1,
            }"
            @change="change" />
        <template #action>
            <n-button @click="close()"> Cancel </n-button>
            <n-button type="primary" :disabled="!img" @click="submit()"> Submit </n-button>
        </template>
    </n-modal>
</template>
