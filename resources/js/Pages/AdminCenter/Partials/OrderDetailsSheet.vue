<script setup lang="ts">
    import { Order } from '@/types/order';
    import { Sheet, SheetContent, SheetHeader, SheetTitle } from '@/Components/ui/sheet';
    import { Button } from '@/Components/ui/button';
    import { useCurrency } from '@composables/useCurrency';
    import { computed, ref } from 'vue';
    import OrderStatusTag from '@components/OrderStatusTag.vue';
    import Avatar from '@components/Avatar.vue';
    import useDateFormat from '@composables/useDateFormat';
    import { NButton, useMessage, useDialog } from 'naive-ui';
    import SendOfferModal from './SendOfferModal.vue';
    import SendOrderConfirmationModal from './SendOrderConfirmationModal.vue';

    const props = defineProps<{
        isOpen: boolean;
        order: Order | null;
    }>();

    const emit = defineEmits<{
        close: [];
        updated: [];
    }>();

    const { formatCurrency } = useCurrency();
    const message = useMessage();
    const dialog = useDialog();

    const sendOfferModal = ref<InstanceType<typeof SendOfferModal> | null>(null);
    const sendOrderConfirmationModal = ref<InstanceType<typeof SendOrderConfirmationModal> | null>(null);

    const open = computed({
        get: () => props.isOpen,
        set: (value) => {
            if (!value) {
                emit('close');
            }
        },
    });

    const payableAmount = computed(() => {
        if (!props.order) return 0;
        return props.order.totalPrice + props.order.shippingCost - (props.order.discount ?? 0);
    });

    const sendOffer = () => {
        if (props.order) {
            sendOfferModal.value?.open(props.order);
        }
    };

    const sendOrderConfirmation = () => {
        if (props.order) {
            sendOrderConfirmationModal.value?.open(props.order);
        }
    };

    const ship = () => {
        if (props.order) {
            sendOrderConfirmationModal.value?.open(props.order);
        }
    };

    const cancelOrder = () => {
        if (!props.order) return;
        dialog.error({
            title: 'Cancel Order',
            content: 'Are you sure you want to cancel this order?',
            positiveText: 'Yes, Cancel Order',
            transformOrigin: 'center',
            negativeText: 'No',
            onPositiveClick: () => {
                window.axios.delete(route('processed-orders.destroy', props.order!.id)).then(() => {
                    message.success('Order cancelled successfully');
                    emit('updated');
                    emit('close');
                });
            },
        });
    };

    const onModalUpdated = () => {
        emit('updated');
    };

    const onCloseSheet = () => {
        emit('close');
    };
</script>

