<script setup lang="ts">
    import { ref, onMounted } from 'vue';
    import SlideOver from '../../../Components/SlideOver.vue';
    import { Product } from '../../../types/product';
    import { useForm } from '@inertiajs/vue3';
    import { NButton, NInput, NInputNumber, NRadioButton, NRadioGroup, NSelect, useMessage } from 'naive-ui';
    import InputLabel from '../../../Components/InputLabel.vue';
    import InputError from '../../../Components/InputError.vue';
    import Counter from '../../../Components/Product/Counter.vue';
    import FilePicker from '../../../Components/FilePicker.vue';
    import FileIcon from '../../Folders/Partials/FileIcon.vue';
    import { File } from '../../../types/file';
    import { useReadableFileSize } from '../../../Composables/useReadableFileSize';
    import { ProductCategory } from '../../../types/productCategory';
    import ImageGalleryUpload from '../../../Components/ImageGalleryUpload.vue';
    import { ProductStoreForm } from '../../../types/product-store-form';
    import { ErpProduct } from '@/types/erp-product';
    import RichText from '../../../Components/Richtext/RichText.vue';

    const props = defineProps<{
        categories?: ProductCategory[];
    }>();

    const categoryOptions = ref<{ label: string; value: number }[]>([]);
    const erpProducts = ref<ErpProduct[]>([]);
    const erpProductsOptions = ref<{ label: string; value: number; disabled: boolean }[]>([]);
    const isOpen = ref(false);
    const hasLoadedERPProducts = ref(false);
    const isEditMode = ref(false);
    const message = useMessage();
    const productRef = ref<Product | null>(null);
    const selectedFile = ref<File | null>(null);
    const filePicker = ref<InstanceType<typeof FilePicker>>();

    // TODO: temp fix for ProductStoreForm type: https://github.com/inertiajs/inertia/pull/2181
    const form = useForm<any>({
        categoryIds: [],
        name: '',
        erp_id: undefined,
        description: '',
        price: 0,
        quantity: 0,
        is_internal: false,
        is_digital: false,
        file_id: undefined,
        temporary_featured_image: undefined,
        temporary_gallery_images: [],
        removed_image_ids: [],
    });

    onMounted(() => {
        categoryOptions.value =
            props.categories?.map((category) => ({
                label: category.name,
                value: category.id,
            })) ?? [];
    });

    function open(product?: Product) {
        if (product) {
            productRef.value = product;
            form.id = product.id;
            form.erp_id = product.erp_id;
            form.name = product.name;
            form.description = product.description ?? '';
            form.price = product.price;
            form.quantity = product.quantity;
            form.is_internal = product.is_internal;
            form.is_digital = product.is_digital;
            form.file_id = product.file_id ?? undefined;
            form.file = product.file;
            selectedFile.value = product.file ?? null;
            form.categoryIds = product.productCategories?.map((category) => category.id) ?? [];
            form.featured_image = product.featured_image;
            form.gallery_images = product.gallery_images;

            isEditMode.value = true;
        }
        fetchERPProducts();
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, product: productRef, open, close });

    function reset() {
        form.reset();
        productRef.value = null;
        selectedFile.value = null;
        isEditMode.value = false;
        hasLoadedERPProducts.value = false;
        erpProducts.value = [];
        close();
    }

    function submit() {
        if (isEditMode.value) {
            update();
        } else {
            create();
        }
    }

    function create() {
        form.post(route('products.store'), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                message.success('Product created successfully!');
            },
        });
    }

    function update() {
        form.put(route('products.update', productRef.value?.id), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                message.success('Product updated successfully!');
            },
        });
    }

    function format(value: number | null) {
        if (value === null) return '';
        return value.toLocaleString('de-DE');
    }

    function parseCurrency(input: string) {
        const nums = input.replace(/(\.|\$|\s)/g, '').trim();
        if (/^\d+(,(\d+)?)?$/.test(nums)) return Number(nums);
        console.log(nums, Number.NaN);

        return nums === '' ? null : Number.NaN;
    }

    function openFilePicker() {
        filePicker.value?.open();
    }

    function onSelectedFile(file: File) {
        selectedFile.value = file;
        form.file_id = file.id;
    }

    const fetchERPProducts = async () => {
        await window.axios.get(route('erp.products.index')).then((response) => {
            erpProducts.value = response.data;

            erpProductsOptions.value = response.data
                .filter((product: ErpProduct) => product.LANG === 'E')
                .map((product: ErpProduct) => ({
                    label: product.STEXT,
                    value: product.MATERIAL,
                    disabled: product.is_active,
                }));
            hasLoadedERPProducts.value = true;
        });
    };

    const setPriceForSelectedErpProduct = (erpId?: string) => {
        const selectedErpProduct = erpProducts.value.find((product) => product.MATERIAL === erpId);
        if (selectedErpProduct) {
            form.price = selectedErpProduct.PACKPRICE;
        }
    };
</script>

