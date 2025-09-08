<script setup lang="ts">
    import { ref, computed, watch } from 'vue';
    import { Head, Link, router } from '@inertiajs/vue3';
    import { Board } from '../../types/board';
    import { StickyNote } from '../../types/sticky-note';
    import { BackendResource } from '../../types/backend-resource';
    import SectionHeading from '../../Layouts/SectionHeading.vue';
    import { NButton, NEmpty, NInput } from 'naive-ui';
    import { useIntersect } from '@/Composables/useIntersect';
    import { useIntersectionObserver } from '@/Composables/useIntersectionObserver';
    import { debounce } from 'lodash';

    const props = defineProps<{
        board: Board;
        news: BackendResource<StickyNote[]>;
        filters?: {
            search?: string;
        };
    }>();

    const page = ref(1);
    const loadingTrigger = ref<HTMLElement | null>(null);
    const topElement = ref<HTMLElement>();
    const isLoading = ref(false);
    const searchQuery = ref(props.filters?.search || '');
    const isSearching = ref(false);

    const hasMorePages = computed(() => !!props.news?.links?.next);

    // Use intersection observer to detect when top is not visible
    const { isIntersecting: topIsVisible } = useIntersectionObserver(topElement, {
        threshold: 0,
        rootMargin: '100px 0px 0px 0px' // Add margin to hide button a bit earlier
    });

    // Show back to top button when top is NOT visible
    const showBackToTop = computed(() => !topIsVisible.value && !!topElement.value);

    function loadMoreNews() {
        page.value++;
        if (!hasMorePages.value || isLoading.value || !props.news?.links?.next) return;

        isLoading.value = true;

        router.visit(route('boards.news-archive', props.board.id), {
            method: 'get',
            data: {
                page: page.value,
                search: searchQuery.value || undefined,
            },
            preserveState: true,
            preserveScroll: true,
            only: ['news'],
            onFinish: () => {
                isLoading.value = false;
            },
        });
    }

    const performSearch = debounce(() => {
        page.value = 1;

        router.reload({
            method: 'get',
            only: ['news'],
            data: {
                search: searchQuery.value || undefined,
                page: page.value,
            },
            onStart: () => {
                isSearching.value = true;
            },
            onFinish: () => {
                isSearching.value = false;
            },
            reset: ['news', 'filters'],
        });
    }, 300);

    watch(searchQuery, () => {
        performSearch();
    });

    function clearSearch() {
        searchQuery.value = '';
        performSearch();
    }

    // Set up intersection observer to trigger loading
    useIntersect(loadingTrigger, loadMoreNews, {
        rootMargin: '0px 0px 200px 0px',
    });

    function scrollToTop() {
        // Scroll to top with offset
        if (topElement.value) {
            topElement.value.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
            
            // After scrolling to element, adjust by a few rem (3rem = 48px at default font size)
            setTimeout(() => {
                const scrollContainer = document.querySelector('.overflow-y-auto');
                if (scrollContainer) {
                    scrollContainer.scrollBy({
                        top: -48, // Negative to scroll up a bit (3rem)
                        behavior: 'smooth'
                    });
                }
            }, 100);
        }
    }
</script>

