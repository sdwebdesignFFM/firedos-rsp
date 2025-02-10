<script setup lang="ts">
    import { Deferred, Head } from '@inertiajs/vue3';
    import { BackendResource } from '@models/backend-resource';
    import { ERPScheduledOrder } from '@models/erp-scheduled-order';
    import { OpenQuotation } from '@models/open-quotation';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import OpenQuotationsTable from './Partials/OpenQuotationsTable.vue';
    import ScheduledOrdersTable from './Partials/ScheduledOrdersTable.vue';

    const props = defineProps<{
        scheduledOrders?: BackendResource<ERPScheduledOrder[]>;
        openQuotations?: BackendResource<OpenQuotation[]>;
        salesYtd: string;
        pendingTurnover: string;
        validQuotationCount: number;
        validQuotationPossibleTurnover: string;
    }>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="container mx-auto sm:px-6 lg:px-8">
        <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Dashboard" />
        <div class="grid grid-cols-12 gap-10">
            <div class="col-span-12">
                <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500">Sales YTD</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">
                            {{ salesYtd }}
                        </dd>
                        <dt class="uppercase text-sm font-medium text-gray-500 mt-2 text-yellow-500">Pending</dt>
                        <dd class="text-xl font-semibold tracking-tight text-gray-500 italic">
                            {{ pendingTurnover }}
                        </dd>
                    </div>
                    <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500">Open Quotations</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">
                            {{ validQuotationCount }}
                        </dd>
                        <dt class="uppercase text-sm font-medium text-gray-500 mt-2 text-yellow-500">
                            Possible Turnover
                        </dt>
                        <dd class="text-xl font-semibold tracking-tight text-gray-500 italic">
                            {{ validQuotationPossibleTurnover }}
                        </dd>
                    </div>
                </dl>
            </div>
            <!-- <div class="col-span-4">
                <DonutChart index="name" :category="'total'" :data="data" :type="'pie'" />
            </div> -->
            <Deferred data="scheduledOrders">
                <template #fallback>
                    <div class="col-span-6 gap-4">
                        <div class="flex flex-col gap-2">
                            <h2 class="text-lg font-semibold">Scheduled Orders</h2>
                            <p class="text-sm text-gray-500">
                                This table shows all scheduled orders that are ready to be shipped.
                            </p>
                        </div>
                        <div class="flex flex-col animate-pulse gap-px w-full mt-4">
                            <div class="w-full h-8 bg-gray-300/70 rounded-sm"></div>
                            <div class="w-full h-20 bg-gray-300/70 rounded-sm" v-for="i in 5" :key="i"></div>
                        </div>
                    </div>
                </template>
                <Transition name="fade">
                    <div class="col-span-6 gap-4">
                        <ScheduledOrdersTable :scheduledOrders />
                    </div>
                </Transition>
            </Deferred>
            <Deferred data="openQuotations">
                <template #fallback>
                    <div class="col-span-6 gap-4">
                        <div class="flex flex-col gap-2">
                            <h2 class="text-lg font-semibold">Open Quotations</h2>
                            <p class="text-sm text-gray-500">This table shows all open quotations.</p>
                        </div>
                        <div class="flex flex-col animate-pulse gap-px w-full mt-4">
                            <div class="w-full h-8 bg-gray-300/70 rounded-sm"></div>
                            <div class="w-full h-20 bg-gray-300/70 rounded-sm" v-for="i in 5" :key="i"></div>
                        </div>
                    </div>
                </template>
                <Transition name="fade">
                    <div class="col-span-6 gap-4">
                        <OpenQuotationsTable :openQuotations />
                    </div>
                </Transition>
            </Deferred>
        </div>
    </div>
</template>

<style>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.3s ease;
    }

    .fade-enter-from,
    .fade-leave-to {
        opacity: 0;
    }
</style>
