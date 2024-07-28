<script setup lang="ts">
    import { OrderStatus } from '@/types/order';
    import { NTag } from 'naive-ui';

    defineProps<{
        status: OrderStatus;
    }>();

    const colors = {
        draft: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
        },
        pending: {
            color: '#f2c94c',
            textColor: '#ffffff',
            borderColor: '#f2c94c',
        },
        confirmed: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
        },
        processing: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
        },
        shipped: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
        },
        delivered: {
            color: '#2d9c7f',
            textColor: '#ffffff',
            borderColor: '#2d9c7f',
        },
        cancelled: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
        },
        returned: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
        },
        refunded: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
        },
        discarded: {
            color: '#e30613',
            textColor: '#ffffff',
            borderColor: '#e30613',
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
        <span class="uppercase">{{ status }}</span>
    </NTag>
</template>
