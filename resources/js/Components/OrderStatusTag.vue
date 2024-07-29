<script setup lang="ts">
    import { OrderStatus } from '@/types/order';
    import { orderStatuses } from '@models/order';
    import { NTag } from 'naive-ui';

    defineProps<{
        status: OrderStatus;
    }>();

    const colors: Record<OrderStatus, { color: string; textColor: string; borderColor: string; label: string }> = {
        draft: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'draft')?.label || '',
        },
        pending: {
            color: '#f2c94c',
            textColor: '#ffffff',
            borderColor: '#f2c94c',
            label: orderStatuses.find((status) => status.value === 'pending')?.label || '',
        },
        confirmed: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
            label: orderStatuses.find((status) => status.value === 'confirmed')?.label || '',
        },
        declined: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'declined')?.label || '',
        },
        processed: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
            label: orderStatuses.find((status) => status.value === 'processed')?.label || '',
        },
        shipped: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
            label: orderStatuses.find((status) => status.value === 'shipped')?.label || '',
        },
        delivered: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
            label: orderStatuses.find((status) => status.value === 'delivered')?.label || '',
        },
        cancelled: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'cancelled')?.label || '',
        },
        returned: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'returned')?.label || '',
        },
        refunded: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'refunded')?.label || '',
        },
        discarded: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'discarded')?.label || '',
        },
    };
</script>

<template>
    <NTag
        class="font-semibold capitalize"
        size="small"
        :color="{
            color: colors[status].color,
            textColor: colors[status].textColor,
            borderColor: colors[status].borderColor,
        }">
        <span class="uppercase">{{ colors[status].label }}</span>
    </NTag>
</template>
