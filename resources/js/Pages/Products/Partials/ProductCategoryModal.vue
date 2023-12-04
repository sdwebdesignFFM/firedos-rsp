<script setup lang="ts">
    import { ref } from 'vue';
    import { ProductCategory } from '../../../types/productCategory';
    import { router, useForm } from '@inertiajs/vue3';
    import { NInput, NTag, NButton, NModal, useMessage, useDialog } from 'naive-ui';
    import InputError from '../../../Components/InputError.vue';

    const props = defineProps<{
        categories?: ProductCategory[];
    }>();

    const message = useMessage();
    const dialog = useDialog();
    const showModal = ref(false);
    const showCategoryInput = ref(false);
    const selectedCategory = ref<ProductCategory | null>(null);
    const form = useForm({
        name: '',
    });

    function open() {
        showModal.value = true;
    }

    defineExpose({ open });

    function createCategory() {
        form.post(route('product-categories.store'), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                reset();
                message.success('Category created successfully.');
            },
        });
    }

    function updateCategory() {
        form.put(route('product-categories.update', selectedCategory.value?.id), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                reset();
                message.success('Category updated successfully.');
            },
        });
    }

    function deleteCategory(category: ProductCategory) {
        dialog.warning({
            title: 'Delete Category',
            content: 'Are you sure you want to delete this category?',
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            onPositiveClick: () => {
                router.delete(route('product-categories.destroy', category.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        showModal.value = false;
                        reset();
                        message.success('Category deleted successfully.');
                    },
                });
            },
        });
    }

    function selectCategory(category: ProductCategory) {
        showCategoryInput.value = true;
        selectedCategory.value = category;
        form.name = category.name;
    }

    function reset() {
        form.reset();
        form.clearErrors();
        selectedCategory.value = null;
        showCategoryInput.value = false;
    }
</script>

<template>
    <n-modal preset="dialog" transform-origin="center" v-model:show="showModal" @after-leave="reset()">
        <template #header>
            <div class="font-semibold">Manage Product Categories</div>
        </template>
        <div class="mt-4">
            <ul class="flex flex-wrap gap-2">
                <li v-for="category in categories">
                    <n-tag
                        class="!cursor-pointer hover:bg-gray-100"
                        :class="selectedCategory?.id === category.id ? '!bg-gray-200' : ''"
                        closable
                        @close="deleteCategory(category)"
                        @click="selectCategory(category)"
                        >{{ category.name }}</n-tag
                    >
                </li>
                <li>
                    <n-button
                        type="primary"
                        size="small"
                        @click="
                            showCategoryInput = true;
                            selectedCategory = null;
                            form.name = '';
                        ">
                        <fa-icon :icon="['far', 'fa-plus']" />
                    </n-button>
                </li>
            </ul>
            <n-input
                class="mt-4"
                v-model:value="form.name"
                placeholder="Title"
                required
                v-if="showCategoryInput"></n-input>
            <InputError :message="form.errors.name" />
        </div>
        <template #action>
            <n-button type="tertiary" @click="showModal = false">Cancel</n-button>
            <n-button type="primary" @click="createCategory()" :disabled="!form.name" v-if="!selectedCategory"
                >Create</n-button
            >
            <n-button type="primary" @click="updateCategory()" v-if="selectedCategory">Update</n-button>
        </template>
    </n-modal>
</template>
