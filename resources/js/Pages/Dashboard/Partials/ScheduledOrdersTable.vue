<script setup lang="ts">
    import { BackendResource } from '@models/backend-resource';
    import { ERPScheduledOrder } from '@models/erp-scheduled-order';
    import { NButton, NDataTable } from 'naive-ui';
    import { h, reactive } from 'vue';

    const props = defineProps<{
        scheduledOrders: BackendResource<ERPScheduledOrder[]>;
    }>();

    interface RowData {
        DOCNUM: string;
        DOCTYPE: string;
        VALIDFROM: string;
        CUSTOMER: string;
        GRANDTOTAL: number;
    }

    const columns = [
        {
            title: 'Document Number',
            key: 'DOCNUM',
        },
        {
            title: 'Document Type',
            key: 'DOCTYPE',
        },
        {
            title: 'Valid From',
            key: 'VALIDFROM',
        },
        {
            title: 'Customer',
            key: 'CUSTOMER',
        },
        {
            title: 'Grand Total',
            key: 'GRANDTOTAL',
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
        page: props.scheduledOrders.meta.current_page,
        pageSize: props.scheduledOrders.meta.per_page,
        itemCount: props.scheduledOrders.meta.total,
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
    <n-data-table :bordered="false" :columns="columns" :data="scheduledOrders.data" :pagination="pagination" />
</template>
