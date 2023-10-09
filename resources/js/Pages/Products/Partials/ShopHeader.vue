<script setup lang="ts">
    import { computed } from 'vue';
    import SectionHeading from '../../../Layouts/SectionHeading.vue';
    import { BackendResource } from '../../../types/backend-resource';
    import { Order } from '../../../types/order';

    const props = defineProps<{
        activeOrder?: BackendResource<Order>;
    }>();
    // const emit = defineEmits<{}>();

    const itemCount = computed(() => {
        if (!props.activeOrder?.data.orderItems?.length) {
            return 0;
        }

        return props.activeOrder.data.orderItems?.reduce((acc, item) => acc + item.quantity, 0);
    });
</script>

<template>
    <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Shop">
        <div class="flex items-center">
            <fa-icon :icon="['far', 'shopping-bag']" class="h-5 w-5 text-gray-400" />
            <span class="ml-2">{{ itemCount }}</span>
        </div>
    </SectionHeading>
</template>
