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
    import { Tab, TabGroup, TabList, TabPanel, TabPanels } from '@headlessui/vue';
    import { computed } from 'vue';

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
    const allImages = computed(() => {
        return [props.product.data.featured_image, ...(props.product.data.gallery_images ?? [])];
    });

    const addToCart = () => {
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
    };

    const showDialog = () => {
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
    };

    const editProduct = () => {
        productSlideOverRef.value?.open(props.product.data);
    };

    const deleteProduct = () => {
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
    };
</script>

<template>
    <Head :title="product.data.name + ' - Shop'" />
    <div class="mx-auto mb-12 max-w-2xl sm:container sm:px-6 lg:px-8">
        <ShopHeader :active-order="activeOrder" :sub-title="product.data.name" />
        <div class="mx-auto max-w-7xl">
            <div class="mb-4 flex w-full justify-end" v-if="$can('edit products')">
                <div class="flex space-x-3">
                    <n-button type="primary" @click="editProduct()" v-if="$can('edit news')">Edit</n-button>
                    <n-button @click="deleteProduct()" v-if="$can('edit news')">
                        <fa-icon :icon="['far', 'fa-trash']" />
                    </n-button>
                </div>
            </div>
        </div>
        <div class="mx-auto max-w-7xl bg-white py-16 shadow-sm sm:px-6 sm:pb-24 sm:pt-16 lg:px-16">
            <div class="mx-auto max-w-2xl pb-16 lg:max-w-none">
                <!-- Product -->
                <div class="lg:grid lg:grid-cols-2 lg:items-start lg:gap-x-8">
                    <!-- Image gallery -->
                    <TabGroup as="div" class="flex flex-col-reverse">
                        <!-- Image selector -->
                        <div class="mx-auto mt-6 hidden w-full max-w-2xl sm:block lg:max-w-none">
                            <TabList class="grid grid-cols-4 gap-6">
                                <Tab
                                    v-for="image in allImages"
                                    :key="image?.id"
                                    class="relative flex h-24 cursor-pointer items-center justify-center rounded-md bg-white text-sm font-semibold uppercase text-gray-900 hover:bg-gray-50 focus:outline-none focus:ring focus:ring-opacity-50 focus:ring-offset-4"
                                    v-slot="{ selected }">
                                    <span class="sr-only">{{ image?.id }}</span>
                                    <span class="absolute inset-0 overflow-hidden rounded-md">
                                        <img
                                            :src="image?.original_url ?? '/img/FD_placeholder.png'"
                                            alt=""
                                            class="h-full w-full object-contain object-center" />
                                    </span>
                                    <span
                                        :class="[
                                            selected ? 'ring-red-700' : 'ring-transparent',
                                            'pointer-events-none absolute inset-0 rounded-md ring-2 ring-offset-2',
                                        ]"
                                        aria-hidden="true" />
                                </Tab>
                            </TabList>
                        </div>
                        <TabPanels class="aspect-h-1 aspect-w-1 w-full">
                            <TabPanel v-for="image in allImages" :key="image?.id">
                                <div class="h-full w-full border border-gray-100 bg-gray-50">
                                    <img
                                        :src="image?.original_url ?? '/img/FD_placeholder.png'"
                                        :alt="image?.original_url"
                                        class="h-full w-full object-center sm:rounded-lg"
                                        :class="image?.original_url ? 'object-contain' : 'object-cover'" />
                                </div>
                            </TabPanel>
                        </TabPanels>
                    </TabGroup>
                    <!-- Product info -->
                    <div class="mt-10 px-4 sm:mt-16 sm:px-0 lg:mt-0">
                        <h1 class="flex flex-col">
                            <span class="text-3xl font-bold tracking-tight text-gray-900">
                                {{ product.data.name }}
                            </span>
                            <small v-if="product.data.is_digital">Digital Download</small>
                        </h1>
                        <div class="mt-3">
                            <h2 class="sr-only">Product information</h2>
                            <p class="text-3xl tracking-tight text-gray-900">
                                {{ formatCurrency(product.data.price) }}
                            </p>
                            <span class="text-sm font-medium text-gray-500">+19% VAT included </span>
                        </div>
                        <!-- Reviews -->
                        <div class="mt-3">
                            <h3 class="sr-only">Reviews</h3>
                            <div class="flex items-center">
                                <div class="flex items-center">
                                    <fa-icon :icon="['fas', 'star']" class="h-5 w-5 text-red-700" />
                                    <fa-icon :icon="['fas', 'star']" class="h-5 w-5 text-red-700" />
                                    <fa-icon :icon="['fas', 'star']" class="h-5 w-5 text-red-700" />
                                    <fa-icon :icon="['fas', 'star']" class="h-5 w-5 text-red-700" />
                                    <fa-icon :icon="['fal', 'star']" class="h-5 w-5 text-red-700" />
                                    <!-- <StarIcon
                                        v-for="rating in [0, 1, 2, 3, 4]"
                                        :key="rating"
                                        :class="[
                                            product.rating > rating ? 'text-red-700' : 'text-gray-300',
                                            'h-5 w-5 flex-shrink-0',
                                        ]"
                                        aria-hidden="true" /> -->
                                </div>
                            </div>
                        </div>
                        <div class="mt-6">
                            <h3 class="sr-only">Description</h3>
                            <div
                                class="space-y-6 text-base text-gray-700 prose prose-sm max-w-none prose-a:text-red-600"
                                v-html="product.data.description" />
                        </div>
                        <form class="mt-6">
                            <div class="mt-10 flex">
                                <Counter :min="1" v-model="quantity" v-if="!product.data.is_digital" />
                            </div>
                            <div class="mt-4 grid grid-cols-12">
                                <div class="col-span-8 flex flex-col gap-y-3">
                                    <n-button type="primary" size="large" @click="addToCart()">Add to cart</n-button>
                                </div>
                                <button
                                    type="button"
                                    class="ml-4 flex flex-1 items-center justify-center rounded-md px-3 py-3 text-gray-400 hover:bg-gray-100 hover:text-gray-500">
                                    <!-- <HeartIcon class="h-6 w-6 flex-shrink-0" aria-hidden="true" /> -->
                                    <span class="sr-only">Add to favorites</span>
                                </button>
                            </div>
                        </form>
                        <section aria-labelledby="details-heading" class="mt-12">
                            <h2 id="details-heading" class="sr-only">Additional details</h2>
                            <div class="divide-y divide-gray-200 border-t">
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
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <ProductSlideOver ref="productSlideOverRef" :categories="productCategories.data" />
</template>
