<script setup lang="ts">
    import { BackendResource } from '@models/backend-resource';
    import { OpenQuotation } from '@models/open-quotation';
    import { ref } from 'vue';
    import { NPagination } from 'naive-ui';
    import { router } from '@inertiajs/vue3';
    import OpenQuotationDetailModal from './OpenQuotationDetailModal.vue';

    const props = defineProps<{
        openQuotations?: BackendResource<OpenQuotation[]>;
        erpId?: string;
        salesRepresentative?: string;
    }>();

    const page = ref(1);
    const limit = ref(7);
    const openQuotationDetailModal = ref<InstanceType<typeof OpenQuotationDetailModal>>();

    function changePage(newPage: number) {
        page.value = newPage;

        router.visit(route('dashboard'), {
            preserveState: true,
            preserveScroll: true,
            only: ['openQuotations'],
            data: {
                openQuotationsPage: newPage,
                erpId: props.erpId,
                salesRepresentative: props.salesRepresentative,
            },
        });
    }

    const showDetailModal = (quotation: OpenQuotation) => {
        openQuotationDetailModal.value?.openModal(quotation);
    };
</script>

<template>
    <div class="w-full flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <h2 class="text-lg font-semibold">Open Quotations</h2>
            <p class="text-sm text-gray-500">This table shows all open quotations.</p>
        </div>
        <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
            <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
                <div class="col-span-6 font-semibold uppercase text-xs">DOCNUM</div>
                <div class="col-span-2 font-semibold uppercase text-xs text-left">VALID</div>
                <div class="col-span-3 font-semibold uppercase text-xs text-left">GRANDTOTAL</div>
            </li>
            <li
                v-for="quotation in openQuotations?.data"
                :key="quotation.id"
                class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
                <div class="flex items-center gap-x-4 col-span-6">
                    <div class="min-w-0">
                        <div class="flex items-start gap-x-2">
                            <p class="text-sm font-semibold leading-6 text-gray-900">{{ quotation.document_number }}</p>
                        </div>
                        <div class="flex items-center gap-x-2">{{ quotation.customer_name }}</div>
                    </div>
                </div>
                <div class="whitespace-nowrap col-span-2 flex flex-col">
                    <span>{{ quotation.valid_from }}</span>
                </div>
                <div class="whitespace-nowrap col-span-2">
                    {{ quotation.gross_amount }}
                </div>
                <div class="flex flex-none items-center gap-x-4 col-span-2 justify-end">
                    <div class="flex items-center gap-x-3">
                        <button
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                            @click="showDetailModal(quotation)">
                            <fa-icon :icon="['far', 'eye']" />
                        </button>
                    </div>
                </div>
            </li>
            <li v-if="openQuotations?.data.length === 0">
                <div class="flex items-center justify-center p-4">
                    <p class="text-gray-500">No open quotations found.</p>
                </div>
            </li>
        </ul>
        <div class="flex justify-end">
            <n-pagination
                v-model:page="page"
                v-model:page-size="limit"
                :item-count="openQuotations?.meta.total"
                :page-sizes="[5]"
                @update:page="changePage" />
        </div>
        <OpenQuotationDetailModal ref="openQuotationDetailModal" />
    </div>
</template>
