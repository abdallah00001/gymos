import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { PageProps, UserRole } from '@/types';

export function usePermission() {
    const page = usePage<PageProps>();

    const user = computed(() => page.props.auth?.user);
    const roles = computed(() => user.value?.roles ?? []);
    const permissions = computed(() => user.value?.permissions ?? []);

    function hasRole(role: UserRole): boolean {
        return roles.value.includes(role);
    }

    function hasAnyRole(...checkRoles: UserRole[]): boolean {
        return checkRoles.some((r) => roles.value.includes(r));
    }

    function can(permission: string): boolean {
        if (hasRole('super-admin')) return true;
        return permissions.value.includes(permission);
    }

    function canAny(...perms: string[]): boolean {
        if (hasRole('super-admin')) return true;
        return perms.some((p) => permissions.value.includes(p));
    }

    const isSuperAdmin = computed(() => hasRole('super-admin'));
    const isManager = computed(() => hasAnyRole('super-admin', 'branch-manager'));
    const isStaff = computed(() => hasAnyRole('super-admin', 'branch-manager', 'receptionist'));
    const isTrainer = computed(() => hasRole('personal-trainer'));
    const isMember = computed(() => hasRole('trainee'));

    return {
        user,
        roles,
        permissions,
        hasRole,
        hasAnyRole,
        can,
        canAny,
        isSuperAdmin,
        isManager,
        isStaff,
        isTrainer,
        isMember,
    };
}
