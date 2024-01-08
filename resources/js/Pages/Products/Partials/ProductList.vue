<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { OrderItem } from '../../../types/order-items';
    import { NPopselect, NButton, SelectOption } from 'naive-ui';
    import { useCurrency } from '../../../Composables/useCurrency';
    import { onMounted, ref } from 'vue';

    const props = defineProps<{
        orderItems?: OrderItem[];
        size?: 'small' | 'large';
    }>();
    const emit = defineEmits(['remove', 'updateQuantity']);

    const { formatCurrency } = useCurrency();
    const quantityOptions = ref<SelectOption[]>([]);

    onMounted(() => {
        generateQuantityOptions();
    });

    function generateQuantityOptions() {
        for (let i = 0; i <= 10; i++) {
            quantityOptions.value.push({
                label: i.toString(),
                value: i,
            });
        }
    }
</script>

<template>
    <ul role="list" class="divide-y divide-gray-200">
        <li
            v-for="orderItem in orderItems"
            :key="orderItem.product?.id"
            class="flex py-6"
            :class="size !== 'small' ? 'px-4 sm:px-6' : ''">
            <Link as="div" :href="route('products.show', orderItem.product?.id)" class="flex-shrink-0 cursor-pointer">
                <img
                    :src="orderItem.product?.featured_image?.original_url"
                    class="rounded"
                    :class="size !== 'small' ? 'w-20' : ' h-16 w-16 border border-gray-200'" />
            </Link>

            <div class="ml-6 flex flex-1 flex-col">
                <div class="flex">
                    <div class="min-w-0 flex-1">
                        <h4 class="text-sm">
                            <Link
                                :href="route('products.show', orderItem.product?.id)"
                                class="font-semibold text-gray-700 hover:text-gray-800 hover:underline"
                                >{{ orderItem.product?.name }}</Link
                            >
                        </h4>
                        <p class="mt-1 text-sm text-gray-500" v-if="orderItem.product?.is_digital">Digital Download</p>
                        <!-- <p class="mt-1 text-sm text-gray-500">{{ product.size }}</p> -->
                    </div>

                    <div class="ml-4 flow-root flex-shrink-0" v-if="size === 'large'">
                        <button
                            type="button"
                            class="-m-2.5 flex items-center justify-center bg-white p-2.5 text-gray-400 hover:text-gray-500"
                            @click="$emit('remove', orderItem)">
                            <span class="sr-only">Remove</span>
                            <fa-icon :icon="['fas', 'trash-alt']" />
                        </button>
                    </div>
                </div>

                <div class="flex flex-1 items-end justify-between pt-2" v-if="size === 'large'">
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ formatCurrency(orderItem.product?.price ?? 0) }}
                    </p>

                    <div class="ml-4" v-if="!orderItem.product?.is_digital">
                        <label for="quantity" class="sr-only">Quantity</label>
                        <n-popselect
                            trigger="click"
                            :options="quantityOptions"
                            v-model:value="orderItem.quantity"
                            @update-value="$emit('updateQuantity', { orderItem, quantity: $event })">
                            <n-button>
                                <span>{{ orderItem.quantity || 'Popselect' }}</span>
                                <fa-icon class="ml-2" :icon="['far', 'angle-down']" />
                            </n-button>
                        </n-popselect>
                    </div>
                </div>
            </div>
        </li>
    </ul>
</template>
