import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermissions() {
    const page = usePage();
    const userPermissions = computed(() => page.props.permissions);

    return { userPermissions };
}