<template>
    <SendOfferModal ref="sendOfferModal" @updated="onModalUpdated()" @close-sheet="onCloseSheet()" />
    <SendOrderConfirmationModal ref="sendOrderConfirmationModal" @updated="onModalUpdated()" @close-sheet="onCloseSheet()" />
    <Sheet v-model:open="open">
        <SheetContent
            v-if="order"
            side="right"
            class="w-[600px] sm:w-[800px] p-0 overflow-hidden !bg-white !max-w-[800px]">
            <SheetHeader class="px-6 py-4 border-b bg-white sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <SheetTitle class="text-2xl">Order #{{ order.id }}</SheetTitle>
                        <div class="flex items-center gap-3 mt-2">
                            <OrderStatusTag :status="order.status" />
                            <span class="text-sm text-gray-500">{{ useDateFormat(order.orderedAt) }}</span>
                        </div>
                    </div>
                </div>
            </SheetHeader>

            <div class="overflow-y-auto h-[calc(100vh-100px)] bg-white px-6 py-4">
                <!-- Customer Info -->
                <section class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Customer</h3>
                    <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                        <Avatar :user="order.user" :size="48" />
                        <div>
                            <p class="font-semibold text-gray-900">{{ order.user?.name }}</p>
                            <p class="text-sm text-gray-500" v-if="order.user?.role === 'partner'">
                                {{ order.user.organization?.name }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Status Messages -->
                <section class="mb-6 p-4 bg-blue-50 rounded-lg" v-if="order.status === 'confirmed'">
                    <h3 class="text-base font-semibold text-blue-900">Order Placed</h3>
                    <p class="mt-1 text-sm text-blue-700">
                        This enquiry is pending verification. Customer will be informed about the status.
                    </p>
                </section>

                <section class="mb-6 p-4 bg-yellow-50 rounded-lg" v-if="order.status === 'pending'">
                    <h3 class="text-base font-semibold text-yellow-900">Offer Sent</h3>
                    <p class="mt-1 text-sm text-yellow-700">
                        Offer with shipping costs has been sent. Waiting for customer acceptance.
                    </p>
                </section>

                <section class="mb-6 p-4 bg-red-50 rounded-lg" v-if="order.status === 'declined'">
                    <h3 class="text-base font-semibold text-red-900">Offer Declined</h3>
                    <p class="mt-1 text-sm text-red-700">Customer has declined the offer.</p>
                </section>

                <section class="mb-6 p-4 bg-green-50 rounded-lg" v-if="order.status === 'accepted'">
                    <h3 class="text-base font-semibold text-green-900">Offer Accepted</h3>
                    <p class="mt-1 text-sm text-green-700">Waiting for order confirmation to be sent.</p>
                </section>

                <section class="mb-6 p-4 bg-blue-50 rounded-lg" v-if="order.status === 'processing'">
                    <h3 class="text-base font-semibold text-blue-900">Processing</h3>
                    <p class="mt-1 text-sm text-blue-700">Order confirmation sent. Processing order for shipping.</p>
                </section>

                <section class="mb-6 p-4 bg-green-50 rounded-lg" v-if="order.status === 'shipped'">
                    <h3 class="text-base font-semibold text-green-900">Shipped</h3>
                    <p class="mt-1 text-sm text-green-700">Order has been shipped to customer.</p>
                </section>

                <!-- Attached Documents -->
                <section class="mb-6" v-if="order.offerFiles?.length || order.orderConfirmationFiles?.length">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Attached Documents</h3>
                    <ul class="flex flex-wrap gap-2">
                        <li v-for="offerFile in order.offerFiles" :key="offerFile.id">
                            <a
                                class="px-4 py-2 text-sm block border border-gray-200 rounded hover:bg-gray-50 transition"
                                :href="offerFile.original_url"
                                target="_blank">
                                <fa-icon :icon="['far', 'file']" class="mr-2" />
                                {{ offerFile.name }}
                            </a>
                        </li>
                        <li
                            v-for="orderConfirmationFile in order.orderConfirmationFiles"
                            :key="orderConfirmationFile.id">
                            <a
                                class="px-4 py-2 text-sm block border border-gray-200 rounded hover:bg-gray-50 transition"
                                :href="orderConfirmationFile.original_url"
                                target="_blank">
                                <fa-icon :icon="['far', 'file']" class="mr-2" />
                                {{ orderConfirmationFile.name }}
                            </a>
                        </li>
                    </ul>
                </section>

                <!-- Order Items -->
                <section class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Order Items</h3>
                    <div class="space-y-4">
                        <div
                            v-for="orderItem in order.orderItems"
                            :key="orderItem.product?.id"
                            class="flex gap-4 p-4 border border-gray-200 rounded-lg">
                            <img
                                :src="orderItem.product?.featured_image?.original_url"
                                :alt="orderItem.product?.name"
                                class="w-20 h-20 flex-none rounded-lg bg-gray-100 object-cover object-center" />
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-900">{{ orderItem.product?.name }}</h4>
                                <div class="mt-2 flex items-center gap-4 text-sm text-gray-600">
                                    <div>
                                        <span class="font-semibold">Qty:</span>
                                        {{ orderItem.quantity }}
                                    </div>
                                    <div>
                                        <span class="font-semibold">Price:</span>
                                        {{ formatCurrency(orderItem.priceAtTimeOfPurchase) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Addresses -->
                <section class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Addresses</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <h4 class="text-xs font-semibold text-gray-700 uppercase mb-2">Shipping Address</h4>
                            <address class="text-sm text-gray-600 not-italic">
                                <span class="block">{{ order.user?.organization?.name }}</span>
                                <span class="block">{{ order.billingAddress?.street }}</span>
                                <span class="block">
                                    {{ order.billingAddress?.zip_code }}
                                    {{ order.billingAddress?.city }}
                                </span>
                            </address>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <h4 class="text-xs font-semibold text-gray-700 uppercase mb-2">Billing Address</h4>
                            <address class="text-sm text-gray-600 not-italic">
                                <span class="block">{{ order.user?.organization?.name }}</span>
                                <span class="block">{{ order.shippingAddress?.street }}</span>
                                <span class="block">
                                    {{ order.shippingAddress?.zip_code }}
                                    {{ order.shippingAddress?.city }}
                                </span>
                            </address>
                        </div>
                    </div>
                </section>

                <!-- Order Summary -->
                <section class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Order Summary</h3>
                    <div class="space-y-3 p-4 bg-gray-50 rounded-lg">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold text-gray-900">{{ formatCurrency(order.totalPrice) }}</span>
                        </div>
                        <div class="flex justify-between text-sm" v-if="order.shippingCost">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-semibold text-gray-900">{{ formatCurrency(order.shippingCost) }}</span>
                        </div>
                        <div class="flex justify-between text-sm" v-if="order.discount">
                            <span class="text-gray-600">Discount</span>
                            <span class="font-semibold text-gray-900">-{{ formatCurrency(order.discount) }}</span>
                        </div>
                        <div class="flex justify-between text-base pt-3 border-t border-gray-200">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="font-bold text-gray-900">{{ formatCurrency(payableAmount) }}</span>
                        </div>
                    </div>
                </section>

                <!-- Action Buttons -->
                <section class="flex justify-between items-center gap-3 pb-6 sticky bottom-0 bg-white pt-4 border-t">
                    <Button v-if="order.status !== 'cancelled'" @click="cancelOrder()" variant="link" class="text-red-600 hover:text-red-700">
                        <fa-icon :icon="['far', 'times']" class="mr-2" />
                        Cancel Order
                    </Button>
                    <div class="flex gap-3">
                        <n-button @click="emit('close')">
                            Cancel
                        </n-button>
                        <n-button
                            v-if="
                                (order.status !== 'cancelled' && order.status === 'confirmed') ||
                                order.status === 'declined'
                            "
                            type="primary"
                            @click="sendOffer()">
                            <fa-icon :icon="['far', 'paper-plane']" class="mr-2" />
                            Send Offer
                        </n-button>
                        <n-button
                            v-if="order.status !== 'cancelled' && order.status === 'accepted'"
                            type="primary"
                            @click="sendOrderConfirmation()">
                            <fa-icon :icon="['far', 'paper-plane']" class="mr-2" />
                            Send Order Confirmation
                        </n-button>
                        <n-button v-if="order.status !== 'cancelled' && order.status === 'processing'" type="primary" @click="ship()">
                            <fa-icon :icon="['far', 'paper-plane']" class="mr-2" />
                            Ship Order
                        </n-button>
                    </div>
                </section>
            </div>
        </SheetContent>
    </Sheet>
</template>
