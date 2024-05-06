<script setup lang="ts">
    import { NButton, NInput, NPagination, useDialog } from 'naive-ui';
    import { ref, onMounted } from 'vue';
    import { Glossary } from '@/types/glossary';
    import { debounce } from 'lodash';
    import GlossarySlideOver from './GlossarySlideOver.vue';

    const glossaries = ref<Glossary[]>([]);
    const itemCount = ref(0);
    const page = ref(1);
    const limit = ref(7);
    const searchString = ref('');
    const dialog = useDialog();
    const glossarySlideOver = ref<InstanceType<typeof GlossarySlideOver>>();

    onMounted(() => {
        fetchGlossaries();
    });

    const fetchGlossaries = () => {
        window.axios
            .get(
                route('glossaries.index', {
                    limit: limit.value,
                    page: page.value,
                    q: searchString.value,
                })
            )
            .then((response) => {
                glossaries.value = response.data.data;
                itemCount.value = response.data.meta.total;
            });
    };

    const search = debounce(() => {
        page.value = 1;
        fetchGlossaries();
    }, 500);

    const changePage = (newPage: number) => {
        page.value = newPage;
        fetchGlossaries();
    };

    const changeLimit = (newLimit: number) => {
        limit.value = newLimit;
        page.value = 1;
        fetchGlossaries();
    };

    const openGlossarySlideOver = (glossary?: Glossary) => {
        glossarySlideOver.value?.open(glossary);
    };

    const deleteGlossary = (glossary: Glossary) => {
        dialog.warning({
            title: 'Delete Glossary',
            transformOrigin: 'center',
            content: `Are you sure you want to delete the glossary "${glossary.name}"? All entries will be lost.`,
            positiveText: 'Delete',
            positiveButtonProps: { type: 'primary', size: 'medium' },
            negativeText: 'Cancel',
            negativeButtonProps: { type: 'tertiary', size: 'medium' },
            onPositiveClick: () => {
                window.axios.delete(route('glossaries.destroy', glossary.id)).then(() => {
                    fetchGlossaries();
                });
            },
        });
    };
</script>

<template>
    <GlossarySlideOver ref="glossarySlideOver" @created="fetchGlossaries()" @updated="fetchGlossaries()" />
    <div class="mb-4 flex items-center justify-between">
        <div class="w-96">
            <n-input v-model:value="searchString" placeholder="Search..." :clearable="true" @update-value="search">
                <template #prefix> <fa-icon :icon="['far', 'search']" /> </template>
            </n-input>
        </div>
        <n-button type="primary" @click="openGlossarySlideOver()">Create Glossary</n-button>
    </div>
    <ul role="list" class="divide-y divide-gray-100 rounded bg-white shadow">
        <li
            v-for="glossary in glossaries"
            :key="glossary.id"
            class="flex items-center justify-between gap-x-6 px-4 py-5">
            <div class="flex items-center gap-x-4">
                <div class="min-w-0">
                    <div class="flex items-start gap-x-3">
                        <p class="text-sm font-semibold leading-6 text-gray-900">{{ glossary.name }}</p>
                        <!-- <p class="mt-0.5 whitespace-nowrap px-1.5 py-0.5 text-xs font-medium">
                            ({{ glossary.users_count }} users)
                        </p> -->
                    </div>
                    <!-- <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                        <p class="whitespace-nowrap">
                            Created on <time :datetime="group.created_at">{{ useDateFormat(group.created_at) }}</time>
                        </p>
                        <p class="whitespace-nowrap">
                            {{ group.email }}
                        </p>
                    </div> -->
                </div>
            </div>
            <div class="flex flex-none items-center gap-x-4">
                <!-- <div>
                    <RoleTag :role="group.role" />
                </div> -->
                <div class="ml-6 flex items-center gap-x-3">
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="openGlossarySlideOver(glossary)">
                        <fa-icon :icon="['far', 'edit']" />
                        <span class="sr-only">, {{ glossary.name }}</span>
                    </button>
                    <button
                        class="hidden rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:block"
                        @click="deleteGlossary(glossary)">
                        <fa-icon :icon="['far', 'trash']" />
                        <span class="sr-only">, {{ glossary.name }}</span>
                    </button>
                </div>
            </div>
        </li>
    </ul>
    <div class="mt-6 flex justify-center">
        <n-pagination
            v-model:page="page"
            v-model:page-size="limit"
            :item-count="itemCount"
            :page-sizes="[7, 14, 21, 28]"
            show-size-picker
            @update:page="changePage"
            @update:page-size="changeLimit" />
    </div>
</template>
