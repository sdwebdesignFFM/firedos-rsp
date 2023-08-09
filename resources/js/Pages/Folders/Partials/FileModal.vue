<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { ref } from 'vue';
    import { NModal, NInput, NButton } from 'naive-ui';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';
    import { File } from '../../../types/file';

    const showModal = ref(false);
    const fileRef = ref<File | null>(null);

    defineExpose({
        showModal: (file: File) => {
            if (file) {
                form.name = file.name;
                fileRef.value = file;
            }
            showModal.value = true;
        },
    });

    const form = useForm({
        name: '',
    });

    function onClose() {
        form.reset();
        form.clearErrors();
    }

    function update() {
        if (!fileRef.value || fileRef.value.name === form.name) {
            showModal.value = false;
            return;
        }

        form.put(route('files.update', fileRef.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                form.reset();
            },
        });
    }
</script>

<template>
    <n-modal
        v-model:show="showModal"
        preset="dialog"
        title="Dialog"
        transform-origin="center"
        @before-leave="onClose()">
        <template #header> Edit Filename </template>
        <div class="mt-6 flex flex-col">
            <div class="flex flex-col">
                <InputLabel for="name" value="Name" />
                <n-input
                    id="name"
                    placeholder="Please enter folder name"
                    :status="form.errors.name ? 'error' : 'success'"
                    v-model:value="form.name" />
                <InputError :message="form.errors.name" />
            </div>
        </div>
        <template #action>
            <n-button type="primary" @click="update()"> Update </n-button>
        </template>
    </n-modal>
</template>
