<script setup lang="ts">
    import { Product } from '../../types/product';
    import { ref } from 'vue';
    import { Head, router } from '@inertiajs/vue3';
    import { useCurrency } from '@/Composables/useCurrency';
    import { NButton, useDialog, useMessage } from 'naive-ui';
    import { BackendResource } from '../../types/backend-resource';
    import Counter from '@/Components/Product/Counter.vue';
    import ShopHeader from './Partials/ShopHeader.vue';
    import { Order } from '../../types/order';
    import { useReadableFileSize } from '../../Composables/useReadableFileSize';
    import ProductSlideOver from './Partials/ProductSlideOver.vue';
    import { ProductCategory } from '../../types/productCategory';

    const props = defineProps<{
        product: BackendResource<Product>;
        productCategories: BackendResource<ProductCategory[]>;
        activeOrder?: BackendResource<Order>;
    }>();

    const { formatCurrency } = useCurrency();
    const dialog = useDialog();
    const message = useMessage();
    const quantity = ref(1);
    const productSlideOverRef = ref<InstanceType<typeof ProductSlideOver>>();

    const policies: any[] = [
        // { name: 'International delivery', icon: GlobeAmericasIcon, description: 'Get your order in 2 years' },
        // { name: 'Loyalty rewards', icon: CurrencyDollarIcon, description: "Don't look at other tees" },
    ];

    // const selectedColor = ref(product.colors[0]);
    // const selectedSize = ref(product.sizes[2]);

    function addToCart() {
        router.post(
            route('order-items.store'),
            {
                productId: props.product.data.id,
                quantity: quantity.value,
            },
            {
                onSuccess: () => {
                    showDialog();
                },
            }
        );
    }

    function showDialog() {
        dialog.success({
            title: 'Success',
            content: 'Product added to cart',
            positiveText: 'Go to checkout',
            positiveButtonProps: {
                type: 'primary',
                size: 'medium',
            },
            negativeText: 'Continue shopping',
            negativeButtonProps: {
                size: 'medium',
            },
            onPositiveClick: () => {
                router.visit(route('order-summary.index'));
            },
        });
    }

    function editProduct() {
        productSlideOverRef.value?.open(props.product.data);
    }

    function deleteProduct() {
        dialog.warning({
            title: 'Delete Product',
            content: 'Are you sure you want to delete this product?',
            transformOrigin: 'center',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            positiveText: 'Delete',
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'default', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('products.destroy', props.product.data.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Product deleted successfully.');
                    },
                });
            },
        });
    }
</script>

