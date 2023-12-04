<script setup lang="ts">
    import { Head, router } from '@inertiajs/vue3';
    import { ForumCategory } from '../../types/forum-category';
    import { ForumThread } from '../../types/forum-thread';
    import ForumHeader from './Partials/ForumHeader.vue';
    import ForumSideBar from './Partials/ForumSideBar.vue';
    import ForumThreadList from './Partials/ForumThreadList.vue';
    import { ref } from 'vue';
    import ThreadForm from './Partials/ThreadForm.vue';
    import { NEmpty, NButton } from 'naive-ui';
    import ForumBreadcrumbs from './Partials/ForumBreadcrumbs.vue';
    import { BackendResource } from '../../types/backend-resource';
    import { debounce } from 'lodash';

    const props = defineProps<{
        threads: BackendResource<ForumThread[]>;
        categories: ForumCategory[];
        activeCategory?: ForumCategory;
    }>();
    const emit = defineEmits<{}>();

    const active = ref(false);

    function onChangedCategory(categorySlug: string) {
        if (categorySlug === 'all') {
            router.visit(route('threads.index'));
        } else {
            router.visit(route('forum-categories.show', { forumCategory: categorySlug }));
        }
    }
    const search = debounce(onSearch, 500);

    function onSearch(searchString: string) {
        if (searchString === '') {
            router.get(
                route('threads.index'),
                {},
                {
                    preserveState: true,
                    preserveScroll: true,
                    only: ['threads'],
                }
            );
        } else {
            router.get(
                route('threads.index', { filter: { search: searchString } }),
                {},
                {
                    preserveState: true,
                    preserveScroll: true,
                    only: ['threads'],
                }
            );
        }
    }
</script>

<template>
    <Head title="Forum" />
    <div class="container mx-auto sm:px-6 lg:px-8">
        <ForumBreadcrumbs :category="activeCategory" />
        <div class="flex gap-x-10">
            <aside class="hidden w-56 shrink-0 lg:block">
                <ForumSideBar @create="active = true" />
            </aside>
            <section class="flex-1 lg:max-w-4xl">
                <ForumHeader
                    :categories="categories"
                    @searched="search($event)"
                    @changedCategory="onChangedCategory($event)" />
                <ForumThreadList :threads="threads.data" />
                <n-empty
                    class="rounded bg-white py-6"
                    size="huge"
                    description="No threads found"
                    v-if="threads.data.length === 0">
                    <template #extra>
                        <n-button size="small" @click="active = true"> Create Thread </n-button>
                    </template>
                </n-empty>
            </section>
        </div>
    </div>
    <ThreadForm v-model:show="active" :categories="categories" />
</template>
