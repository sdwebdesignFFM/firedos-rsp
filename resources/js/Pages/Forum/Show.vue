<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import { NTag, NButton } from 'naive-ui';
    import { provide, ref, computed, watchEffect, onMounted, nextTick } from 'vue';
    import { useDiffForHumans } from '../../Composables/useDiffForHumans';
    import { useIntersectionObserver } from '../../Composables/useIntersectionObserver';
    import { BackendResource } from '../../types/backend-resource';
    import { ForumCategory } from '../../types/forum-category';
    import { ForumPost } from '../../types/forum-posts';
    import { ForumThread } from '../../types/forum-thread';
    import ForumBreadcrumbs from './Partials/ForumBreadcrumbs.vue';
    import ForumSideBar from './Partials/ForumSideBar.vue';
    import PostForm from './Partials/PostForm.vue';
    import Thread from './Partials/Thread.vue';
    import ThreadMeta from './Partials/ThreadMeta.vue';

    const props = defineProps<{
        thread: BackendResource<ForumThread>;
        categories: ForumCategory[];
    }>();

    const postFormRef = ref<InstanceType<typeof PostForm>>();
    const lastPostElement = ref<HTMLElement>();

    // Use intersection observer composable
    const { isIntersecting } = useIntersectionObserver(lastPostElement, { threshold: 0 });

    // Show button when last post is NOT visible
    const showJumpButton = computed(() => !isIntersecting.value && !!lastPostElement.value);

    provide('openPostForm', openPostForm);

    // Watch for DOM changes and update last post element reference
    watchEffect(() => {
        nextTick(() => {
            const postElements = document.querySelectorAll('[id^="post-"]');
            if (postElements.length > 0) {
                lastPostElement.value = postElements[postElements.length - 1] as HTMLElement;
            }
        });
    });

    onMounted(() => {
        handleUrlFragment();
    });

    function openPostForm(post?: ForumPost, isEditMode?: boolean) {
        postFormRef.value?.open(post, isEditMode);
    }

    const jumpToLastPost = () => {
        if (!lastPostElement.value) return;

        const postId = lastPostElement.value.id.replace('post-', '');

        // Update URL with fragment
        window.history.replaceState(null, '', `#post-${postId}`);

        lastPostElement.value.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // Add highlight effect directly to element
        lastPostElement.value.classList.add('highlight-post');
        setTimeout(() => {
            lastPostElement.value?.classList.remove('highlight-post');
        }, 2000);
    };

    const handleUrlFragment = () => {
        if (window.location.hash) {
            const postId = window.location.hash.replace('#post-', '');
            if (postId) {
                nextTick(() => {
                    const element = document.getElementById(`post-${postId}`);
                    if (element) {
                        element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        element.classList.add('highlight-post');
                        setTimeout(() => {
                            element.classList.remove('highlight-post');
                        }, 2000);
                    }
                });
            }
        }
    };
</script>

<template>
    <Head :title="thread.data.title" />
    <div class="container mx-auto flex flex-col sm:px-6 lg:px-8">
        <ForumBreadcrumbs :thread="thread.data" />
        <div class="flex gap-x-10">
            <aside class="sticky top-36 hidden w-56 shrink-0 md:block h-full">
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

    <!-- Jump to Last Post Button -->
    <Transition name="fade">
        <div v-if="showJumpButton" class="fixed bottom-8 left-1/2 transform -translate-x-1/2 z-50">
            <n-button @click="jumpToLastPost" class="shadow-lg" type="primary" round> Jump to Last Post ↓ </n-button>
        </div>
    </Transition>
</template>

<style>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.3s;
    }
    .fade-enter-from,
    .fade-leave-to {
        opacity: 0;
    }

    /* Dynamic highlight class */
    [id^='post-'].highlight-post {
        animation: highlight 2s ease-out;
    }

    @keyframes highlight {
        0% {
            background-color: rgb(250 204 21 / 0.3);
            box-shadow: 0 0 0 4px rgb(250 204 21 / 0.2);
        }
        100% {
            background-color: transparent;
            box-shadow: none;
        }
    }
</style>
