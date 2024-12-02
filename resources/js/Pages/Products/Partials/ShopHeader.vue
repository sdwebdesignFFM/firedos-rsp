<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { NAlert, NButton, NPopover } from 'naive-ui';
    import { computed } from 'vue';
    import SectionHeading from '../../../Layouts/SectionHeading.vue';
    import { BackendResource } from '../../../types/backend-resource';
    import { Order } from '../../../types/order';
    import ProductList from './ProductList.vue';
    import { useCurrency } from '@composables/useCurrency';

    const props = defineProps<{
        activeOrder?: BackendResource<Order>;
        title?: string;
        subTitle?: string;
    }>();
    // const emit = defineEmits<{}>();

    const { formatCurrency } = useCurrency();

    const itemCount = computed(() => {
        if (!props.activeOrder?.data.orderItems?.length) {
            return 0;
        }

        return props.activeOrder.data.orderItems?.reduce((acc, item) => acc + item.quantity, 0);
    });
</script>

<template>
    <SectionHeading
        class="w-full shrink-0 border-b border-gray-200 py-4 sticky top-16 bg-gray-100 z-10"
        :title="title ?? 'Shop'"
        :link="route('products.index')"
        :sub-title="subTitle">
        <n-popover trigger="click" placement="bottom-end">
            <template #trigger>
                <div class="flex items-center gap-x-4">
                    <div class="text-sm font-semibold">
                        Credit:
                        {{
                            formatCurrency(
                                $page.props.auth.user?.data.organization?.organizationBudgetForCurrentYear
                                    ?.budget_amount ?? 0
                            )
                        }}
                    </div>
                    <button
                        class="icon -m-2 flex items-center rounded p-2 hover:bg-gray-200 focus:bg-gray-200 focus:ring-1 focus:ring-gray-500 focus:ring-offset-2">
                        <span class="mr-2"> Cart: </span>
                        <fa-icon :icon="['far', 'shopping-bag']" class="h-5 w-5 text-gray-500" />
                        <span class="ml-2" :class="itemCount === 0 ? '' : 'text-base font-bold'">{{ itemCount }}</span>
                    </button>
                </div>
            </template>
            <div class="flex flex-col px-2 sm:w-80" :class="activeOrder ? 'pb-6' : ''">
                <ProductList :order-items="activeOrder?.data.orderItems" size="small" />
                <n-alert
                    class="my-4"
                    title="Your cart is empty"
                    type="warning"
                    v-if="activeOrder?.data.orderItems.length === 0">
                    Please add some products to your cart before proceeding.
                </n-alert>
                <Link
                    as="div"
                    :href="route('order-summary.index')"
                    class="flex w-full flex-col"
                    v-if="activeOrder"
                    prefetch>
                    <n-button type="primary" :disabled="activeOrder.data.orderItems.length === 0">Checkout</n-button>
                </Link>
                <div class="flex items-center justify-center font-semibold italic" v-else>No items in cart</div>
            </div>
        </n-popover>
    </SectionHeading>
</template>