<template>
    <Head title="News Archive" />
    <div class="container mx-auto sm:px-6 lg:px-8 pb-6">
        <!-- Top element for intersection observer -->
        <div ref="topElement"></div>
        <SectionHeading class="border-b border-gray-300 pb-4 mb-8" title="News Archive">
            <Link :href="route('boards.show', board.id)" class="text-gray-600 hover:text-gray-900">
                <fa-icon :icon="['far', 'fa-arrow-left']" class="mr-2" />
                Back to Board
            </Link>
        </SectionHeading>

        <!-- Search Bar -->
        <div class="mb-6">
            <n-input
                v-model:value="searchQuery"
                placeholder="Search news by title or content..."
                size="large"
                clearable
                @clear="clearSearch">
                <template #prefix>
                    <fa-icon :icon="['far', 'fa-search']" class="text-gray-400" />
                </template>
                <template #suffix>
                    <span v-if="isSearching" class="text-gray-400">
                        <fa-icon :icon="['far', 'fa-spinner']" class="animate-spin" />
                    </span>
                </template>
            </n-input>
        </div>

        <!-- show the total number of news items -->
        <div class="mb-6">
            <span class="text-gray-500"> Showing {{ news?.meta?.total }} news items </span>
        </div>

        <div v-if="news?.data?.length > 0" class="grid gap-12 lg:grid-cols-2 xl:grid-cols-3">
            <article v-for="newsItem in news.data" :key="newsItem.id" class="flex flex-col">
                <Link
                    as="div"
                    :href="route('sticky-notes.show', newsItem.id)"
                    class="relative w-full cursor-pointer overflow-hidden rounded-lg"
                    prefetch>
                    <img
                        :src="newsItem.image_url || '/img/FD_placeholder.png'"
                        alt=""
                        class="aspect-[16/9] w-full object-cover transition-transform duration-300 hover:scale-105" />
                    <div class="absolute inset-0 ring-1 ring-inset ring-gray-900/10" />
                </Link>

                <div class="flex flex-1 flex-col mt-4">
                    <div class="flex items-center gap-x-4 text-xs">
                        <time :datetime="newsItem.created_at_for_humans" class="text-gray-500">
                            {{ newsItem.created_at_for_humans }}
                        </time>
                        <span v-if="newsItem.is_pinned" class="text-xs text-red-500 uppercase font-semibold">
                            <fa-icon :icon="['fas', 'fa-thumbtack']" class="mr-1" />
                            Pinned
                        </span>
                    </div>

                    <div class="group relative mt-2">
                        <Link
                            as="h3"
                            :href="route('sticky-notes.show', newsItem.id)"
                            class="line-clamp-2 cursor-pointer text-xl font-bold leading-6 text-gray-900 hover:underline group-hover:text-gray-600"
                            prefetch>
                            {{ newsItem.translations?.find((t) => t.field === 'title')?.content ?? newsItem.title }}
                        </Link>
                        <p
                            class="mt-3 line-clamp-3 text-sm leading-6 text-gray-600"
                            v-html="
                                newsItem.translations?.find((t) => t.field === 'body')?.content ?? newsItem.body
                            "></p>
                    </div>

                    <div class="relative mt-4">
                        <Link
                            as="a"
                            :href="route('sticky-notes.show', newsItem.id)"
                            class="cursor-pointer text-red-500 hover:underline text-sm"
                            prefetch>
                            <span>Continue reading</span>
                            <fa-icon :icon="['far', 'fa-arrow-right']" class="ml-2" />
                        </Link>
                    </div>
                </div>
            </article>
        </div>

        <n-empty v-else class="rounded bg-white py-16 shadow-sm" size="large" :show-description="false">
            <template #icon>
                <fa-icon :icon="['fal', 'fa-newspaper']" class="text-gray-500" />
            </template>
            <template #extra>
                <div class="flex flex-col">
                    <span class="mb-2 text-gray-500">
                        {{ searchQuery ? `No news found for "${searchQuery}"` : 'No news in the archive yet' }}
                    </span>
                    <div class="flex gap-2 justify-center">
                        <n-button v-if="searchQuery" size="small" @click="clearSearch"> Clear Search </n-button>
                        <Link :href="route('boards.show', board.id)">
                            <n-button size="small"> Back to Board </n-button>
                        </Link>
                    </div>
                </div>
            </template>
        </n-empty>

        <!-- Loading trigger for infinite scroll -->
        <div ref="loadingTrigger" class="mt-8">
            <div v-if="isLoading" class="flex items-center justify-center py-8">
                <div class="flex items-center gap-2 text-gray-500">
                    <fa-icon :icon="['far', 'fa-spinner']" class="animate-spin" />
                    <span>Loading more news...</span>
                </div>
            </div>
            <div v-else-if="!hasMorePages && news?.data?.length > 0" class="flex items-center justify-center py-8">
                <span class="text-gray-500 italic">No more news to show</span>
            </div>
        </div>

        <!-- Back to Top Button -->
        <Transition name="fade">
            <div v-if="showBackToTop" class="fixed bottom-8 left-1/2 transform -translate-x-1/2 z-50">
                <n-button @click="scrollToTop" class="shadow-lg" type="primary" round>
                    Back to Top ↑
                </n-button>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.3s;
    }
    .fade-enter-from,
    .fade-leave-to {
        opacity: 0;
    }
</style>
