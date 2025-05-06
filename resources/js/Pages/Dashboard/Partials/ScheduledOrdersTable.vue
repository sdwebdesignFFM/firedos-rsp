<script setup lang="ts">
    import { BackendResource } from '@models/backend-resource';
    import { ERPScheduledOrder } from '@models/erp-scheduled-order';
    import { ref } from 'vue';
    import { NPagination } from 'naive-ui';
    import { router } from '@inertiajs/vue3';
    import ScheduledOrdersDetailModal from './ScheduledOrdersDetailModal.vue';

    const props = defineProps<{
        erpId?: string;
        salesRepresentative?: string;
        scheduledOrders?: BackendResource<ERPScheduledOrder[]>;
    }>();

    const scheduledOrdersDetailModal = ref<InstanceType<typeof ScheduledOrdersDetailModal>>();
    const page = ref(1);
    const limit = ref(7);

    const changePage = (newPage: number) => {
        page.value = newPage;

        router.visit(route('dashboard'), {
            preserveState: true,
            preserveScroll: true,
            only: ['scheduledOrders'],
            data: {
                scheduledOrdersPage: newPage,
                erpId: props.erpId,
                salesRepresentative: props.salesRepresentative,
            },
        });
    };

    const showDetailModal = (order: ERPScheduledOrder) => {
        scheduledOrdersDetailModal.value?.openModal(order);
    };
</script>

<template>
    <div class="w-full flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <h2 class="text-lg font-semibold">Scheduled Orders</h2>
            <p class="text-sm text-gray-500">This table shows all scheduled orders that are ready to be shipped.</p>
        </div>
        <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
            <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
                <div class="col-span-6 font-semibold uppercase text-xs">Document Number</div>
                <div class="col-span-2 font-semibold uppercase text-xs text-left">Shipping</div>
                <div class="col-span-3 font-semibold uppercase text-xs text-left">Total Amount</div>
            </li>
            <li
                v-for="order in scheduledOrders?.data"
                :key="order.id"
                class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
                <div class="flex items-center gap-x-4 col-span-6">
                    <div class="min-w-0">
                        <div class="flex items-start gap-x-2">
                            <p class="text-sm font-semibold leading-6 text-gray-900">{{ order.document_number }}</p>
                            <p class="mt-0.5 whitespace-nowrap py-0.5 text-xs font-medium">
                                ({{ order.document_type }})
                            </p>
                        </div>
                        <div class="flex items-center gap-x-2">{{ order.customer?.name }}</div>
                    </div>
                </div>
                <div class="whitespace-nowrap col-span-2">
                    {{ order.valid_from }}
                </div>
                <div class="whitespace-nowrap col-span-2">
                    {{ order.total_amount }}
                </div>
                <div class="flex flex-none items-center gap-x-4 col-span-2 justify-end">
                    <div class="flex items-center gap-x-3">
                        <button
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                            @click="showDetailModal(order)">
                            <fa-icon :icon="['far', 'eye']" />
                        </button>
                    </div>
                </div>
            </li>
            <li v-if="scheduledOrders?.data.length === 0">
                <div class="flex items-center justify-center p-4">
                    <p class="text-gray-500">No scheduled orders found.</p>
                </div>
            </li>
        </ul>
        <div class="flex justify-end">
            <n-pagination
                v-model:page="page"
                v-model:page-size="limit"
                :item-count="scheduledOrders?.meta.total"
                :page-sizes="[5]"
                @update:page="changePage" />
        </div>
        <ScheduledOrdersDetailModal ref="scheduledOrdersDetailModal" />
    </div>
</template>
