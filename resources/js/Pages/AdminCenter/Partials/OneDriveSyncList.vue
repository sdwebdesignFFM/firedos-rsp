<script setup lang="ts">
    import { router } from '@inertiajs/vue3';
    import { debounce } from 'lodash';
    import { NButton, NInput, NPagination, NProgress, NTag, useDialog, useMessage } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import RoleTag from '../../../Components/RoleTag.vue';
    import useDateFormat from '../../../Composables/useDateFormat';
    import { useReadableFileSize } from '../../../Composables/useReadableFileSize';
    import { OneDriveSync } from '@models/one-drive-sync';
    import OneDriveSyncModal from './OneDriveSyncModal.vue';

    const oneDriveSyncs = ref<OneDriveSync[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const itemCount = ref(0);
    const dialog = useDialog();
    const message = useMessage();
    const oneDriveSyncModal = ref<InstanceType<typeof OneDriveSyncModal>>();

    onMounted(() => {
        fetchOneDriveSyncs();
    });

    const fetchOneDriveSyncs = () => {
        window.axios
            .get(
                route('onedrive-syncs.index', {
                    limit: limit.value,
                    page: page.value,
                    q: searchString.value,
                })
            )
            .then((response) => {
                oneDriveSyncs.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    };

    function changePage(newPage: number) {
        page.value = newPage;
        fetchOneDriveSyncs();
    }

    const search = debounce(() => {
        page.value = 1;
        fetchOneDriveSyncs();
    }, 500);

    function changeLimit(newLimit: number) {
        limit.value = newLimit;
        page.value = 1;
        fetchOneDriveSyncs();
    }

    function openOneDriveSyncSlideOver() {
        oneDriveSyncModal.value?.open();
    }

    function deleteOneDriveSync(oneDriveSync: OneDriveSync) {
        dialog.warning({
            title: 'Delete OneDrive Sync',
            transformOrigin: 'center',
            content: `Are you sure you want to delete this OneDrive Sync?`,
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('onedrive-syncs.destroy', oneDriveSync.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        refetchOneDriveSyncs();
                        message.success('OneDrive Sync deleted successfully.');
                    },
                });
            },
        });
    }

    function refetchOneDriveSyncs(shouldResetPage = false) {
        if (shouldResetPage) {
            page.value = 1;
        }

        fetchOneDriveSyncs();
    }
</script>

<template>
    <OneDriveSyncModal ref="oneDriveSyncModal" />
    <div class="mb-4 flex items-center justify-between">
        <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div>
        <n-button type="primary" @click="openOneDriveSyncSlideOver">Create OneDrive Sync</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
            <div class="col-span-7 font-semibold uppercase text-xs">Folder name</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Role</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Used Storage</div>
            <div class="col-span-1 font-semibold uppercase text-xs text-right">Actions</div>
        </li>
        <li
            v-for="oneDriveSync in oneDriveSyncs"
            :key="oneDriveSync.id"
            class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
            <div class="flex items-center gap-x-4 col-span-7">
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">{{ oneDriveSync.folder?.name }}</p>
                        <p class="mt-0.5 whitespace-nowrap px-1.5 py-0.5 text-xs font-medium">
                            ({{ oneDriveSync.path }})
                        </p>
                    </div>
                    <div
                        class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500 divide-x divide-gray-300">
                        <p class="whitespace-nowrap">
                            Synched on
                            <time :datetime="oneDriveSync.lastSyncedAt">{{
                                useDateFormat(oneDriveSync.lastSyncedAt)
                            }}</time>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-none items-center gap-x-4 col-span-1 justify-end">
                <div class="flex items-center gap-x-3">
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="deleteOneDriveSync(oneDriveSync)">
                        <fa-icon :icon="['far', 'trash']" />
                        <span class="sr-only">, {{ oneDriveSync.id }}</span>
                    </button>
                </div>
            </div>
        </li>
    </ul>
    <div class="mt-6 flex justify-center">
        <n-pagination
            v-model:page="page"
            v-model:page-size="limit"
            :item-count="itemCount"
            :page-sizes="[7, 14, 21, 28]"
            show-size-picker
            @update:page="changePage"
            @update:page-size="changeLimit" />
    </div>
</template>
