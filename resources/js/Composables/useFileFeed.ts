import { router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import type { FileFeedResponse } from '@/types/fileFeed';

interface PageProps {
    feedItems?: FileFeedResponse;
    [key: string]: any;
}

export function useFileFeed() {
    const isLoading = ref(false);
    const hasMore = ref(true);

    const loadMore = () => {
        if (isLoading.value || !hasMore.value) return;

        isLoading.value = true;
        router.reload({
            only: ['feedItems'],
            onSuccess: (page: { props: PageProps }) => {
                hasMore.value = page.props.feedItems?.meta?.has_more ?? false;
                isLoading.value = false;
            },
            onFinish: () => {
                isLoading.value = false;
            },
        });
    };

    // Intersection Observer for infinite scroll
    const observerTarget = ref<HTMLElement>();
    let observer: IntersectionObserver | null = null;

    onMounted(() => {
        observer = new IntersectionObserver(
            (entries) => {
                if (entries[0].isIntersecting) {
                    loadMore();
                }
            },
            { threshold: 0.1 }
        );

        if (observerTarget.value) {
            observer.observe(observerTarget.value);
        }
    });

    onUnmounted(() => {
        observer?.disconnect();
    });

    return {
        loadMore,
        isLoading,
        hasMore,
        observerTarget,
    };
}
