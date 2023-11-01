<script setup lang="ts">
    import { Head, router } from '@inertiajs/vue3';
    import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
    import { ForumCategory } from '../../types/forum-category';
    import { ForumThread } from '../../types/forum-thread';
    import ForumHeader from './Partials/ForumHeader.vue';
    import ForumSideBar from './Partials/ForumSideBar.vue';
    import ForumThreadList from './Partials/ForumThreadList.vue';
    import { ref } from 'vue';
    import CreateThreadForm from './Partials/CreateThreadForm.vue';
    import { NEmpty, NButton } from 'naive-ui';
    import SectionHeading from '../../Layouts/SectionHeading.vue';

    const props = defineProps<{
        threads: ForumThread[];
        categories: ForumCategory[];
    }>();
    const emit = defineEmits<{}>();

    const active = ref(false);

    function onChangedCategory(categorySlug: string) {
        if (categorySlug === 'all') {
            router.visit('/forum');
        } else {
            router.visit(`/forum/categories/${categorySlug}`);
        }
    }

    function search(searchString: string) {
        if (searchString === '') {
            router.visit('/forum');
        } else {
            router.visit(`/forum?search=${searchString}`);
        }
    }
    function onFiltered(filter: string) {
        if (filter === 'all') {
            router.visit('/forum');
        } else {
            router.visit(`/forum?filter[${filter}]=1`);
        }
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Forum" />
        <div class="container mx-auto sm:px-6 lg:px-8">
            <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Forum" />
            <div class="flex gap-x-10">
                <aside class="hidden w-56 shrink-0 lg:block">
                    <ForumSideBar @create="active = true" @filter="onFiltered($event)" />
                </aside>
                <section class="flex-1 lg:max-w-4xl">
                    <ForumHeader
                        :categories="categories"
                        @searched="search($event)"
                        @changedCategory="onChangedCategory($event)" />
                    <ForumThreadList :threads="threads" />
                    <n-empty
                        class="rounded bg-white py-6"
                        size="huge"
                        description="No threads found"
                        v-if="threads.length === 0">
                        <template #extra>
                            <n-button size="small" @click="active = true"> Create Thread </n-button>
                        </template>
                    </n-empty>
                </section>
            </div>
        </div>
        <CreateThreadForm v-model:show="active" :categories="categories" />
    </AuthenticatedLayout>
</template>
