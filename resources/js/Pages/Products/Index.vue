<script setup lang="ts">
    import { Order } from '@/types/order';
    import { Product } from '@/types/product';
    import { ProductCategory } from '@/types/productCategory';
    import {
        Dialog,
        DialogPanel,
        Disclosure,
        DisclosureButton,
        DisclosurePanel,
        TransitionChild,
        TransitionRoot,
    } from '@headlessui/vue';
    import { Head, Link, router } from '@inertiajs/vue3';
    import { NButton, NCheckbox, NCheckboxGroup, NDropdown, NPagination, useDialog, useMessage } from 'naive-ui';
    import { onMounted, ref, watch } from 'vue';
    import { useCurrency } from '../../Composables/useCurrency';
    import { BackendResource } from '../../types/backend-resource';
    import ProductCategoryModal from './Partials/ProductCategoryModal.vue';
    import ProductSlideOver from './Partials/ProductSlideOver.vue';
    import ShopHeader from './Partials/ShopHeader.vue';

    const props = defineProps<{
        products: BackendResource<Product[]>;
        productCategories: BackendResource<ProductCategory[]>;
        activeOrder?: BackendResource<Order>;
    }>();

    const mobileFiltersOpen = ref(false);
    const productSlideOverRef = ref<InstanceType<typeof ProductSlideOver>>();
    const productCategoryModalRef = ref<InstanceType<typeof ProductCategoryModal>>();
    const breadcrumbs = [{ id: 1, name: 'Shop', href: '#' }];
    const filters = ref<any[]>([]);
    const activeCategoryFilters = ref<string[]>([]);
    const page = ref(1);
    const limit = ref(6);

    const { formatCurrency } = useCurrency();
    const dialog = useDialog();
    const message = useMessage();

    onMounted(() => {
        setFilters();
        setQueryParameters();
    });

    watch(
        () => props.productCategories.data,
        () => {
            setFilters();
        }
    );

    const changePage = (newPage: number) => {
        page.value = newPage;
        fetchProducts();
    };

    const changeLimit = (newLimit: number) => {
        limit.value = newLimit;
        page.value = 1;
        fetchProducts();
    };

    const setQueryParameters = () => {
        if (route().params['filter']) {
            const filter = route().params['filter'] as any;
            activeCategoryFilters.value = (filter['productCategories.slug'] as string).split(',');
            page.value = parseInt(route().params['page'] as string);
            limit.value = parseInt(route().params['limit'] as string);
        }
    };

    function setFilters() {
        filters.value = [];
        setCategoryFilter();
    }

    function setCategoryFilter() {
        filters.value.push({
            id: 'category',
            name: 'Categories',
            options: props.productCategories.data.map((category) => ({
                value: category.slug,
                label: category.name,
            })),
        });
    }

    function openProductSlideOver() {
        productSlideOverRef.value?.open();
    }

    function openCategoryModal() {
        productCategoryModalRef.value?.open();
    }

    function handleSelect(key: string, product: Product) {
        switch (key) {
            case 'edit':
                editProduct(product);
                break;
            case 'delete':
                deleteProduct(product.id);
                break;
            default:
                break;
        }
    }

    function editProduct(product: Product) {
        productSlideOverRef.value?.open(product);
    }

    const deleteProduct = (id?: number) => {
        dialog.warning({
            title: 'Delete Product',
            content: 'Are you sure you want to delete this product?',
            transformOrigin: 'center',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            positiveText: 'Delete',
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'default', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('products.destroy', id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        message.success('Product deleted successfully.');
                    },
                });
            },
        });
    };

    const changeCategory = () => {
        page.value = 1;
        fetchProducts();
    };

    const fetchProducts = () => {
        const filter = {
            'productCategories.slug': activeCategoryFilters.value.join(',') ?? null,
        };

        router.get(
            route('products.index'),
            { page: page.value, limit: limit.value, filter },
            {
                only: ['products'],
                preserveState: true,
                preserveScroll: false,
                onSuccess: () => {
                    window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
                },
            }
        );
    };
