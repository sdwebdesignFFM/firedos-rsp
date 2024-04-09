<script setup lang="ts">
    import { ForumThread } from '../../types/forum-thread';
    import Thread from './Partials/Thread.vue';
    import ForumSideBar from './Partials/ForumSideBar.vue';
    import { Head } from '@inertiajs/vue3';
    import ThreadMeta from './Partials/ThreadMeta.vue';
    import { useDiffForHumans } from '../../Composables/useDiffForHumans';
    import PostForm from './Partials/PostForm.vue';
    import { provide, ref } from 'vue';
    import { ForumPost } from '../../types/forum-posts';
    import { ForumCategory } from '../../types/forum-category';
    import ForumBreadcrumbs from './Partials/ForumBreadcrumbs.vue';
    import { BackendResource } from '../../types/backend-resource';
    import { NTag } from 'naive-ui';

    const props = defineProps<{
        thread: BackendResource<ForumThread>;
        categories: ForumCategory[];
    }>();

    const postFormRef = ref<InstanceType<typeof PostForm>>();
    provide('openPostForm', openPostForm);

    function openPostForm(post?: ForumPost, isEditMode?: boolean) {
        postFormRef.value?.open(post, isEditMode);
    }
</script>

<template>
    <Head :title="thread.data.title" />
    <div class="container mx-auto flex flex-col sm:px-6 lg:px-8">
        <ForumBreadcrumbs :thread="thread.data" />
        <div class="flex gap-x-10">
            <aside class="sticky top-24 hidden w-56 shrink-0 md:block">
                <ForumSideBar :thread="thread.data" />
            </aside>
            <section class="flex-1 lg:max-w-4xl">
                <div class="mb-2 flex justify-end" v-if="!thread.data?.published_at">
                    <n-tag class="mt-2" type="error" size="small">Waiting for approval</n-tag>
                </div>
                <div
                    class="relative mb-3 ml-14 flex items-center justify-between rounded border border-gray-200/70 bg-white py-3 pl-5 pr-6 before:absolute before:-left-8 before:top-1/2 before:block before:h-[26px] before:w-6 before:border-[3px] before:border-b-0 before:border-r-0">
                    <div class="hidden items-center gap-x-1 lg:flex">
                        <span>{{ thread.data.user?.name }}</span>
                        <span>started this conversation</span>
                        <span>{{ useDiffForHumans(thread.data.created_at) }}.</span>
                        <span>{{ thread.data.posts?.length }} people have replied</span>
                    </div>
                    <ThreadMeta :thread="thread.data" />
                </div>
                <Thread :thread="thread.data" :categories="categories" />
            </section>
        </div>
    </div>
    <PostForm ref="postFormRef" :thread="thread.data" />
</template>
