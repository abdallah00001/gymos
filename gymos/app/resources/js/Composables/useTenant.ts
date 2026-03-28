import { computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import type { PageProps } from '@/types';

export function useTenant() {
    const page = usePage<PageProps>();

    const gym = computed(() => page.props.gym);
    const branch = computed(() => page.props.branch);
    const branches = computed(() => page.props.branches ?? []);

    function switchBranch(branchId: string | null) {
        router.post('/branch/switch', { branch_id: branchId }, {
            preserveState: false,
        });
    }

    return { gym, branch, branches, switchBranch };
}
