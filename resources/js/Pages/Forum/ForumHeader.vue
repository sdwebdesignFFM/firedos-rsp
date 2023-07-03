<script setup lang="ts">
import { NSelect, NInput, NInputGroup, NButton } from 'naive-ui';
import { ref } from 'vue';
import { SelectData } from '../../types/select-data';
import { ForumCategory } from '../../types/forum-category';
import { onMounted } from 'vue';

const props = defineProps<{
    categories?: ForumCategory[];
}>();
const emit = defineEmits(['searched', 'changedFilter', 'changedCategory']);

const selectedCategory = ref<number>(0);
const selectedFilter = ref('Latest');
const searchString = ref('');

const categoryTitles = ref<SelectData[]>([]);

onMounted(() => {
    prepareCategoryTitles();
});

function prepareCategoryTitles() {
    if (props.categories) {
        props.categories.forEach((category: ForumCategory) => {
            categoryTitles.value.push({
                label: category.title,
                value: category.slug,
            });
        });

        categoryTitles.value.unshift({
            label: 'All',
            value: 'all',
        });

        selectedCategory.value = (route().params as any)['forumCategory'] ?? 'all';
    }
}
</script>

<template>
    <section class="mb-8 grid grid-cols-12 gap-x-3">
        <!-- <n-select
            class="col-span-2"
            placeholder="Select filter"
            v-model:value="selectedFilter"
            @update:value="$emit('changedFilter', $event)"></n-select> -->
        <n-select
            class="col-span-2"
            :options="categoryTitles"
            placeholder="Select category"
            v-model:value="selectedCategory"
            @update:value="$emit('changedCategory', $event)"></n-select>
        <n-input-group class="col-span-3 col-start-8 col-end-13 flex justify-end">
            <n-input placeholder="Search..." v-model:value="searchString" @update:value="$emit('searched', $event)">
                <template #prefix>
                    <i class="far fa-search"></i>
                </template>
            </n-input>
            <n-button> Search </n-button>
        </n-input-group>
    </section>
</template>
