<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import { BackendResource } from '@models/BackendResource';
    import { ERPScheduledOrder } from '@models/ERPScheduledOrder';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import ScheduledOrdersTable from './Partials/ScheduledOrdersTable.vue';

    const props = defineProps<{
        scheduledOrders: BackendResource<ERPScheduledOrder[]>;
    }>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="container mx-auto sm:px-6 lg:px-8">
        <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Dashboard" />
        <div class="grid grid-cols-2 gap-4">
            <ScheduledOrdersTable :scheduledOrders="scheduledOrders" />
        </div>
    </div>
</template>
