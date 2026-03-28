import { createI18n } from 'vue-i18n';
import en from '@/locales/en/common.json';
import ar from '@/locales/ar/common.json';

export const i18n = createI18n({
    legacy: false,
    locale: 'en',
    fallbackLocale: 'en',
    messages: { en, ar },
});

export function setLocale(locale: 'en' | 'ar') {
    i18n.global.locale.value = locale;

    // Update HTML attributes for RTL
    document.documentElement.lang = locale;
    document.documentElement.dir = locale === 'ar' ? 'rtl' : 'ltr';
}
