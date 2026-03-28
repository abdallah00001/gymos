import { computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import type { PageProps } from '@/types';

export function useLocale() {
    const page = usePage<PageProps>();
    const { locale: i18nLocale } = useI18n();

    const locale = computed(() => page.props.locale ?? 'en');
    const isRtl = computed(() => locale.value === 'ar');
    const dir = computed(() => (isRtl.value ? 'rtl' : 'ltr'));

    function switchLocale(newLocale: 'en' | 'ar') {
        i18nLocale.value = newLocale;
        document.documentElement.lang = newLocale;
        document.documentElement.dir = newLocale === 'ar' ? 'rtl' : 'ltr';

        router.post('/locale', { locale: newLocale }, {
            preserveState: true,
            preserveScroll: true,
        });
    }

    return { locale, isRtl, dir, switchLocale };
}
