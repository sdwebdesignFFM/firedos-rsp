<script setup lang="ts">
    import { TradeShowRequestMaterial } from '@models/trade-show-request-material';
    import { onMounted, ref } from 'vue';
    import { router } from '@inertiajs/vue3';
    import { NPagination, useDialog, useMessage } from 'naive-ui';
    import TradeShowRequestMaterialModal from './TradeShowRequestMaterialModal.vue';
    import { NButton } from 'naive-ui';

    const tradeShowRequestMaterials = ref<TradeShowRequestMaterial[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const itemCount = ref(0);
    const tradeShowRequestMaterialModal = ref<InstanceType<typeof TradeShowRequestMaterialModal> | null>(null);
    const dialog = useDialog();
    const message = useMessage();

    onMounted(() => {
        fetchTradeShowRequestMaterials();
    });

    const fetchTradeShowRequestMaterials = () => {
        window.axios
            .get(
                route('trade-show-request-materials.index', {
                    page: page.value,
                    limit: limit.value,
                })
            )
            .then((response) => {
                tradeShowRequestMaterials.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    };

    const changePage = (newPage: number) => {
        page.value = newPage;
        fetchTradeShowRequestMaterials();
    };

    const changeLimit = (newLimit: number) => {
        limit.value = newLimit;
        page.value = 1;
        fetchTradeShowRequestMaterials();
    };

    const openTradeShowRequestMaterialModal = () => {
        tradeShowRequestMaterialModal.value?.open();
    };

    const editTradeShowRequestMaterial = (material: TradeShowRequestMaterial) => {
        tradeShowRequestMaterialModal.value?.open(material);
    };

    const deleteTradeShowRequestMaterial = (id: number) => {
        dialog.warning({
            title: 'Delete material',
            content: 'Are you sure you want to delete this material?',
            transformOrigin: 'center',
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('trade-show-request-materials.destroy', id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        fetchTradeShowRequestMaterials();
                        message.success('Material deleted successfully.');
                    },
                });
            },
        });
    };
</script>
<template>
    <TradeShowRequestMaterialModal
        ref="tradeShowRequestMaterialModal"
        @created="fetchTradeShowRequestMaterials"
        @updated="fetchTradeShowRequestMaterials" />
    <div class="mb-4 flex items-center justify-end">
        <!-- <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div> -->
        <n-button type="primary" @click="openTradeShowRequestMaterialModal()">Add Material</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
            <div class="col-span-4 font-semibold uppercase text-xs">Name</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Type</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Material Number</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Image</div>
            <div class="col-span-2 font-semibold uppercase text-xs text-right">Actions</div>
        </li>
        <li
            v-for="tradeShowRequestMaterial in tradeShowRequestMaterials"
            :key="tradeShowRequestMaterial.id"
            class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
            <div class="flex items-center gap-x-4 col-span-4">
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">
                            {{ tradeShowRequestMaterial.name }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-x-2 col-span-2">
                <div class="min-w-0">
                    <div class="flex items-start">
                        <p class="text-sm font-semibold leading-4 text-gray-900">
                            {{ tradeShowRequestMaterial.type_label }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-span-2 font-semibold">
                {{ tradeShowRequestMaterial.material_number }}
            </div>
            <div class="col-span-2">
                <img
                    :src="tradeShowRequestMaterial.image?.original_url || '/img/fd_placeholder.png'"
                    class="w-24 h-24 object-cover rounded border border-gray-200" />
            </div>

            <div class="flex items-center gap-x-3 col-span-2 justify-end">
                <button
                    class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                    @click="editTradeShowRequestMaterial(tradeShowRequestMaterial)">
                    <fa-icon :icon="['far', 'edit']" />
                </button>
                <button
                    class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                    @click="deleteTradeShowRequestMaterial(tradeShowRequestMaterial.id)">
                    <fa-icon :icon="['far', 'trash']" />
                </button>
            </div>
        </li>
        <li v-if="tradeShowRequestMaterials.length === 0" class="px-4 py-4 text-center">No materials found</li>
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
