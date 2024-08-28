import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useRole() {
    const page = usePage();
    const userRole = computed(() => page.props.auth.user.data.role);

    const isAdmin = computed(() => userRole.value === 'admin');
    const isStaff = computed(() => userRole.value === 'staff');
    const isPartner = computed(() => userRole.value === 'partner');

    return { userRole, isAdmin, isStaff, isPartner };
}
