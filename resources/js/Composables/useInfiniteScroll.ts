import { Ref, computed, onMounted, ref } from 'vue';
import { useIntersect } from './useIntersect';

export function useInfiniteScroll(routeRef: string, loadingTrigger: Ref<any>) {
    const items = ref<any[]>([]);
    const nextRoute = ref<string | null>(null);
    const canLoadMoreItems = computed(() => nextRoute.value !== null);

    onMounted(() => {
        init(routeRef);
    });

    function init(route: string) {
        window.axios
            .get(route)
            .then((response) => {
                items.value = response.data.data;
                nextRoute.value = response.data.links?.next;
            })
            .catch((error) => {
                console.log(error);
            });
    }

    function loadMoreItems() {
        if (nextRoute.value === null) {
            return;
        }

        window.axios
            .get(nextRoute.value)
            .then((response) => {
                items.value = [...items.value, ...response.data.data];
                nextRoute.value = response.data.links?.next;
            })
            .catch((error) => {
                console.log(error);
            });
    }

    if (loadingTrigger !== null) {
        useIntersect(loadingTrigger, loadMoreItems, {
            rootMargin: '0px 0px 200px 0px',
        });
    }

    function resetInfiniteScroll(route?: string) {
        nextRoute.value = null;

        if (route !== undefined) {
            init(route);
        } else {
            items.value = [];
        }
    }

    return {
        items,
        loadMoreItems,
        canLoadMoreItems,
        resetInfiniteScroll,
    };
}
