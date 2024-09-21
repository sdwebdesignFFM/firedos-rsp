<script setup lang="ts">
    import { NSelect, NInput, NInputGroup, NButton, NModal, NTag, useDialog } from 'naive-ui';
    import { ref } from 'vue';
    import { SelectMixedOption } from 'naive-ui/es/select/src/interface';
    import { ForumCategory } from '../../../types/forum-category';
    import { onMounted } from 'vue';
    import { useForm } from '@inertiajs/vue3';
    import InputError from '../../../Components/InputError.vue';
    import { watch } from 'vue';

    const props = defineProps<{
        categories?: ForumCategory[];
    }>();
    const emit = defineEmits(['searched', 'changedFilter', 'changedCategory']);

    const selectedCategory = ref<number>(0);
    const searchString = ref('');
    const showModal = ref(false);
    const showCategoryInput = ref(false);
    const dialog = useDialog();

    const form = useForm({
        title: '',
    });

    const categoryTitles = ref<SelectMixedOption[]>([]);

    onMounted(() => {
        prepareCategoryTitles();
        setSearchString();
    });

    watch(
        () => props.categories,
        () => {
            prepareCategoryTitles();
        }
    );

    function setSearchString() {
        searchString.value = (route().params as any)['search'] ?? '';
    }

    function prepareCategoryTitles() {
        if (props.categories) {
            const categories: { label: string; value: string }[] = [];
            props.categories.forEach((category: ForumCategory) => {
                categories.push({
                    label: category.title,
                    value: category.slug,
                });
            });

            categoryTitles.value = categories;
        }

        if (categoryTitles.value.length > 0 && categoryTitles.value[0].value !== 'all') {
            categoryTitles.value.unshift({
                label: 'All',
                value: 'all',
            });
        }

        selectedCategory.value = (route().params as any)['forumCategory'] ?? 'all';
    }

    function createCategory() {
        form.post(route('forum-categories.store'), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                showCategoryInput.value = false;
                form.reset();
            },
        });
    }

    function deleteCategory(category: ForumCategory) {
        dialog.warning({
            title: 'Delete Category?',
            content:
                'Are you sure you want to delete this category? All threads in this category will inherit the default category.',
            positiveText: 'Delete',
            negativeText: 'Cancel',
            positiveButtonProps: {
                size: 'medium',
                type: 'primary',
            },
            negativeButtonProps: {
                size: 'medium',
            },
            onPositiveClick: () => {
                form.delete(route('forum-categories.destroy', category.id), {
                    preserveScroll: true,
                    onSuccess: () => {
                        showModal.value = false;
                        showCategoryInput.value = false;
                        prepareCategoryTitles();
                    },
                });
            },
        });
    }
</script>

<template>
    <section class="mb-8 grid grid-cols-12 gap-x-3">
        <div class="col-span-3 flex items-center">
            <span class="mr-2 text-xs">Category:</span>
            <n-select
                filterable
                :options="categoryTitles"
                placeholder="Select category"
                v-model:value="selectedCategory"
                @update:value="$emit('changedCategory', $event)">
            </n-select>
            <button
                class="icon ml-2 h-8 w-10 rounded text-gray-500 hover:bg-gray-200"
                @click="showModal = true"
                v-if="$can('create categories')">
                <fa-icon :icon="['far', 'fa-cog']" />
            </button>
            <n-modal preset="dialog" transform-origin="center" v-model:show="showModal">
                <template #header>
                    <div class="font-semibold">Manage Categories</div>
                </template>
                <div class="mt-4">
                    <ul class="flex flex-wrap gap-2">
                        <li v-for="category in categories">
                            <n-tag closable @close="deleteCategory(category)">{{ category.title }}</n-tag>
                        </li>
                        <li>
                            <n-button
                                type="primary"
                                size="small"
                                @click="showCategoryInput = true"
                                v-if="!showCategoryInput">
                                <fa-icon :icon="['far', 'fa-plus']" />
                            </n-button>
                        </li>
                    </ul>
                    <n-input
                        class="mt-4"
                        v-model:value="form.title"
                        placeholder="Title"
                        required
                        v-if="showCategoryInput"></n-input>
                    <input-error :message="form.errors.title" />
                </div>
                <template #action>
                    <n-button type="tertiary" @click="showModal = false">Cancel</n-button>
                    <n-button type="primary" @click="createCategory()">Create</n-button>
                </template>
            </n-modal>
        </div>
        <n-input-group class="col-span-3 col-start-8 col-end-13 flex justify-end">
            <n-input
                placeholder="Search..."
                v-model:value="searchString"
                :clearable="true"
                @update:value="$emit('searched', $event)">
                <template #prefix>
                    <fa-icon :icon="['far', 'fa-search']" />
                </template>
            </n-input>
            <n-button> Search </n-button>
        </n-input-group>
    </section>
</template>
