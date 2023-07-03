<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { ForumCategory } from '../../types/forum-category';
import { ForumThread } from '../../types/forum-thread';
import ForumHeader from './ForumHeader.vue';
import ForumSideBar from './ForumSideBar.vue';
import ForumThreadList from './ForumThreadList.vue';
import { ref } from 'vue';
import CreateThreadForm from './CreateThreadForm.vue';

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

function lorem(e: any) {}
</script>

<template>
    <AuthenticatedLayout>
        <div class="container mx-auto flex gap-x-10">
            <aside class="hidden w-56 shrink-0 lg:block">
                <ForumSideBar @create="active = true" />
            </aside>
            <section class="flex-1 lg:max-w-4xl">
                <ForumHeader
                    :categories="categories"
                    @searched="lorem($event)"
                    @changedFilter="lorem($event)"
                    @changedCategory="onChangedCategory($event)" />
                <ForumThreadList :threads="props.threads" />
            </section>
        </div>
        <CreateThreadForm v-model:show="active" :categories="categories" />
    </AuthenticatedLayout>
</template>
