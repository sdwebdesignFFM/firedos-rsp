<script setup lang="ts">
    import { ref } from 'vue';
    import { useForm } from '@inertiajs/vue3';
    import { useMessage, NModal, NInput, NButton, NSpin } from 'naive-ui';
    import { debounce } from 'lodash';

    const showModal = ref(false);
    const message = useMessage();
    const search = ref('');
    const isLoading = ref(false);
    const isProcessing = ref('');
    const searchResults = ref<{ id: string; name: string; url: string; hasSynced: boolean }[]>([]);

    const form = useForm({
        driveItemId: '',
    });

    const emit = defineEmits(['created']);

    defineExpose({
        open: () => {
            showModal.value = true;
        },
    });

    const createOneDriveSync = (driveId: string) => {
        form.driveItemId = driveId;
        isProcessing.value = driveId;
        window.axios
            .post(route('onedrive-syncs.store'), form)
            .then(() => {
                emit('created');
                message.success('OneDriveSync created successfully.');
                showModal.value = false;
            })
            .finally(() => {
                isProcessing.value = '';
            });
    };

    const searchOneDrive = debounce((value: string) => {
        if (value.length > 2) {
            isLoading.value = true;
            window.axios
                .get(route('onedrive.search'), {
                    params: {
                        search: value,
                    },
                })
                .then((response) => {
                    searchResults.value = response.data.data;
                })
                .finally(() => {
                    isLoading.value = false;
                });
        }
    }, 500);

    const onClose = () => {
        search.value = '';
        searchResults.value = [];
    };
</script>

<template>
    <n-modal
        class="max-w-lg w-full"
        v-model:show="showModal"
        title="Search OneDrive"
        preset="dialog"
        transform-origin="center"
        @before-leave="onClose()">
        <div class="max-w-lg w-full py-4">
            <n-input v-model:value="search" placeholder="Search OneDrive" @update-value="searchOneDrive">
                <template #prefix>
                    <fa-icon :icon="['far', 'search']" />
                </template>
            </n-input>
            <small class="text-gray-500" v-if="searchResults.length > 0">{{ searchResults.length }} Results</small>
            <ul
                role="list"
                class="divide-y divide-gray-100 max-h-[50vh] overflow-y-auto -mx-7"
                v-if="searchResults.length > 0">
                <li
                    v-for="result in searchResults"
                    :key="result.id"
                    class="flex items-center justify-between gap-x-6 py-5 px-7"
                    :class="{ 'bg-gray-100': result.hasSynced }">
                    <div class="min-w-0">
                        <div class="flex items-start gap-x-3">
                            <p class="text-sm font-semibold leading-6 text-gray-900">{{ result.name }}</p>
                        </div>
                        <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                            <p class="line-clamp-2">
                                {{ result.url }}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-none items-center gap-x-4">
                        <n-button
                            type="tertiary"
                            :disabled="result.hasSynced || !!isProcessing"
                            @click="createOneDriveSync(result.id)">
                            <n-spin size="small" v-if="isProcessing === result.id" />
                            <span v-else>Select</span>
                        </n-button>
                    </div>
                </li>
            </ul>
            <small class="text-gray-500" v-if="searchResults.length === 0 && search.length > 2 && !isLoading"
                >No results found.</small
            >
            <n-spin v-if="isLoading" class="w-full h-full mt-4" />
        </div>
    </n-modal>
</template>