</script>
<template>
    <Head title="Shop" />
    <div class="container mx-auto pb-24 sm:px-6 lg:px-8 -mt-4">
        <ShopHeader :active-order="activeOrder" />
        <div class="flex items-start gap-x-10">
            <aside class="sticky top-36 w-56 shrink-0">
                <h2 class="sr-only">Filters</h2>
                <button type="button" class="inline-flex items-center lg:hidden" @click="mobileFiltersOpen = true">
                    <span class="text-sm font-semibold text-gray-700">Filters</span>
                    <i class="far fa-plus ml-1 h-5 w-5 flex-shrink-0 text-gray-400"></i>
                </button>
                <div class="flex flex-col gap-y-3" v-if="$can('create products')">
                    <n-button size="large" type="primary" @click="openProductSlideOver()">
                        <fa-icon :icon="['fas', 'plus']" class="mr-2" />
                        <span>New Product</span>
                    </n-button>
                    <n-button size="large" @click="openCategoryModal()">
                        <fa-icon :icon="['far', 'edit']" class="mr-2" />
                        <span>Manage Categories</span>
                    </n-button>
                </div>
                <div class="hidden lg:block" :class="$can('create products') ? 'mt-6' : ''">
                    <form class="space-y-10 divide-y divide-gray-200">
                        <div
                            v-for="(section, sectionIdx) in filters"
                            :key="section.name"
                            :class="sectionIdx === 0 ? null : 'pt-10'">
                            <fieldset>
                                <legend class="block text-sm font-semibold text-gray-900">
                                    {{ section.name }}
                                </legend>
                                <n-checkbox-group
                                    class="flex flex-col items-baseline gap-y-3 pt-6"
                                    v-model:value="activeCategoryFilters"
                                    @update:value="changeCategory()">
                                    <n-checkbox
                                        :value="option.value"
                                        :label="option.label"
                                        size="large"
                                        v-for="(option, optionIdx) in section.options"
                                        :key="option.value" />
                                </n-checkbox-group>
                            </fieldset>
                        </div>
                    </form>
                </div>
            </aside>
            <section class="flex-1 rounded border border-gray-200/70 bg-white">
                <div>
                    <!-- Mobile filter dialog -->
                    <TransitionRoot as="template" :show="mobileFiltersOpen">
                        <Dialog as="div" class="relative z-40 lg:hidden" @close="mobileFiltersOpen = false">
                            <TransitionChild
                                as="template"
                                enter="transition-opacity ease-linear duration-300"
                                enter-from="opacity-0"
                                enter-to="opacity-100"
                                leave="transition-opacity ease-linear duration-300"
                                leave-from="opacity-100"
                                leave-to="opacity-0">
                                <div class="fixed inset-0 bg-black bg-opacity-25" />
                            </TransitionChild>
                            <div class="fixed inset-0 z-40 flex">
                                <TransitionChild
                                    as="template"
                                    enter="transition ease-in-out duration-300 transform"
                                    enter-from="translate-x-full"
                                    enter-to="translate-x-0"
                                    leave="transition ease-in-out duration-300 transform"
                                    leave-from="translate-x-0"
                                    leave-to="translate-x-full">
                                    <DialogPanel
                                        class="relative ml-auto flex h-full w-full max-w-xs flex-col overflow-y-auto bg-white py-4 pb-6 shadow-xl">
                                        <div class="flex items-center justify-between px-4">
                                            <h2 class="text-lg font-semibold text-gray-900">Filters</h2>
                                            <button
                                                type="button"
                                                class="relative -mr-2 flex h-10 w-10 items-center justify-center p-2 text-gray-400 hover:text-gray-500"
                                                @click="mobileFiltersOpen = false">
                                                <span class="absolute -inset-0.5" />
                                                <span class="sr-only">Close menu</span>
                                                <i class="far fa-times h-6 w-6"></i>
                                            </button>
                                        </div>
                                        <!-- Filters -->
                                        <form class="mt-4">
                                            <Disclosure
                                                as="div"
                                                v-for="section in filters"
                                                :key="section.name"
                                                class="border-t border-gray-200 pb-4 pt-4"
                                                v-slot="{ open }">
                                                <fieldset>
                                                    <legend class="w-full px-2">
                                                        <DisclosureButton
                                                            class="flex w-full items-center justify-between p-2 text-gray-400 hover:text-gray-500">
                                                            <span class="text-sm font-semibold text-gray-900">{{
                                                                section.name
                                                            }}</span>
                                                            <span class="ml-6 flex h-7 items-center">
                                                                <span class="h-5 w-5" v-if="!open">
                                                                    <i class="far fa-chevron-down"></i>
                                                                </span>
                                                                <span class="h-5 w-5" v-if="open">
                                                                    <i class="far fa-chevron-up"></i>
                                                                </span>
                                                            </span>
                                                        </DisclosureButton>
                                                    </legend>
                                                    <DisclosurePanel class="px-4 pb-2 pt-4">
                                                        <n-checkbox-group
                                                            class="flex flex-col gap-y-6"
                                                            v-model:value="activeCategoryFilters"
                                                            @update:value="changeCategory()">
                                                            <n-checkbox
                                                                :value="option.value"
                                                                :label="option.label"
                                                                v-for="(option, optionIdx) in section.options"
                                                                :key="option.value" />
                                                        </n-checkbox-group>
                                                    </DisclosurePanel>
                                                </fieldset>
                                            </Disclosure>
                                        </form>
                                    </DialogPanel>
                                </TransitionChild>
                            </div>
                        </Dialog>
                    </TransitionRoot>
                    <main class="px-4 lg:px-8">
                        <div class="pb-8 pt-12 lg:grid lg:grid-cols-3 lg:gap-x-8 xl:grid-cols-4">
                            <section aria-labelledby="product-heading" class="mt-6 lg:col-span-2 lg:mt-0 xl:col-span-4">
                                <h2 id="product-heading" class="sr-only">Products</h2>
                                <div
                                    class="grid grid-cols-1 gap-y-4 sm:grid-cols-2 sm:gap-x-6 sm:gap-y-10 lg:gap-x-8 xl:grid-cols-3">
                                    <div
                                        v-for="product in products.data"
                                        :key="product.id"
                                        class="group relative flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white">
                                        <div
                                            class="aspect-h-4 aspect-w-3 bg-gray-200 sm:aspect-none group-hover:opacity-75 sm:h-96">
                                            <img
                                                :src="product.featured_image?.original_url || '/img/FD_placeholder.png'"
                                                alt=""
                                                class="h-full w-full object-center sm:h-full sm:w-full bg-white"
                                                :class="product.featured_image ? 'object-contain' : 'object-cover'" />
                                        </div>
                                        <div class="flex flex-1 flex-col space-y-2 p-4">
                                            <h3 class="text-sm font-semibold text-gray-900">
                                                <Link :href="route('products.show', product.id)" prefetch>
                                                    <span aria-hidden="true" class="absolute inset-0 z-10" />
                                                    {{ product.name }}
                                                </Link>
                                            </h3>
                                            <p
                                                class="line-clamp-5 text-sm text-gray-500"
                                                v-html="product.description"></p>
                                            <div class="flex flex-1 flex-col justify-end">
                                                <p class="text-sm italic text-gray-500" v-if="product.is_digital">
                                                    Digital product
                                                </p>
                                                <div class="flex justify-between">
                                                    <p class="text-base font-semibold text-gray-900">
                                                        {{ formatCurrency(product.price) }}
                                                    </p>
                                                    <n-dropdown
                                                        trigger="click"
                                                        :show-arrow="true"
                                                        :options="[
                                                            { label: 'Edit', key: 'edit' },
                                                            { label: 'Delete', key: 'delete' },
                                                        ]"
                                                        @select="handleSelect($event, product)"
                                                        v-if="$can('edit products')">
                                                        <button
                                                            class="icon z-20 h-6 w-6 rounded text-sm hover:bg-gray-100 focus:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-300 focus:ring-offset-2 focus:ring-offset-gray-50">
                                                            <fa-icon
                                                                :icon="['far', 'ellipsis']"
                                                                class="text-gray-500" />
                                                        </button>
                                                    </n-dropdown>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-center">
                                    <n-pagination
                                        v-model:page="page"
                                        v-model:page-size="limit"
                                        :item-count="products.meta.total"
                                        :page-sizes="[6, 12, 18, 24]"
                                        show-size-picker
                                        show
                                        @update:page="changePage"
                                        @update:page-size="changeLimit">
                                        <template #prefix="{ itemCount }">
                                            {{ itemCount }} items total
                                        </template></n-pagination
                                    >
                                </div>
                            </section>
                        </div>
                    </main>
                </div>
            </section>
        </div>
    </div>
    <ProductCategoryModal ref="productCategoryModalRef" :categories="productCategories.data" />
    <ProductSlideOver ref="productSlideOverRef" :categories="productCategories.data" />
</template>