<template>
    <Head :title="product.data.name + ' - Shop'" />
    <div class="mx-auto mb-12 max-w-2xl sm:container sm:px-6 lg:px-8">
        <ShopHeader :active-order="activeOrder" :sub-title="product.data.name" />
        <div class="mb-4 flex w-full justify-end" v-if="$can('edit products')">
            <div class="flex space-x-3">
                <n-button type="primary" @click="editProduct()" v-if="$can('edit news')">Edit</n-button>
                <n-button @click="deleteProduct()" v-if="$can('edit news')">
                    <fa-icon :icon="['far', 'fa-trash']" />
                </n-button>
            </div>
        </div>
        <div class="bg-white py-16 shadow-sm sm:pb-24">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="lg:grid lg:auto-rows-min lg:grid-cols-12 lg:gap-x-8">
                    <div class="lg:col-span-5 lg:col-start-8">
                        <div class="flex justify-between">
                            <h1 class="text-3xl font-bold text-gray-900">{{ product.data.name }}</h1>
                        </div>
                        <!-- Reviews -->
                        <div class="mt-4">
                            <h2 class="sr-only">Reviews</h2>
                            <div class="flex items-center">
                                <p class="text-sm text-gray-700">
                                    <!-- {{ product.rating }} -->
                                    <span class="sr-only"> out of 5 stars</span>
                                </p>
                                <div class="ml-1 flex items-center">
                                    <fa-icon :icon="['fas', 'star']" class="h-5 w-5 text-sm text-yellow-400" />
                                    <!-- <StarIcon
                                            v-for="rating in [0, 1, 2, 3, 4]"
                                            :key="rating"
                                            :class="[
                                                product.rating > rating ? 'text-yellow-400' : 'text-gray-200',
                                                'h-5 w-5 flex-shrink-0',
                                            ]"
                                            aria-hidden="true" /> -->
                                </div>
                                <div aria-hidden="true" class="ml-4 text-sm text-gray-300">·</div>
                                <!-- <div class="ml-4 flex">
                                        <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500"
                                            >See all {{ product.reviewCount }} reviews</a
                                        >
                                    </div> -->
                            </div>
                        </div>
                    </div>

                    <!-- Image gallery -->
                    <div class="mt-8 lg:col-span-7 lg:col-start-1 lg:row-span-3 lg:row-start-1 lg:mt-0">
                        <h2 class="sr-only">Images</h2>

                        <div class="grid grid-cols-1 lg:grid-cols-2 lg:grid-rows-3 lg:gap-8">
                            <img
                                :src="product.data.featured_image?.original_url"
                                class="rounded-lg lg:col-span-2 lg:row-span-2" />
                            <img
                                v-for="image in product.data.gallery_images"
                                :key="image.id"
                                :src="image.original_url"
                                class="hidden lg:block" />
                        </div>
                    </div>

                    <div class="mt-8 lg:col-span-5">
                        <form>
                            <!-- Color picker -->
                            <!-- <div>
                                    <h2 class="text-sm font-semibold text-gray-900">Color</h2>

                                    <RadioGroup v-model="selectedColor" class="mt-2">
                                        <RadioGroupLabel class="sr-only">Choose a color</RadioGroupLabel>
                                        <div class="flex items-center space-x-3">
                                            <RadioGroupOption
                                                as="template"
                                                v-for="color in product.colors"
                                                :key="color.name"
                                                :value="color"
                                                v-slot="{ active, checked }">
                                                <div
                                                    :class="[
                                                        color.selectedColor,
                                                        active && checked ? 'ring ring-offset-1' : '',
                                                        !active && checked ? 'ring-2' : '',
                                                        'relative -m-0.5 flex cursor-pointer items-center justify-center rounded-full p-0.5 focus:outline-none',
                                                    ]">
                                                    <RadioGroupLabel as="span" class="sr-only">{{
                                                        color.name
                                                    }}</RadioGroupLabel>
                                                    <span
                                                        aria-hidden="true"
                                                        :class="[
                                                            color.bgColor,
                                                            'h-8 w-8 rounded-full border border-black border-opacity-10',
                                                        ]" />
                                                </div>
                                            </RadioGroupOption>
                                        </div>
                                    </RadioGroup>
                                </div> -->

                            <!-- Size picker -->
                            <!-- <div class="mt-8">
                                    <div class="flex items-center justify-between">
                                        <h2 class="text-sm font-semibold text-gray-900">Size</h2>
                                        <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500"
                                            >See sizing chart</a
                                        >
                                    </div>

                                    <RadioGroup v-model="selectedSize" class="mt-2">
                                        <RadioGroupLabel class="sr-only">Choose a size</RadioGroupLabel>
                                        <div class="grid grid-cols-3 gap-3 sm:grid-cols-6">
                                            <RadioGroupOption
                                                as="template"
                                                v-for="size in product.sizes"
                                                :key="size.name"
                                                :value="size"
                                                :disabled="!size.inStock"
                                                v-slot="{ active, checked }">
                                                <div
                                                    :class="[
                                                        size.inStock
                                                            ? 'cursor-pointer focus:outline-none'
                                                            : 'cursor-not-allowed opacity-25',
                                                        active ? 'ring-2 ring-indigo-500 ring-offset-2' : '',
                                                        checked
                                                            ? 'border-transparent bg-indigo-600 text-white hover:bg-indigo-700'
                                                            : 'border-gray-200 bg-white text-gray-900 hover:bg-gray-50',
                                                        'flex items-center justify-center rounded-md border px-3 py-3 text-sm font-semibold uppercase sm:flex-1',
                                                    ]">
                                                    <RadioGroupLabel as="span">{{ size.name }}</RadioGroupLabel>
                                                </div>
                                            </RadioGroupOption>
                                        </div>
                                    </RadioGroup>
                                </div> -->
                            <div class="flex items-center justify-between">
                                <Counter :min="1" v-model="quantity" v-if="!product.data.is_digital" />
                                <span v-else>Digital Download</span>
                                <!-- <n-input-number class="w-24" v-model:value="quantity" /> -->
                                <p class="flex flex-col text-right text-2xl font-bold text-gray-900">
                                    <span>{{ formatCurrency(product.data.price) }}</span>
                                    <span class="text-sm font-medium text-gray-500">+19% VAT included </span>
                                </p>
                            </div>
                            <div class="mt-8 flex flex-col gap-y-3">
                                <n-button type="primary" size="large" @click="addToCart()">Add to cart</n-button>
                            </div>
                        </form>

                        <!-- Product details -->
                        <div class="mt-10">
                            <h2 class="text-sm font-semibold text-gray-900">Description</h2>
                            <div
                                class="prose prose-sm mt-4 text-gray-500"
                                v-html="product.data.description"
                                v-if="product.data.description" />
                            <div v-else class="prose prose-sm mt-4 text-gray-500">No description available.</div>
                        </div>
                        <div class="mt-10" v-if="product.data.file">
                            <h2 class="text-sm font-semibold text-gray-900">File Details</h2>
                            <div class="prose prose-sm mt-4 text-gray-500">
                                After purchase you will receive a download link to the file.
                            </div>
                            <div class="prose prose-sm mt-4 text-gray-500">
                                Size: {{ useReadableFileSize(product.data.file?.size ?? 0) }}
                            </div>
                            <div class="prose prose-sm mt-4 text-gray-500">
                                Type: {{ product.data.file?.extension }}
                            </div>
                        </div>

                        <!-- <div class="mt-8 border-t border-gray-200 pt-8">
                                <h2 class="text-sm font-semibold text-gray-900">Fabric &amp; Care</h2>

                                <div class="prose prose-sm mt-4 text-gray-500">
                                    <ul role="list">
                                        <li v-for="item in product.details" :key="item">{{ item }}</li>
                                    </ul>
                                </div>
                            </div> -->

                        <!-- Policies -->
                        <section aria-labelledby="policies-heading" class="mt-10">
                            <h2 id="policies-heading" class="sr-only">Our Policies</h2>

                            <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                <div
                                    v-for="policy in policies"
                                    :key="policy.name"
                                    class="rounded-lg border border-gray-200 bg-gray-50 p-6 text-center">
                                    <dt>
                                        <component
                                            :is="policy.icon"
                                            class="mx-auto h-6 w-6 flex-shrink-0 text-gray-400"
                                            aria-hidden="true" />
                                        <span class="mt-4 text-sm font-semibold text-gray-900">{{ policy.name }}</span>
                                    </dt>
                                    <dd class="mt-1 text-sm text-gray-500">{{ policy.description }}</dd>
                                </div>
                            </dl>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <ProductSlideOver ref="productSlideOverRef" :categories="productCategories.data" />
</template>
