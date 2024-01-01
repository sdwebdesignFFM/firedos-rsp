<script setup lang="ts">
    import { ref, onMounted } from 'vue';
    import SlideOver from '../../../Components/SlideOver.vue';
    import { Product } from '../../../types/product';
    import { useForm } from '@inertiajs/vue3';
    import { NButton, NInput, NInputNumber, NUpload, NRadioButton, NRadioGroup, NSelect } from 'naive-ui';
    import InputLabel from '../../../Components/InputLabel.vue';
    import InputError from '../../../Components/InputError.vue';
    import Counter from '../../../Components/Product/Counter.vue';
    import FilePicker from '../../../Components/FilePicker.vue';
    import FileIcon from '../../Folders/Partials/FileIcon.vue';
    import { File } from '../../../types/file';
    import { useReadableFileSize } from '../../../Composables/useReadableFileSize';
    import { ProductCategory } from '../../../types/productCategory';

    const props = defineProps<{
        categories?: ProductCategory[];
    }>();

    const categoryOptions = ref<{ label: string; value: number }[]>([]);
    const isOpen = ref(false);
    const isEditMode = ref(false);
    const product = ref<Product | null>(null);
    const selectedFile = ref<File | null>(null);
    const filePicker = ref<InstanceType<typeof FilePicker>>();

    const form = useForm<Omit<Product, 'created_at' | 'updated_at'> & { categoryIds: number[] }>({
        id: undefined,
        categoryIds: [],
        name: '',
        description: '',
        price: 0,
        quantity: 0,
        is_internal: false,
        is_digital: false,
        file_id: undefined,
        featured_image: undefined,
        gallery_images: [],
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
            form.id = product.id;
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
        isOpen.value = true;
    }

    function close() {
        isOpen.value = false;
    }

    defineExpose({ isOpen, form, product, open, close });

    function reset() {
        close();
        setTimeout(() => {
            form.reset();
            product.value = null;
            selectedFile.value = null;
            isEditMode.value = false;
        }, 500);
    }

    function submit() {
        form.post(route('products.store'), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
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

    function handleFeaturedImage(e: any[]) {
        form.featured_image = e[0].file;
    }

    function handleGalleryImages(e: any[]) {
        form.gallery_images = e.map((item) => item.file);
    }
</script>

<template>
    <SlideOver :is-open="isOpen" @close="reset()">
        <template #header-title>
            <span v-if="!isEditMode">Create Product</span>
            <span v-else>Update Product</span>
        </template>

        <form class="flex flex-1 flex-col gap-y-6" @submit.prevent="submit()">
            <div>
                <InputLabel for="name" value="Name" />
                <n-input
                    v-model:value="form.name"
                    @update-value="form.errors.name = ''"
                    type="text"
                    placeholder="Enter Product Name..." />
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
                <n-input
                    type="textarea"
                    rows="7"
                    v-model:value="form.description"
                    @update-value="form.errors.description = ''"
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
                <n-upload
                    :multiple="false"
                    :max="1"
                    list-type="image-card"
                    @update-file-list="handleFeaturedImage($event)">
                    <div class="flex flex-col p-4" v-if="!form.featured_image">
                        <fa-icon :icon="['fas', 'plus']" class="text-lg" />
                        <span>Upload</span>
                    </div>
                </n-upload>
                <InputError class="mt-1" :message="form.errors.featured_image" />
            </div>

            <div>
                <InputLabel for="gallery_images" value="Other Images" />
                <n-upload @update-file-list="handleGalleryImages($event)" list-type="image-card">
                    <div class="flex flex-col p-4">
                        <fa-icon :icon="['fas', 'plus']" class="text-lg" />
                        <span>Upload</span>
                    </div>
                </n-upload>
                <InputError class="mt-1" :message="form.errors.gallery_images" />
            </div>
        </form>

        <template #footer>
            <n-button @click="reset()" :disabled="form.processing">Cancel</n-button>
            <n-button
                @click="submit()"
                attr-type="submit"
                type="primary"
                :disabled="form.processing"
                :loading="form.processing">
                <span v-if="!isEditMode">Create</span>
                <span v-else>Update</span>
            </n-button>
        </template>
        <FilePicker ref="filePicker" @selected="onSelectedFile" />
    </SlideOver>
</template>
