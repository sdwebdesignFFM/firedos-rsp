<script setup lang="ts">
    import InputError from '@/Components/InputError.vue';
    import InputLabel from '@/Components/InputLabel.vue';
    import { useCurrency } from '@/Composables/useCurrency';
    import { BackendResource } from '@/types/backend-resource';
    import { Order } from '@/types/order';
    import { OrderItem } from '@/types/order-items';
    import { Head, router, useForm, usePage } from '@inertiajs/vue3';
    import { NAlert, NButton, NInput, NSelect, NSwitch } from 'naive-ui';
    import countries from '../../Utilities/countries.json';
    import ProductList from './Partials/ProductList.vue';
    import ShopHeader from './Partials/ShopHeader.vue';
    import { computed } from 'vue';

    const props = defineProps<{
        activeOrder: BackendResource<Order>;
    }>();

    const page = usePage();

    const { formatCurrency } = useCurrency();
    const creditBalance = computed(() => {
        return props.activeOrder.data.user?.organization?.organizationBudgetForCurrentYear?.budget_amount ?? 0;
    });

    const totalPrice = computed(() => {
        return Math.max(props.activeOrder.data.totalPrice - creditBalance.value, 0);
    });

    const chargedCreditBalance = computed(() => {
        // show the amount that will be used from the credit balance. e.g. if the credit is 100 and the price is 1€, show 1€. If the credit is 100 and the price is 150€, show 100€
        return Math.min(creditBalance.value, props.activeOrder.data.totalPrice);
    });

    const addressForm = useForm({
        hasDifferentShippingAddress: false,
        email: page.props.auth.user.data.email,
        name: '',
        street: '',
        additionalInformation: '',
        city: '',
        country: '',
        state: '',
        zipCode: '',
        phone: '',
    });

    function removeOrderItem(orderItem: OrderItem) {
        router.delete(route('order-items.destroy', orderItem.id), {
            preserveScroll: true,
            preserveState: true,
        });
    }

    function updateQuantity(data: { orderItem: OrderItem; quantity: number }) {
        router.put(
            route('order-items.update', data.orderItem.id),
            {
                quantity: data.quantity,
            },
            { preserveScroll: true, preserveState: true }
        );
    }

    const submit = () => {
        addressForm.post(route('orders.store'));
    };
</script>

