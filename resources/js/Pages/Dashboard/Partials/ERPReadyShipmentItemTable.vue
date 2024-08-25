<script setup lang="ts">
    import { BackendResource } from '@models/backend-resource';
    import { ERPReadyShipmentItem } from '@models/erp-ready-shipment-items';
    import { NButton, NDataTable } from 'naive-ui';
    import { h, reactive } from 'vue';

    const props = defineProps<{
        readyShipmentItems: BackendResource<ERPReadyShipmentItem[]>;
    }>();

    const columns = [
        {
            title: 'Customer',
            key: 'CUSTOMER',
        },
        {
            title: 'Document Type',
            key: 'DOCTYPE',
        },
        {
            title: 'Document Number',
            key: 'DOCNUM',
        },
        {
            title: 'Quantity',
            key: 'QUANTITY',
        },
        {
            title: 'Open Quantity',
            key: 'OPENQUANTITY',
        },
        {
            title: 'Dispatch Date',
            key: 'DESDLVDATE',
        },
        {
            title: 'Action',
            key: 'actions',
            render(row: any) {
                return h(
                    NButton,
                    {
                        strong: true,
                        tertiary: true,
                        size: 'small',
                        // onClick: () => view(row),
                    },
                    { default: () => 'View' }
                );
            },
        },
    ];

    const pagination = reactive({
        page: props.readyShipmentItems.meta.current_page,
        pageSize: props.readyShipmentItems.meta.per_page,
        itemCount: props.readyShipmentItems.meta.total,
        pageSizes: [3, 5, 7],
        onChange: (page: number) => {
            pagination.page = page;
        },
        onUpdatePageSize: (pageSize: number) => {
            pagination.pageSize = pageSize;
            pagination.page = 1;
        },
    });
</script>

<template>
    <n-data-table :bordered="false" :columns="columns" :data="readyShipmentItems.data" />
</template>
