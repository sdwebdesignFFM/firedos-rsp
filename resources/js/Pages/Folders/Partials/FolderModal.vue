<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { ref } from 'vue';
    import { Folder } from '@/types/folder';
    import { NModal, NInput, NButton } from 'naive-ui';
    import InputError from '../../../Components/InputError.vue';
    import InputLabel from '../../../Components/InputLabel.vue';

    const props = defineProps<{
        folder?: Folder;
    }>();

    const emit = defineEmits<{}>();

    const isShareable = ref(false);
    const showModal = ref(false);
    const isEditMode = ref(false);
    const folderRef = ref<Folder | null>(null);

    defineExpose({
        showModal: (folder?: Folder) => {
            if (folder) {
                form.name = folder.name;
                form.parentId = folder.parent_id;
                folderRef.value = folder;
                isEditMode.value = true;
            }
            showModal.value = true;
        },
    });

    const form = useForm({
        name: '',
        parentId: null as number | null,
    });

    function onClose() {
        form.reset();
        form.clearErrors();
    }

    function submit() {
        if (isEditMode.value) {
            update();
        } else {
            create();
        }
    }

    function create() {
        if (props.folder) {
            form.parentId = props.folder.id;
        }

        form.post(route('folders.store'), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                form.reset();
            },
        });
    }

    function update() {
        if (!folderRef.value || folderRef.value.name === form.name) {
            showModal.value = false;
            return;
        }

        form.put(route('folders.update', folderRef.value.id), {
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
        <template #header>
            <div v-if="!isEditMode">Create Folder</div>
            <div v-else>Edit Folders Name</div>
        </template>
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
            <fieldset class="mt-6" v-if="!isEditMode">
                <legend class="sr-only">Privacy setting</legend>
                <div class="-space-y-px rounded bg-white">
                    <label
                        class="relative flex cursor-pointer rounded-tl rounded-tr border p-4 focus:outline-none"
                        :class="!isShareable ? 'z-10 border-red-200 bg-red-50' : 'border-gray-200'">
                        <input
                            type="radio"
                            name="privacy-setting"
                            v-model="isShareable"
                            :value="false"
                            class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer border-gray-300 text-red-600 focus:ring-red-600 active:ring-2 active:ring-red-600 active:ring-offset-2"
                            aria-labelledby="privacy-setting-0-label"
                            aria-describedby="privacy-setting-0-description" />
                        <span class="ml-3 flex flex-col">
                            <!-- Checked: "text-red-900", Not Checked: "text-gray-900" -->
                            <span id="privacy-setting-0-label" class="block text-sm font-semibold text-gray-900"
                                >Only you</span
                            >
                            <!-- Checked: "text-red-700", Not Checked: "text-gray-500" -->
                            <span id="privacy-setting-0-description" class="block text-sm"
                                >Only you can access this folder</span
                            >
                        </span>
                    </label>
                    <label
                        class="relative flex cursor-pointer border p-4 focus:outline-none"
                        :class="isShareable ? 'z-10 border-red-200 bg-red-50' : 'border-gray-200'">
                        <input
                            type="radio"
                            name="privacy-setting"
                            v-model="isShareable"
                            :value="true"
                            class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer border-gray-300 text-red-600 focus:ring-red-600 active:ring-2 active:ring-red-600 active:ring-offset-2"
                            aria-labelledby="privacy-setting-1-label"
                            aria-describedby="privacy-setting-1-description" />
                        <span class="ml-3 flex flex-col">
                            <!-- Checked: "text-red-900", Not Checked: "text-gray-900" -->
                            <span id="privacy-setting-1-label" class="block text-sm font-semibold text-gray-900"
                                >Specific people or groups</span
                            >
                            <!-- Checked: "text-indigo-700", Not Checked: "text-gray-500" -->
                            <span id="privacy-setting-1-description" class="block text-sm"
                                >Choose who to share this folder with</span
                            >
                        </span>
                    </label>
                    <!-- Checked: "z-10 border-indigo-200 bg-indigo-50", Not Checked: "border-gray-200" -->
                </div>
            </fieldset>
        </div>
        <template #action>
            <n-button type="primary" @click="submit()">
                <span v-if="!isEditMode">Create</span>
                <span v-else>Update</span>
            </n-button>
        </template>
    </n-modal>
</template>
