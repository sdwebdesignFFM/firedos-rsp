<script setup lang="ts">
    import AuthenticatedLayout from '../../Layouts/AuthenticatedLayout.vue';
    import { ForumThread } from '../../types/forum-thread';
    import ForumPostList from './Partials/ForumPostList.vue';
    import ForumPostSideBar from './Partials/ForumPostSideBar.vue';
    import { Head } from '@inertiajs/vue3';
    import ThreadMeta from './Partials/ThreadMeta.vue';
    import { useDiffForHumans } from '../../Composables/useDiffForHumans';
    import PostForm from './Partials/PostForm.vue';
    import { provide, ref } from 'vue';
    import { ForumPost } from '../../types/forum-posts';
    import SectionHeading from '../../Layouts/SectionHeading.vue';

    const props = defineProps<{
        thread: ForumThread;
    }>();

    const postFormRef = ref<InstanceType<typeof PostForm>>();
    provide('openPostForm', openPostForm);

    function openPostForm(post?: ForumPost, isEditMode?: boolean) {
        postFormRef.value?.open(post, isEditMode);
    }
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="thread.title" />
        <div class="container mx-auto flex flex-col sm:px-6 lg:px-8">
            <SectionHeading class="w-full shrink-0 border-b border-gray-200 pb-4" title="Forum" />
            <div class="flex gap-x-10">
                <aside class="sticky top-24 hidden w-56 shrink-0 md:block">
                    <ForumPostSideBar :thread="thread" />
                </aside>
                <section class="flex-1 lg:max-w-4xl">
                    <div
                        class="relative mb-3 ml-14 flex items-center justify-between rounded border border-gray-200/70 bg-white py-3 pl-5 pr-6 before:absolute before:-left-8 before:top-1/2 before:block before:h-[26px] before:w-6 before:border-[3px] before:border-b-0 before:border-r-0">
                        <div class="hidden items-center gap-x-1 lg:flex">
                            <span>{{ thread.user?.name }}</span>
                            <span>started this conversation</span>
                            <span>{{ useDiffForHumans(thread.created_at) }}.</span>
                            <span>{{ thread.posts?.length }} people have replied</span>
                        </div>
                        <ThreadMeta :thread="thread" />
                    </div>
                    <ForumPostList :thread="thread" />
                </section>
            </div>
        </div>
        <PostForm ref="postFormRef" :thread="thread" />
    </AuthenticatedLayout>
</template>
