<script setup lang="ts">
    import { DonutChart } from '@components/ui/chart-donut';
    import { Head } from '@inertiajs/vue3';
    import { BackendResource } from '@models/backend-resource';
    import { ERPReadyShipmentItem } from '@models/erp-ready-shipment-items';
    import { ERPScheduledOrder } from '@models/erp-scheduled-order';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import ERPReadyShipmentItemTable from './Partials/ERPReadyShipmentItemTable.vue';
    import ScheduledOrdersTable from './Partials/ScheduledOrdersTable.vue';

    const props = defineProps<{
        scheduledOrders: BackendResource<ERPScheduledOrder[]>;
        readyShipmentItems: BackendResource<ERPReadyShipmentItem[]>;
    }>();

    const data = [
        {
            name: 'Jan',
            total: Math.floor(Math.random() * 2000) + 500,
            predicted: Math.floor(Math.random() * 2000) + 500,
        },
        {
            name: 'Feb',
            total: Math.floor(Math.random() * 2000) + 500,
            predicted: Math.floor(Math.random() * 2000) + 500,
        },
        {
            name: 'Mar',
            total: Math.floor(Math.random() * 2000) + 500,
            predicted: Math.floor(Math.random() * 2000) + 500,
        },
        {
            name: 'Apr',
            total: Math.floor(Math.random() * 2000) + 500,
            predicted: Math.floor(Math.random() * 2000) + 500,
        },
        {
            name: 'May',
            total: Math.floor(Math.random() * 2000) + 500,
            predicted: Math.floor(Math.random() * 2000) + 500,
        },
        {
            name: 'Jun',
            total: Math.floor(Math.random() * 2000) + 500,
            predicted: Math.floor(Math.random() * 2000) + 500,
        },
    ];
</script>

<template>
    <Head title="Dashboard" />

    <div class="container mx-auto sm:px-6 lg:px-8">
        <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Dashboard" />
        <div class="flex flex-wrap gap-10">
            <div class="grid grid-cols-2 gap-4">
                <ScheduledOrdersTable :scheduledOrders />
                <div class="col-span-1 bg-white rounded shadow-sm p-4 flex items-center justify-center">
                    <DonutChart index="name" :category="'total'" :data="data" :type="'pie'" />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <ERPReadyShipmentItemTable :readyShipmentItems />
            </div>
        </div>
    </div>
</template>
