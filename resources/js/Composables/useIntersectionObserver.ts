import { ref, Ref, watch, onUnmounted } from 'vue';

export function useIntersectionObserver(
    target: Ref<HTMLElement | undefined>,
    options: IntersectionObserverInit = {}
) {
    const isIntersecting = ref(false);
    let observer: IntersectionObserver | null = null;

    const cleanup = () => {
        if (observer) {
            observer.disconnect();
            observer = null;
        }
    };

    const observe = () => {
        cleanup();
        
        if (target.value) {
            observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        isIntersecting.value = entry.isIntersecting;
                    });
                },
                options
            );
            observer.observe(target.value);
        }
    };

    watch(target, observe, { immediate: true });
    onUnmounted(cleanup);

    return {
        isIntersecting
    };
}