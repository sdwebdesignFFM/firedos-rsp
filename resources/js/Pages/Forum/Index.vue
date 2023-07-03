<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
import { ForumCategory } from '../../types/forum-category';
import { ForumThread } from '../../types/forum-thread';
import ForumHeader from './ForumHeader.vue';
import ForumSideBar from './ForumSideBar.vue';
import ForumThreadList from './ForumThreadList.vue';
import PostForm from './PostForm.vue';
import { ref } from 'vue';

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
function createThread(data: { title: string; body: string; categoryId?: number }) {
    useForm(data).post(route('threads.store'), {
        preserveScroll: true,
        onSuccess: () => {
            active.value = false;
        },
    });
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="mx-auto flex gap-x-10">
            <aside class="shrink-0">
                <ForumSideBar @create="active = true" />
            </aside>
            <section class="flex-1">
                <ForumHeader
                    :categories="categories"
                    @searched="lorem($event)"
                    @changedFilter="lorem($event)"
                    @changedCategory="onChangedCategory($event)" />
                <ForumThreadList :threads="props.threads" />
            </section>
        </div>
        <PostForm v-model:show="active" :asNewThread="true" :categories="categories" @reply="createThread($event)" />
    </AuthenticatedLayout>
</template>
