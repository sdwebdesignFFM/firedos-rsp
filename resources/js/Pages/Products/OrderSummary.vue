<script setup lang="ts">
    import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
    import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
    import ShopHeader from './Partials/ShopHeader.vue';
    import { Order } from '../../types/order';
    import { BackendResource } from '../../types/backend-resource';
    import { useCurrency } from '../../Composables/useCurrency';
    import { NButton, NPopselect, SelectOption, NInput } from 'naive-ui';
    import { ref, onMounted } from 'vue';
    import { OrderItem } from '../../types/order-items';
    import ProductList from './Partials/ProductList.vue';

    const props = defineProps<{
        activeOrder: BackendResource<Order>;
    }>();

    const page = usePage();

    const { formatCurrency } = useCurrency();
    const addressForm = useForm({
        email: '',
        name: '',
        company: '',
        address: '',
        apartment: '',
        city: '',
        country: '',
        region: '',
        postalCode: '',
        phone: '',
    });

    onMounted(() => {
        addressForm.email = page.props.auth.user.email;
        addressForm.name = page.props.auth.user.name;
    });

    function removeOrderItem(orderItem: OrderItem) {
        console.log(orderItem);

        router.delete(route('order-items.destroy', orderItem.id), {
            preserveScroll: true,
            preserveState: true,
        });
    }

    function updateQuantity(data: { orderItem: OrderItem; quantity: number }) {
        console.log(data);

        router.put(
            route('order-items.update', data.orderItem.id),
            {
                quantity: data.quantity,
            },
            { preserveScroll: true, preserveState: true }
        );
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Order summary" />
        <main class="container mx-auto px-4 pb-24 sm:px-6 lg:px-8">
            <ShopHeader :active-order="activeOrder" />
            <div class="mx-auto max-w-2xl lg:max-w-none">
                <h1 class="sr-only">Checkout</h1>

                <form class="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16">
                    <div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Contact information</h2>

                            <div class="mt-4">
                                <label for="email-address" class="block text-sm font-semibold text-gray-700"
                                    >Email address</label
                                >
                                <div class="mt-1">
                                    <n-input v-model:value="addressForm.email" placeholder=""></n-input>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 border-t border-gray-200 pt-10">
                            <h2 class="text-lg font-semibold text-gray-900">Shipping information</h2>

                            <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                                <div class="sm:col-span-2">
                                    <label for="name" class="block text-sm font-semibold text-gray-700">Name</label>
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.name" placeholder=""></n-input>
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="company" class="block text-sm font-semibold text-gray-700"
                                        >Company</label
                                    >
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.company" placeholder=""></n-input>
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="address" class="block text-sm font-semibold text-gray-700"
                                        >Address</label
                                    >
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.address" placeholder=""></n-input>
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="apartment" class="block text-sm font-semibold text-gray-700"
                                        >Apartment, suite, etc.</label
                                    >
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.apartment" placeholder=""></n-input>
                                    </div>
                                </div>

                                <div>
                                    <label for="city" class="block text-sm font-semibold text-gray-700">City</label>
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.city" placeholder=""></n-input>
                                    </div>
                                </div>

                                <div>
                                    <label for="country" class="block text-sm font-semibold text-gray-700"
                                        >Country</label
                                    >
                                    <div class="mt-1">
                                        <select
                                            id="country"
                                            name="country"
                                            autocomplete="country-name"
                                            class="block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option>United States</option>
                                            <option>Canada</option>
                                            <option>Mexico</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label for="region" class="block text-sm font-semibold text-gray-700"
                                        >State / Province</label
                                    >
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.region" placeholder=""></n-input>
                                    </div>
                                </div>

                                <div>
                                    <label for="postal-code" class="block text-sm font-semibold text-gray-700"
                                        >Postal code</label
                                    >
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.postalCode" placeholder=""></n-input>
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="phone" class="block text-sm font-semibold text-gray-700">Phone</label>
                                    <div class="mt-1">
                                        <n-input v-model:value="addressForm.phone" placeholder=""></n-input>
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
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm">Subtotal</dt>
                                    <dd class="text-sm font-semibold text-gray-900">
                                        {{ formatCurrency(activeOrder.data.totalPrice) }}
                                    </dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm">Shipping</dt>
                                    <dd class="text-sm font-semibold text-gray-900">$5.00</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm">Taxes</dt>
                                    <dd class="text-sm font-semibold text-gray-900">$5.52</dd>
                                </div>
                                <div class="flex items-center justify-between border-t border-gray-200 pt-6">
                                    <dt class="text-base font-semibold">Total</dt>
                                    <dd class="text-base font-semibold text-gray-900">
                                        {{ formatCurrency(activeOrder.data.totalPrice) }}
                                    </dd>
                                </div>
                            </dl>

                            <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                                <div class="flex w-full flex-col">
                                    <n-button type="primary" size="large">Confirm order</n-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </AuthenticatedLayout>
</template>