<template>
    <SlideOver :is-open="isOpen" @close="reset()">
        <template #header-title>
            <span v-if="!isEditMode">Create Product</span>
            <span v-else>Update Product</span>
        </template>

        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()" v-if="hasLoadedERPProducts">
            <div>
                <InputLabel for="erp_id" value="ERP Product" />
                <n-select
                    v-model:value="form.erp_id"
                    @update:value="setPriceForSelectedErpProduct(form.erp_id)"
                    :options="erpProductsOptions"
                    filterable
                    placeholder="Select a ERP Product..."
                    required />
                <InputError class="mt-1" :message="form.errors.erp_id" />
            </div>
            <div class="flex flex-col gap-y-6" v-if="form.erp_id">
                <div>
                    <InputLabel for="name" value="Name" />
                    <n-input
                        v-model:value="form.name"
                        @update-value="form.errors.name = ''"
                        type="text"
                        placeholder="Enter Custom Product Name..." />
                    <InputError class="mt-1" :message="form.errors.name" />
                </div>
                <div>
                    <InputLabel for="categoryIds" value="Categories" />
                    <n-select
                        v-model:value="form.categoryIds"
                        :options="categoryOptions"
                        filterable
                        multiple
                        placeholder="Select at least one Category..."
                        required />
                    <InputError class="mt-1" :message="form.errors.categoryIds" />
                </div>
                <div>
                    <InputLabel for="description" value="Description" />
                    <RichText
                        class="border border-gray-200"
                        v-model="form.description"
                        @update:model-value="form.errors.description = ''"
                        placeholder="Enter description..." />
                    <InputError class="mt-1" :message="form.errors.description" />
                </div>
                <div class="flex items-center gap-x-8">
                    <div>
                        <InputLabel class="mb-1" for="is_internal" value="Visibility" />
                        <n-radio-group v-model:value="form.is_internal" name="is_internal">
                            <n-radio-button :value="false" :label="'Default'" />
                            <n-radio-button :value="true" :label="'Only For Internal Use'" />
                        </n-radio-group>
                    </div>
                    <div>
                        <InputLabel class="mb-1" for="is_digital" value="Type" />
                        <n-radio-group v-model:value="form.is_digital" name="is_digital">
                            <n-radio-button :value="false" :label="'Physical'" />
                            <n-radio-button :value="true" :label="'Digital'" />
                        </n-radio-group>
                    </div>
                </div>
                <div v-if="!form.is_internal && !form.is_digital">
                    <InputLabel for="price" value="Price" />
                    <n-input-number
                        v-model:value="form.price"
                        @update-value="form.errors.price = ''"
                        placeholder="Enter price..."
                        :disabled="true"
                        :format="format"
                        :parse="parseCurrency">
                        <template #prefix> € </template>
                    </n-input-number>
                    <InputError class="mt-1" :message="form.errors.price" />
                </div>
                <div v-if="form.is_digital">
                    <InputLabel class="mb-1" for="File" value="Select a File from Data Storage" />
                    <div class="flex items-center gap-x-8">
                        <div class="flex w-full items-center px-4 py-2" v-if="selectedFile">
                            <FileIcon :file="selectedFile" class="mr-2 w-6 text-xl text-red-500" />
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold">{{ selectedFile?.name }}</span>
                                <span class="text-xs text-gray-500">{{ useReadableFileSize(selectedFile?.size) }}</span>
                            </div>
                        </div>
                        <n-button @click="openFilePicker()">
                            <fa-icon :icon="['far', 'repeat']" class="mr-2 text-sm" v-if="selectedFile" />
                            <fa-icon :icon="['far', 'plus']" class="mr-2 text-sm" v-else />
                            <span v-if="!selectedFile">Select File</span>
                            <span v-else>Change File</span>
                        </n-button>
                    </div>
                    <InputError class="mt-1" :message="form.errors.file_id" />
                </div>
                <div v-if="!form.is_digital">
                    <div class="w-28">
                        <Counter v-model="form.quantity" :min="0" placeholder="Enter quantity..." />
                    </div>
                    <InputError class="mt-1" :message="form.errors.quantity" />
                </div>
                <div>
                    <InputLabel for="featured_image" value="Featured Image" />
                    <ImageGalleryUpload
                        :images="productRef?.featured_image"
                        v-model:temporary-images="form.temporary_featured_image"
                        v-model:removed-image-ids="form.removed_image_ids" />
                    <InputError class="mt-1" :message="form.errors.temporary_featured_image" />
                </div>
                <div>
                    <InputLabel for="gallery_images" value="Other Images" />
                    <ImageGalleryUpload
                        :images="productRef?.gallery_images ?? []"
                        v-model:temporary-images="form.temporary_gallery_images"
                        v-model:removed-image-ids="form.removed_image_ids" />
                    <InputError class="mt-1" :message="form.errors.temporary_gallery_images" />
                </div>
            </div>
        </form>
        <div class="flex h-64 flex-col items-center justify-center" v-else>
            <fa-icon :icon="['fas', 'circle-notch']" class="animate-spin text-4xl text-red-500" />
            <span class="mt-2">Loading ERP Products...</span>
        </div>

        <template #footer>
            <n-button @click="reset()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="submit()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing"
                :loading="form.processing"
                v-if="hasLoadedERPProducts">
                <span v-if="!isEditMode">Create</span>
                <span v-else>Update</span>
            </n-button>
        </template>
        <FilePicker ref="filePicker" @selected="onSelectedFile" />
    </SlideOver>
</template>
