import { Ref, onMounted, onUnmounted } from 'vue';

export function useIntersect(ref: Ref<any>, callback: () => void, options = {}) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                callback();
            }
        });
    }, options);

    onMounted(() => {
        observer.observe(ref.value);
    });

    onUnmounted(() => observer.disconnect());
}
