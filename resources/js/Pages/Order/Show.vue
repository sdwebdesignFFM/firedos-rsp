<script setup lang="ts">
    import { Order } from '@/types/order';
    import { useCurrency } from '@composables/useCurrency';
    import { Head, Link, router } from '@inertiajs/vue3';
    import { BackendResource } from '@models/backend-resource';
    import { NButton, useMessage } from 'naive-ui';
    import { computed, ref } from 'vue';
    import DeclineOrderModal from './Partials/DeclineOrderModal.vue';

    const props = defineProps<{
        order: BackendResource<Order>;
    }>();

    const message = useMessage();
    const declineOrderModal = ref<InstanceType<typeof DeclineOrderModal> | null>(null);

    const { formatCurrency } = useCurrency();

    const payableAmount = computed(() => {
        return props.order.data.totalPrice + props.order.data.shippingCost - (props.order.data.discount ?? 0);
    });

    const declineOrder = () => {
        declineOrderModal.value?.open();
    };

    const acceptOffer = () => {
        router.patch(
            route('orders.accept', props.order.data.id),
            {},
            {
                onSuccess: () => {
                    message.success('Offer accepted successfully.');
                },
            }
        );
    };
</script>

<template>
    <Head title="Order" />
    <DeclineOrderModal ref="declineOrderModal" :order="order.data" />
    <div class="mx-auto max-w-5xl sm:px-6 lg:px-8 lg:pb-24">
        <div class="rounded bg-white px-4 pb-24 pt-8 shadow-sm sm:px-6 sm:pt-12 lg:px-8 lg:py-16">
            <div class="mx-auto max-w-3xl">
                <!-- Confirmed -->
                <div class="max-w-xl" v-if="order.data.status === 'confirmed'">
                    <h1 class="text-base font-semibold text-red-700">Thank you!</h1>
                    <p class="mt-2 text-4xl font-bold tracking-tight">Your enquiry has been placed.</p>
                    <p class="mt-2 text-base text-gray-500">
                        Your enquiry #{{ order.data.id }} will be verified. We will inform you when about the status of
                        your order.
                    </p>
                </div>

                <!-- Pending -->
                <div class="max-w-xl" v-if="order.data.status === 'pending'">
                    <p class="mt-2 text-4xl font-bold tracking-tight">New offer.</p>
                    <p class="mt-2 text-base text-gray-500">
                        Your order #{{ order.data.id }} has been confirmed!<br />
                        We have <strong>added the shipping costs</strong> and attached the documents for the offer,
                        which you can download.
                    </p>
                    <p class="mt-2 text-base text-gray-500">
                        If you have any questions, please contact us. <br />Otherwise you can confirm the offer by
                        clicking the button below.
                    </p>
                </div>

                <!-- Declined Offer -->
                <div class="max-w-xl" v-if="order.data.status === 'declined'">
                    <p class="mt-2 text-4xl font-bold tracking-tight">You have declined the offer.</p>
                    <p class="mt-2 text-base text-gray-500">We will inform you about the next steps........</p>
                </div>

                <!-- Accepted -->
                <div class="max-w-xl" v-if="order.data.status === 'accepted'">
                    <h1 class="text-base font-semibold text-red-700">Thank you!</h1>
                    <p class="mt-2 text-4xl font-bold tracking-tight">Waiting for order confirmation.</p>
                    <p class="mt-2 text-base text-gray-500">
                        You will let you know when your order is ready for shipping.
                    </p>
                </div>

                <!-- Processing -->
                <div class="max-w-xl" v-if="order.data.status === 'processing'">
                    <h1 class="text-base font-semibold text-red-700">Thank you!</h1>
                    <p class="mt-2 text-4xl font-bold tracking-tight">Your order is being processed.</p>
                    <p class="mt-2 text-base text-gray-500">
                        We have sent you the order confirmation via email. You can also download it below. <br />You
                        will let you know when your order is ready for shipping.
                    </p>
                </div>

                <!-- Shipped -->
                <div class="max-w-xl" v-if="order.data.status === 'shipped'">
                    <h1 class="text-base font-semibold text-red-700">Thank you!</h1>
                    <p class="mt-2 text-4xl font-bold tracking-tight">Your order has been shipped.</p>
                    <p class="mt-2 text-base text-gray-500">
                        Below you can download the shipping documents and the invoice. <br />
                        Thank you for your order.
                    </p>
                </div>

                <section class="my-6" v-if="order.data.status !== 'confirmed' && order.data.status !== 'declined'">
                    <div>
                        <h3 class="text-sm mb-2 font-semibold">Attached Documents</h3>
                        <ul class="flex items-center flex-wrap gap-3">
                            <li v-for="offerFile in order.data.offerFiles" :key="offerFile.id">
                                <a
                                    class="px-4 hover:bg-gray-100 py-2 block border-gray-200 rounded border"
                                    :href="offerFile.original_url"
                                    target="_blank">
                                    <fa-icon :icon="['far', 'fa-file']" class="mr-2" />
                                    {{ offerFile.name }}
                                </a>
                            </li>
                            <li
                                v-for="orderConfirmationFile in order.data.orderConfirmationFiles"
                                :key="orderConfirmationFile.id">
                                <a
                                    class="px-4 hover:bg-gray-100 py-2 block border-gray-200 rounded border"
                                    :href="orderConfirmationFile.original_url"
                                    target="_blank">
                                    <fa-icon :icon="['far', 'fa-file']" class="mr-2" />
                                    {{ orderConfirmationFile.name }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </section>

                <section aria-labelledby="order-heading" class="mt-10 border-t border-gray-200">
                    <h2 id="order-heading" class="sr-only">Your order</h2>

                    <h3 class="sr-only">Items</h3>
                    <div
                        v-for="orderItem in order.data.orderItems"
                        :key="orderItem.product?.id"
                        class="flex space-x-6 border-b border-gray-200 py-10">
                        <img
                            :src="orderItem.product?.featured_image?.original_url"
                            :alt="orderItem.product?.featured_image?.original_url"
                            class="h-20 w-20 flex-none rounded-lg bg-gray-100 object-cover object-center sm:h-40 sm:w-40" />
                        <div class="flex flex-auto flex-col">
                            <div>
                                <h4 class="font-semibold text-gray-900">
                                    <Link
                                        class="hover:underline"
                                        :href="route('products.show', orderItem.product?.id)"
                                        >{{ orderItem.product?.name }}</Link
                                    >
                                </h4>
                                <p class="mt-2 text-sm text-gray-600" v-html="orderItem.product?.description"></p>
                            </div>
                            <div class="mt-6 flex flex-1 items-end">
                                <dl class="flex space-x-4 divide-x divide-gray-200 text-sm sm:space-x-6">
                                    <div class="flex">
                                        <dt class="font-semibold text-gray-900">Quantity</dt>
                                        <dd class="ml-2 text-gray-700">{{ orderItem.quantity }}</dd>
                                    </div>
                                    <div class="flex pl-4 sm:pl-6">
                                        <dt class="font-semibold text-gray-900">Price</dt>
                                        <dd class="ml-2 text-gray-700">
                                            {{ formatCurrency(orderItem.priceAtTimeOfPurchase) }}
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>

                    <div class="sm:ml-40 sm:pl-6">
                        <h3 class="sr-only">Your information</h3>

                        <h4 class="sr-only">Addresses</h4>
                        <dl class="grid grid-cols-2 gap-x-6 py-10 text-sm">
                            <div>
                                <dt class="font-semibold text-gray-900">Shipping address</dt>
                                <dd class="mt-2 text-gray-700">
                                    <address class="not-italic">
                                        <span class="block">{{ order.data.user?.organization?.name }}</span>
                                        <span class="block">{{ order.data.billingAddress?.street }}</span>
                                        <span class="block">
                                            {{ order.data.billingAddress?.zip_code }}
                                            {{ order.data.billingAddress?.city }}
                                        </span>
                                    </address>
                                </dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-gray-900">Billing address</dt>
                                <dd class="mt-2 text-gray-700">
                                    <address class="not-italic">
                                        <span class="block">{{ order.data.user?.organization?.name }}</span>
                                        <span class="block">{{ order.data.shippingAddress?.street }}</span>
                                        <span class="block"
                                            >{{ order.data.shippingAddress?.zip_code }}
                                            {{ order.data.shippingAddress?.city }}</span
                                        >
                                    </address>
                                </dd>
                            </div>
                        </dl>

                        <!-- <h4 class="sr-only">Payment</h4>
                        <dl class="grid grid-cols-2 gap-x-6 border-t border-gray-200 py-10 text-sm">
                            <div>
                                <dt class="font-semibold text-gray-900">Payment method</dt>
                                <dd class="mt-2 text-gray-700">
                                    <p>Apple Pay</p>
                                    <p>Mastercard</p>
                                    <p>
                                        <span aria-hidden="true">••••</span><span class="sr-only">Ending in </span>1545
                                    </p>
                                </dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-gray-900">Shipping method</dt>
                                <dd class="mt-2 text-gray-700">
                                    <p>DHL</p>
                                    <p>Takes up to 3 working days</p>
                                </dd>
                            </div>
                        </dl> -->

                        <h3 class="sr-only">Summary</h3>

                        <dl class="space-y-6 border-t border-gray-200 pt-10 text-sm">
                            <div class="flex justify-between">
                                <dt class="font-semibold text-gray-900">Subtotal</dt>
                                <dd class="text-gray-700">{{ formatCurrency(order.data.totalPrice) }}</dd>
                            </div>
                            <!-- <div class="flex justify-between">
                                <dt class="flex font-semibold text-gray-900">
                                    Discount
                                    <span class="ml-2 rounded-full bg-gray-200 px-2 py-0.5 text-xs text-gray-600"
                                        >FIREDOS30</span
                                    >
                                </dt>
                                <dd class="text-gray-700">-$18.00 (50%)</dd>
                            </div> -->
                            <div class="flex justify-between" v-if="order.data.shippingCost">
                                <dt class="font-semibold text-gray-900">Shipping</dt>
                                <dd class="text-gray-700">{{ formatCurrency(order.data.shippingCost) }}</dd>
                            </div>

                            <div class="flex justify-between" v-if="order.data.discount">
                                <dt class="font-semibold text-gray-900">Discount</dt>
                                <dd class="text-gray-700">{{ formatCurrency(order.data.discount) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="font-semibold text-gray-900">Total</dt>
                                <dd class="text-gray-900">
                                    {{ formatCurrency(payableAmount) }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </section>
                <section class="flex justify-end mt-10" v-if="order.data.status === 'pending'">
                    <div class="max-w-xl flex items-center gap-x-3 mt-4">
                        <n-button type="error" @click="declineOrder()">Decline Offer</n-button>
                        <n-button type="success" @click="acceptOffer()">Accept Offer</n-button>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
