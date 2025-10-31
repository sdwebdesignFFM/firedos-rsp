<script setup lang="ts">
    import { Order } from '@/types/order';
    import Avatar from '@components/Avatar.vue';
    import OrderStatusTag from '@components/OrderStatusTag.vue';
    import useDateFormat from '@composables/useDateFormat';
    import { debounce } from 'lodash';
    import { NInput, NPagination, useDialog, NTooltip, useMessage } from 'naive-ui';
    import { onMounted, ref } from 'vue';
    import SendOfferModal from './SendOfferModal.vue';
    import SendOrderConfirmationModal from './SendOrderConfirmationModal.vue';
    import OrderDetailsSheet from './OrderDetailsSheet.vue';

    const orders = ref<Order[]>([]);
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const itemCount = ref(0);
    const sendOfferModal = ref<InstanceType<typeof SendOfferModal> | null>(null);
    const sendOrderConfirmationModal = ref<InstanceType<typeof SendOrderConfirmationModal> | null>(null);
    const selectedOrder = ref<Order | null>(null);
    const isOrderDetailsOpen = ref(false);

    const dialog = useDialog();
    const message = useMessage();

    onMounted(() => {
        fetchOrders();
    });

    function fetchOrders() {
        window.axios
            .get(
                route('processed-orders.index', {
                    limit: limit.value,
                    page: page.value,
                    withUsedStorageVolume: true,
                    q: searchString.value,
                })
            )
            .then((response) => {
                orders.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    }

    function changePage(newPage: number) {
        page.value = newPage;
        fetchOrders();
    }

    const search = debounce(() => {
        page.value = 1;
        fetchOrders();
    }, 500);

    function changeLimit(newLimit: number) {
        limit.value = newLimit;
        page.value = 1;
        fetchOrders();
    }

    const sendOffer = (order: Order) => {
        sendOfferModal.value?.open(order);
    };

    const sendOrderConfirmation = (order: Order) => {
        sendOrderConfirmationModal.value?.open(order);
    };

    const ship = (order: Order) => {
        sendOrderConfirmationModal.value?.open(order);
    };

    const cancelOrder = (order: Order) => {
        dialog.error({
            title: 'Cancel Order',
            content: 'Are you sure you want to cancel this order?',
            positiveText: 'Cancel',
            transformOrigin: 'center',
            negativeText: 'Cancel',
            onPositiveClick: () => {
                window.axios.delete(route('processed-orders.destroy', order.id)).then(() => {
                    message.success('Order cancelled successfully');
                    fetchOrders();
                });
            },
        });
    };

    const viewOrderDetails = (order: Order) => {
        selectedOrder.value = order;
        isOrderDetailsOpen.value = true;
    };

    const closeOrderDetails = () => {
        isOrderDetailsOpen.value = false;
        selectedOrder.value = null;
    };

    const onOrderUpdated = () => {
        fetchOrders();
    };
</script>

<template>
    <SendOfferModal ref="sendOfferModal" @updated="fetchOrders()" />
    <SendOrderConfirmationModal ref="sendOrderConfirmationModal" @updated="fetchOrders()" />
    <OrderDetailsSheet
        :is-open="isOrderDetailsOpen"
        :order="selectedOrder"
        @close="closeOrderDetails"
        @updated="onOrderUpdated" />
    <div class="mb-4 flex items-center justify-between">
        <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li class="grid items-center grid-cols-12 gap-x-6 px-4 py-2 bg-gray-50">
            <div class="col-span-1 font-semibold uppercase text-xs">Order ID</div>
            <div class="col-span-3 font-semibold uppercase text-xs">Customer</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Ordered At</div>
            <div class="col-span-2 font-semibold uppercase text-xs">Status</div>
            <div class="col-span-1 font-semibold uppercase text-xs">Total</div>
            <div class="col-span-3 font-semibold uppercase text-xs text-right">Actions</div>
        </li>
        <li v-for="order in orders" :key="order.id" class="grid items-center grid-cols-12 gap-x-6 px-4 py-4">
            <div class="flex items-center gap-x-4 col-span-1">
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900"><small>#</small>{{ order.id }}</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-x-2 col-span-3">
                <Avatar :user="order.user" :size="42" />
                <div class="min-w-0">
                    <div class="flex items-start">
                        <p class="text-sm font-semibold leading-4 text-gray-900">{{ order.user?.name }}</p>
                    </div>
                    <p class="whitespace-nowrap py-0.5 text-xs font-medium" v-if="order.user?.role === 'partner'">
                        ({{ order.user.organization?.name }})
                    </p>
                </div>
            </div>
            <div class="col-span-2 font-semibold">
                <time :datetime="order.orderedAt">{{ useDateFormat(order.orderedAt) }}</time>
            </div>
            <div class="col-span-2">
                <OrderStatusTag :status="order.status" />
            </div>

            <div class="flex flex-none items-center gap-x-4 col-span-1">
                <div class="flex items-center gap-x-3 font-semibold">
                    € {{ order.totalPrice + order.shippingCost - (order.discount ?? 0) }}
                </div>
            </div>
            <div class="flex items-center gap-x-3 col-span-3 justify-end">
                <n-tooltip>
                    <template #trigger>
                        <button
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                            @click="viewOrderDetails(order)">
                            <fa-icon :icon="['far', 'eye']" />
                        </button>
                    </template>
                    <span>View Details</span>
                </n-tooltip>
                <n-tooltip
                    v-if="
                        (order.status !== 'cancelled' && order.status === 'confirmed') || order.status === 'declined'
                    ">
                    <template #trigger>
                        <button
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                            @click="sendOffer(order)">
                            <fa-icon :icon="['far', 'paper-plane']" />
                        </button>
                    </template>
                    <span>Send Offer</span>
                </n-tooltip>
                <n-tooltip v-if="order.status !== 'cancelled' && order.status === 'accepted'">
                    <template #trigger>
                        <button
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                            @click="sendOrderConfirmation(order)">
                            <fa-icon :icon="['far', 'paper-plane']" />
                        </button>
                    </template>
                    <span>Send Order Confirmation</span>
                </n-tooltip>
                <n-tooltip v-if="order.status !== 'cancelled' && order.status === 'processing'">
                    <template #trigger>
                        <button
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                            @click="ship(order)">
                            <fa-icon :icon="['far', 'paper-plane']" />
                        </button>
                    </template>
                    <span>Ship Order</span>
                </n-tooltip>
                <n-tooltip v-if="order.status !== 'cancelled'">
                    <template #trigger>
                        <button
                            class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                            @click="cancelOrder(order)">
                            <fa-icon :icon="['far', 'file-slash']" />
                        </button>
                    </template>
                    <span>Cancel Order</span>
                </n-tooltip>
            </div>
        </li>
    </ul>
    <div class="mt-6 flex justify-center">
        <n-pagination
            v-model:page="page"
            v-model:page-size="limit"
            :item-count="itemCount"
            :page-sizes="[7, 14, 21, 28]"
            show-size-picker
            @update:page="changePage"
            @update:page-size="changeLimit" />
    </div>
</template>
