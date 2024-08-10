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
        confirmed: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
            label: orderStatuses.find((status) => status.value === 'confirmed')?.label || '',
        },
        pending: {
            color: '#f2c94c',
            textColor: '#ffffff',
            borderColor: '#f2c94c',
            label: orderStatuses.find((status) => status.value === 'pending')?.label || '',
        },
        accepted: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
            label: orderStatuses.find((status) => status.value === 'accepted')?.label || '',
        },
        declined: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'declined')?.label || '',
        },
        processing: {
            color: '#f2c94c',
            textColor: '#ffffff',
            borderColor: '#f2c94c',
            label: orderStatuses.find((status) => status.value === 'processing')?.label || '',
        },
        shipped: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
            label: orderStatuses.find((status) => status.value === 'shipped')?.label || '',
        },
        cancelled: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
            label: orderStatuses.find((status) => status.value === 'cancelled')?.label || '',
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
