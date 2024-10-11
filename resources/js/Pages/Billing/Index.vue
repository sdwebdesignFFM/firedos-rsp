<script setup lang="ts">
    import OrderStatusTag from '@components/OrderStatusTag.vue';
    import { Head, Link } from '@inertiajs/vue3';
    import { NEmpty } from 'naive-ui';
    import { useCurrency } from '../../Composables/useCurrency';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import { BackendResource } from '../../types/backend-resource';
    import { Order } from '../../types/order';

    const props = defineProps<{
        orders: BackendResource<Order[]>;
    }>();

    const { formatCurrency } = useCurrency();
</script>

<template>
    <Head title="Billing" />
    <div class="container mx-auto sm:px-6 lg:px-8 lg:pb-24">
        <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Order History" />
        <div
            class="rounded bg-white px-4 shadow-sm sm:px-6 lg:px-8"
            :class="orders.data.length === 0 ? 'py-8' : 'pb-16 pt-8 lg:pb-24'">
            <h2 class="sr-only">Recent orders</h2>
            <div class="space-y-32">
                <div v-for="order in orders.data" :key="order.id">
                    <h3 class="sr-only">
                        Order placed on <time :datetime="order.orderedAt">{{ order.orderedAt }}</time>
                    </h3>
                    <div
                        class="rounded bg-gray-100 px-4 py-6 sm:flex sm:items-center sm:justify-between sm:space-x-6 sm:px-6 lg:space-x-8">
                        <dl
                            class="flex-auto space-y-6 divide-y divide-gray-200 text-sm text-gray-600 sm:grid sm:grid-cols-4 sm:gap-x-6 sm:space-y-0 sm:divide-y-0 lg:w-1/2 lg:flex-none lg:gap-x-8">
                            <div class="flex justify-between sm:block">
                                <dt class="font-semibold text-gray-900">Date placed</dt>
                                <dd class="sm:mt-1">
                                    <time :datetime="order.orderedAt">{{ order.orderedAt }}</time>
                                </dd>
                            </div>
                            <div class="flex justify-between pt-6 sm:block sm:pt-0">
                                <dt class="font-semibold text-gray-900">Order number</dt>
                                <dd class="sm:mt-1">#{{ order.id }}</dd>
                            </div>
                            <div class="flex justify-between pt-6 font-semibold text-gray-900 sm:block sm:pt-0">
                                <dt>Status</dt>
                                <dd class="sm:mt-1">
                                    <OrderStatusTag :status="order.status" />
                                </dd>
                            </div>
                            <div class="flex justify-between pt-6 font-semibold text-gray-900 sm:block sm:pt-0">
                                <dt>Total amount</dt>
                                <dd class="sm:mt-1">{{ formatCurrency(order.totalPrice) }}</dd>
                            </div>
                        </dl>
                        <Link
                            :href="route('orders.show', order.id)"
                            class="mt-6 flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2 sm:mt-0 sm:w-auto"
                            prefetch>
                            <span
                                v-if="
                                    order.status === 'confirmed' ||
                                    order.status === 'declined' ||
                                    order.status === 'accepted' ||
                                    order.status === 'processing'
                                "
                                >View Order Confirmation</span
                            >
                            <span v-if="order.status === 'pending'">View Offer</span>
                            <span v-if="order.status === 'shipped'">View Order</span>
                            <span class="sr-only">for order {{ order.id }}</span>
                        </Link>
                    </div>
                    <table class="mt-4 w-full text-gray-500 sm:mt-6">
                        <caption class="sr-only">
                            Products
                        </caption>
                        <thead class="sr-only text-left text-sm text-gray-500 sm:not-sr-only">
                            <tr>
                                <th scope="col" class="py-3 pr-8 font-normal sm:w-2/5 lg:w-1/3">Product</th>
                                <th scope="col" class="hidden w-1/5 py-3 pr-8 font-normal sm:table-cell">Price</th>
                                <th scope="col" class="hidden py-3 pr-8 font-normal sm:table-cell">Status</th>
                                <th scope="col" class="w-0 py-3 text-right font-normal">Info</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 border-b border-gray-200 text-sm sm:border-t">
                            <tr v-for="orderItem in order.orderItems" :key="orderItem.id">
                                <td class="py-6 pr-8">
                                    <div class="flex items-center">
                                        <img
                                            :src="
                                                orderItem.product?.featured_image?.original_url ||
                                                '/img/FD_placeholder.png'
                                            "
                                            class="mr-6 h-16 w-16 rounded border border-gray-200 object-cover object-center" />
                                        <div>
                                            <div class="font-semibold text-gray-900">
                                                {{ orderItem.product?.name }}
                                            </div>
                                            <div class="mt-1 sm:hidden">
                                                {{
                                                    formatCurrency(orderItem.priceAtTimeOfPurchase * orderItem.quantity)
                                                }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden py-6 pr-8 sm:table-cell">
                                    {{ formatCurrency(orderItem.priceAtTimeOfPurchase * orderItem.quantity) }}
                                </td>
                                <!-- <td class="hidden py-6 pr-8 sm:table-cell">{{ product.status }}</td> -->
                                <td class="whitespace-nowrap py-6 text-right font-semibold">
                                    <Link
                                        :href="route('products.show', orderItem.product?.id)"
                                        class="text-red-700 hover:underline"
                                        prefetch>
                                        View<span class="hidden lg:inline"> Product</span
                                        ><span class="sr-only">, {{ orderItem.product?.name }}</span></Link
                                    >
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div v-if="orders.data.length === 0">
                <n-empty :description="'You have not placed any orders yet.'">
                    <template #icon>
                        <fa-icon :icon="['fal', 'fa-boxes-packing']" class="text-gray-500" />
                    </template>
                </n-empty>
            </div>
        </div>
    </div>
</template>
