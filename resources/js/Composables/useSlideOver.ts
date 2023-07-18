import { ref, Ref } from 'vue';

interface SlideOverData {
    component: any;
    props: Record<string, any>;
}

export default function useSlideOver(): {
    slideOvers: Ref<SlideOverData[]>;
    openSlideOver: (component: any, props?: Record<string, any>) => void;
    closeSlideOver: () => void;
} {
    const slideOvers: Ref<SlideOverData[]> = ref([]);

    function openSlideOver(component: any, props: Record<string, any> = {}) {
        slideOvers.value.push({ component, props });
    }

    function closeSlideOver() {
        if (slideOvers.value.length > 0) {
            slideOvers.value.pop();
        }
    }

    return {
        slideOvers,
        openSlideOver,
        closeSlideOver,
    };
}
