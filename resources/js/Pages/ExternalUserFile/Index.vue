<script setup lang="ts">
    import GuestLayout from '@/Layouts/GuestLayout.vue';
    import { Head } from '@inertiajs/vue3';
    import { File } from '../../types/file';
    import { ExternalUser } from '../../types/external-user';
    import { BackendResource } from '../../types/backend-resource';
    import { useReadableFileSize } from '../../Composables/useReadableFileSize';
    import { ref } from 'vue';

    defineProps<{
        externalUser: ExternalUser;
        externalUserFiles: BackendResource<{ file: File; signedFileRoute: string }[]>;
    }>();

    const downloadAnchor = ref<HTMLElement | null>(null);

    function download(signedFileRoute: string) {
        downloadAnchor.value?.setAttribute('href', signedFileRoute);
        downloadAnchor.value?.click();
    }
</script>

<template>
    <Head title="Shared Files" />
    <GuestLayout>
        <h2 class="mb-4 font-semibold">Hi {{ externalUser.email }}</h2>
        <p class="mb-2">Here are your files:</p>
        <ul class="flex flex-col divide-y-2 divide-gray-200 text-sm">
            <li class="flex items-center justify-between py-3" v-for="externalUserFile in externalUserFiles.data">
                <div class="flex flex-col">
                    <span class="font-semibold text-gray-700">{{ externalUserFile.file.name }}</span>
                    <span class="text-xs text-gray-500">{{ useReadableFileSize(externalUserFile.file.size) }}</span>
                </div>
                <button
                    class="h-6 w-6 rounded hover:bg-gray-100 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                    @click="download(externalUserFile.signedFileRoute)">
                    <fa-icon :icon="['far', 'download']" class="cursor-pointer text-gray-400" />
                </button>
            </li>
        </ul>
        <a ref="downloadAnchor" href="" class="hidden"></a>
    </GuestLayout>
</template>
