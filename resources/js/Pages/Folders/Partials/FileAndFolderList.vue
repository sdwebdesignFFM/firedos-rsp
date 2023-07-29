<script setup lang="ts">
    import { Folder } from '@/types/folder';
    import { Head, Link, useForm } from '@inertiajs/vue3';
    import Breadcrumb from './Breadcrumb.vue';
    import { NButton, NModal, NInput } from 'naive-ui';
    import InputError from '@/Components/InputError.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import FileUploadVue from '@/Components/FileUpload.vue';
    import { ref } from 'vue';
    import { File } from '../../../types/file';
    import FileIcon from './FileIcon.vue';

    const props = defineProps<{
        folder?: Folder;
        folders: Folder[];
        files?: File[];
    }>();
    const form = useForm({
        name: '',
        parentId: null as number | null,
    });

    const showModal = ref(false);
    const isShareable = ref(false);

    function submit() {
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

    function onClose() {
        form.reset();
        form.clearErrors();
    }
</script>

<template>
    <Head :title="folder?.name" v-if="folder" />
    <Breadcrumb :virtual_path="folder?.virtual_path" />
    <n-modal
        v-model:show="showModal"
        preset="dialog"
        title="Dialog"
        transform-origin="center"
        @before-leave="onClose()">
        <template #header>
            <div>Create Folder</div>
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
            <fieldset class="mt-6">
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
                <span>Create</span>
            </n-button>
        </template>
    </n-modal>
    <div class="mt-4 sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <p class="mt-2 text-sm text-gray-700">
                A list of all the users in your account including their name, title, email and role.
            </p>
        </div>
        <div class="mt-4 flex items-center gap-x-3 sm:ml-16 sm:mt-0">
            <n-button @click="showModal = true">
                <template #icon>
                    <fa-icon icon="far fa-plus" class="text-sm" />
                </template>
                <span>Create Folder</span>
            </n-button>
            <n-button type="primary">
                <template #icon>
                    <fa-icon icon="far fa-upload" class="text-sm" />
                </template>
                <span>Upload</span>
            </n-button>
        </div>
    </div>
    <FileUploadVue class="mt-6" :routeTo="folder ? route('folders.files.store', folder) : route('files.store')" />
    <div class="mt-8 flow-root overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-white">
                <tr>
                    <th scope="col" class="relative isolate px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                        Name
                        <div class="absolute inset-y-0 right-full -z-10 w-screen border-b border-b-gray-200" />
                        <div class="absolute inset-y-0 left-0 -z-10 w-screen border-b border-b-gray-200" />
                    </th>
                    <th
                        scope="col"
                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">
                        Title
                    </th>
                    <th
                        scope="col"
                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 md:table-cell">
                        Email
                    </th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th>
                    <th scope="col" class="relative px-3 py-3.5">
                        <span class="sr-only">Edit</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="folder in folders" :key="folder.id">
                    <td class="relative px-3 py-4 text-sm font-medium text-gray-900">
                        <fa-icon icon="fas fa-folders" class="mr-2 w-6 text-xl text-red-500" />
                        <Link
                            class="font-semibold text-gray-900 hover:underline"
                            :href="route('folders.show', folder.virtual_path)"
                            >{{ folder.name }}</Link
                        >
                        <div class="absolute bottom-0 right-full h-px w-screen bg-gray-300" />
                        <div class="absolute bottom-0 left-0 h-px w-screen bg-gray-300" />
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ folder.name }}</td>
                    <!-- <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">{{ folder.email }}</td> -->
                    <!-- <td class="px-3 py-4 text-sm text-gray-500">{{ folder.role }}</td> -->
                    <td class="relative py-4 pl-3 text-right text-sm font-medium">
                        <a href="#" class="text-indigo-600 hover:text-indigo-900"
                            >Edit<span class="sr-only">, {{ folder.name }}</span></a
                        >
                    </td>
                </tr>
                <tr v-for="file in files" :key="file.id">
                    <td class="relative px-3 py-4 text-sm font-medium text-gray-900">
                        <div class="flex items-center">
                            <FileIcon :file="file" class="mr-2 w-6 shrink-0 text-xl text-red-500" />
                            <Link class="truncate font-semibold text-gray-900 hover:underline" :href="''">{{
                                file.name
                            }}</Link>
                        </div>
                        <div class="absolute bottom-0 right-full h-px w-screen bg-gray-300" />
                        <div class="absolute bottom-0 left-0 h-px w-screen bg-gray-300" />
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ file.name }}</td>
                    <!-- <td class="hidden px-3 py-4 text-sm text-gray-500 md:table-cell">{{ folder.email }}</td> -->
                    <!-- <td class="px-3 py-4 text-sm text-gray-500">{{ folder.role }}</td> -->
                    <td class="relative py-4 pl-3 text-right text-sm font-medium">
                        <a href="#" class="text-indigo-600 hover:text-indigo-900"
                            >Edit<span class="sr-only">, {{ file.name }}</span></a
                        >
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