<template>
    <Head title="Order summary" />
    <main class="container mx-auto px-4 pb-24 sm:px-6 lg:px-8 -mt-4">
        <ShopHeader :active-order="activeOrder" :sub-title="'Order Summary'" />
        <div class="mx-auto max-w-2xl lg:max-w-7xl">
            <h1 class="sr-only">Checkout</h1>

            <form class="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16">
                <div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Contact information</h2>
                        <div class="mt-4">
                            <InputLabel value="Email address" required />
                            <div class="mt-1">
                                <n-input
                                    v-model:value="addressForm.email"
                                    :status="addressForm.errors.email ? 'error' : 'success'"
                                    @change="addressForm.errors.email = ''"
                                    placeholder=""
                                    required />
                                <InputError :message="addressForm.errors.email" />
                            </div>
                        </div>
                    </div>
                    <!-- Billing Address -->
                    <div class="mt-10 border-t border-gray-200 pt-4">
                        <h2 class="text-lg font-semibold text-gray-900">
                            Billing <span v-if="!addressForm.hasDifferentShippingAddress">& Shipping</span> Address
                        </h2>
                        <address class="mt-2 flex flex-col">
                            <span>{{ $page.props.auth.user.data.organization?.name }}</span>
                            <span>{{ $page.props.auth.user.data.organization?.billingAddress?.street }}</span>
                            <span
                                >{{ $page.props.auth.user.data.organization?.billingAddress?.zip_code }}
                                {{ $page.props.auth.user.data.organization?.billingAddress?.city }}</span
                            >
                            <span>{{ $page.props.auth.user.data.organization?.billingAddress?.country }}</span>
                        </address>
                    </div>
                    <div class="mt-10 border-t border-gray-200 pt-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">Different Shipping information</h2>
                            <n-switch v-model:value="addressForm.hasDifferentShippingAddress" />
                        </div>

                        <div
                            class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4"
                            v-if="addressForm.hasDifferentShippingAddress">
                            <div class="sm:col-span-2">
                                <InputLabel value="Name" required />
                                <div class="mt-1">
                                    <n-input
                                        v-model:value="addressForm.name"
                                        :status="addressForm.errors.name ? 'error' : 'success'"
                                        @change="addressForm.errors.name = ''"
                                        placeholder=""
                                        required />
                                    <InputError :message="addressForm.errors.name" />
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <InputLabel value="Street" required />
                                <div class="mt-1">
                                    <n-input
                                        v-model:value="addressForm.street"
                                        :status="addressForm.errors.street ? 'error' : 'success'"
                                        @change="addressForm.errors.street = ''"
                                        placeholder="Example: 1234 Main St"
                                        required />
                                    <InputError :message="addressForm.errors.street" />
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <InputLabel value="Additional information" optional />
                                <div class="mt-1">
                                    <n-input
                                        type="textarea"
                                        v-model:value="addressForm.additionalInformation"
                                        :status="addressForm.errors.additionalInformation ? 'error' : 'success'"
                                        @change="addressForm.errors.additionalInformation = ''"
                                        placeholder="" />
                                    <InputError :message="addressForm.errors.additionalInformation" />
                                </div>
                            </div>

                            <div>
                                <InputLabel value="City" required />
                                <div class="mt-1">
                                    <n-input
                                        v-model:value="addressForm.city"
                                        :status="addressForm.errors.city ? 'error' : 'success'"
                                        @change="addressForm.errors.city = ''"
                                        placeholder=""
                                        required />
                                    <InputError :message="addressForm.errors.city" />
                                </div>
                            </div>

                            <div>
                                <InputLabel value="Country" required />
                                <div class="mt-1">
                                    <n-select
                                        :options="countries"
                                        v-model:value="addressForm.country"
                                        :status="addressForm.errors.country ? 'error' : 'success'"
                                        @update:value="addressForm.errors.country = ''"
                                        filterable
                                        placeholder="Select a country"
                                        required />
                                    <InputError :message="addressForm.errors.country" />
                                </div>
                            </div>

                            <div>
                                <InputLabel value="State/Province" required />
                                <div class="mt-1">
                                    <n-input
                                        v-model:value="addressForm.state"
                                        :status="addressForm.errors.state ? 'error' : 'success'"
                                        @change="addressForm.errors.state = ''"
                                        placeholder=""
                                        required />
                                    <InputError :message="addressForm.errors.state" />
                                </div>
                            </div>

                            <div>
                                <InputLabel value="ZIP / Postal" required />
                                <div class="mt-1">
                                    <n-input
                                        v-model:value="addressForm.zipCode"
                                        :status="addressForm.errors.zipCode ? 'error' : 'success'"
                                        @change="addressForm.errors.zipCode = ''"
                                        placeholder=""
                                        required />
                                    <InputError :message="addressForm.errors.zipCode" />
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <InputLabel value="Phone" required />
                                <div class="mt-1">
                                    <n-input
                                        v-model:value="addressForm.phone"
                                        :status="addressForm.errors.phone ? 'error' : 'success'"
                                        @change="addressForm.errors.phone = ''"
                                        placeholder=""
                                        required />
                                    <InputError :message="addressForm.errors.phone" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order summary -->
                <div class="mt-10 lg:mt-0">
                    <h2 class="text-lg font-semibold text-gray-900">Order summary</h2>

                    <div class="mt-4 rounded border border-gray-200 bg-white shadow-sm">
                        <h3 class="sr-only">Items in your cart</h3>
                        <ProductList
                            :order-items="activeOrder.data.orderItems"
                            size="large"
                            @remove="removeOrderItem($event)"
                            @update-quantity="updateQuantity($event)" />
                        <dl class="space-y-6 border-t border-gray-200 px-4 py-6 sm:px-6">
                            <n-alert
                                title="Your cart is empty"
                                type="warning"
                                v-if="activeOrder.data.orderItems.length === 0">
                                Please add some products to your cart before proceeding.
                            </n-alert>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm">Subtotal</dt>
                                <dd class="text-sm font-semibold text-gray-900">
                                    {{ formatCurrency(activeOrder.data.totalPrice) }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm">Shipping</dt>
                                <dd class="text-sm font-medium text-gray-500">
                                    (total shipping cost will be calculated after ... )
                                </dd>
                            </div>
                            <!-- <div class="flex items-center justify-between">
                                <dt class="text-sm">Expected Taxes</dt>
                                <dd class="text-sm font-semibold text-gray-900">
                                    {{ formatCurrency(activeOrder.data.totalPrice * 0.19) }}
                                </dd>
                            </div> -->
                            <div class="flex items-center justify-between" v-if="creditBalance > 0">
                                <dt class="text-sm">Credit Balance</dt>
                                <dd class="text-sm font-semibold text-gray-900">
                                    {{ formatCurrency(creditBalance) }}
                                    <span v-if="creditBalance > 0" class="text-sm text-gray-500"
                                        >({{ formatCurrency(chargedCreditBalance) }} will be charged)</span
                                    >
                                </dd>
                            </div>
                            <div class="flex items-center justify-between border-t border-gray-200 pt-6">
                                <dt class="text-base font-semibold">Total</dt>
                                <dd class="text-base font-semibold text-gray-900">
                                    {{ formatCurrency(totalPrice) }}
                                </dd>
                            </div>
                        </dl>

                        <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                            <div class="flex w-full flex-col">
                                <n-button
                                    type="primary"
                                    size="large"
                                    :disabled="activeOrder.data.orderItems.length === 0"
                                    @click="submit()"
                                    >Confirm order</n-button
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
</template>
