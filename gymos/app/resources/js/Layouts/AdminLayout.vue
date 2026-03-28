<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { usePermission } from '@/Composables/usePermission';
import { useLocale } from '@/Composables/useLocale';
import { useTenant } from '@/Composables/useTenant';
import type { PageProps } from '@/types';
import {
    LayoutDashboard,
    ScanLine,
    Users,
    UserCog,
    Dumbbell,
    CreditCard,
    CalendarDays,
    Package,
    Target,
    Trophy,
    FileSignature,
    BarChart3,
    Settings,
    Bell,
    LogOut,
    Menu,
    X,
    ChevronDown,
    Globe,
    Building2,
    Search,
    HelpCircle,
    Plus,
} from 'lucide-vue-next';

const { t } = useI18n();
const { user, isSuperAdmin, isManager, isStaff, isTrainer } = usePermission();
const { locale, isRtl, switchLocale } = useLocale();
const { gym, branch, branches, switchBranch } = useTenant();
const page = usePage<PageProps>();

const sidebarOpen = ref(false);
const branchDropdownOpen = ref(false);
const userMenuOpen = ref(false);

const flash = computed(() => page.props.flash);

interface NavItem {
    label: string;
    icon: any;
    href: string;
    show: boolean;
}

const navigation = computed<NavItem[]>(() => [
    { label: t('nav.dashboard'), icon: LayoutDashboard, href: '/dashboard', show: true },
    { label: t('nav.staff'), icon: UserCog, href: '/staff', show: isManager.value },
    { label: t('nav.trainers'), icon: Dumbbell, href: '/trainers', show: isManager.value || isTrainer.value },
    { label: t('nav.members'), icon: Users, href: '/members', show: isStaff.value },
    { label: t('nav.checkin'), icon: ScanLine, href: '/checkin', show: isStaff.value },
    { label: t('nav.packages'), icon: CreditCard, href: '/packages', show: isStaff.value },
    { label: t('nav.classes'), icon: CalendarDays, href: '/classes', show: true },
    { label: t('nav.inventory'), icon: Package, href: '/inventory', show: isStaff.value },
    { label: t('nav.crm'), icon: Target, href: '/crm', show: isStaff.value },
    { label: t('nav.loyalty'), icon: Trophy, href: '/loyalty', show: isManager.value },
    { label: t('nav.waivers'), icon: FileSignature, href: '/waivers', show: isManager.value },
    { label: t('nav.reports'), icon: BarChart3, href: '/reports', show: isManager.value },
    { label: t('nav.settings'), icon: Settings, href: '/settings', show: isSuperAdmin.value },
]);

const visibleNav = computed(() => navigation.value.filter((item) => item.show));

function isActive(href: string): boolean {
    const url = page.url;
    if (href === '/dashboard') return url === '/dashboard' || url === '/';
    return url.startsWith(href);
}

function logout() {
    router.post('/logout');
}

onMounted(() => {
    if (page.props.locale) {
        switchLocale(page.props.locale);
    }
});
</script>

<template>
    <div class="min-h-screen bg-surface">
        <!-- Mobile sidebar overlay -->
        <Transition
            enter-active-class="transition-opacity duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-300"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="sidebarOpen"
                class="fixed inset-0 z-40 bg-black/60 lg:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- ═══ SIDEBAR: Kinetic Authority ═══ -->
        <aside
            :class="[
                'fixed inset-y-0 z-50 flex w-64 flex-col bg-surface-container-low h-full py-8 transition-transform duration-300 lg:translate-x-0',
                sidebarOpen ? 'translate-x-0' : isRtl ? 'translate-x-full' : '-translate-x-full',
                isRtl ? 'right-0' : 'left-0',
            ]"
        >
            <!-- Brand -->
            <div class="px-6 mb-12">
                <h1 class="text-xl font-black text-primary-fixed uppercase font-headline tracking-wider">
                    {{ isRtl ? gym?.name?.ar : gym?.name?.en ?? 'GymOS' }}
                </h1>
                <p class="text-[10px] text-zinc-500 font-headline font-bold uppercase tracking-[0.2em] mt-1">
                    Performance Hub
                </p>
                <button class="absolute top-6 lg:hidden" :class="isRtl ? 'left-4' : 'right-4'" @click="sidebarOpen = false">
                    <X class="h-5 w-5 text-zinc-500" />
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-1 overflow-y-auto">
                <Link
                    v-for="item in visibleNav"
                    :key="item.href"
                    :href="item.href"
                    :class="[
                        'flex items-center gap-4 px-6 py-3 font-headline uppercase tracking-wider text-sm transition-all active:scale-95',
                        isActive(item.href)
                            ? 'text-primary-fixed font-bold bg-surface-container-high'
                            : 'text-zinc-400 font-medium hover:text-white hover:bg-surface-container-high',
                        isActive(item.href) && !isRtl ? 'border-l-4 border-primary-fixed' : '',
                        isActive(item.href) && isRtl ? 'border-r-4 border-primary-fixed' : '',
                    ]"
                    @click="sidebarOpen = false"
                >
                    <component :is="item.icon" class="h-5 w-5 shrink-0" />
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <!-- New Entry CTA -->
            <div class="px-6 pt-8">
                <button class="kinetic-gradient-cta w-full py-4 rounded-lg font-headline font-black uppercase text-on-primary-fixed text-xs tracking-widest shadow-lg shadow-primary-fixed/10 active:scale-95 transition-transform">
                    {{ t('common.new_entry') }}
                </button>
            </div>
        </aside>

        <!-- ═══ MAIN CONTENT ═══ -->
        <div :class="[isRtl ? 'lg:pr-64' : 'lg:pl-64']">
            <!-- ═══ TOPBAR: Glassmorphic ═══ -->
            <header class="bg-surface/60 backdrop-blur-xl flex justify-between items-center w-full px-4 sm:px-8 py-4 sticky top-0 z-40">
                <div class="flex items-center gap-4 sm:gap-8 flex-1">
                    <!-- Mobile menu -->
                    <button class="lg:hidden text-zinc-400 hover:text-white" @click="sidebarOpen = true">
                        <Menu class="h-6 w-6" />
                    </button>

                    <!-- Search -->
                    <div class="relative w-full max-w-md group hidden sm:block">
                        <Search class="absolute h-4 w-4 top-1/2 -translate-y-1/2 text-zinc-500 group-focus-within:text-primary-fixed" :class="isRtl ? 'right-3' : 'left-3'" />
                        <input
                            class="w-full bg-surface-container-highest border-none rounded-lg py-2.5 text-sm focus:ring-1 focus:ring-primary-fixed transition-all font-body text-on-surface placeholder:text-zinc-500"
                            :class="isRtl ? 'pr-10 pl-4' : 'pl-10 pr-4'"
                            :placeholder="t('common.search')"
                            type="text"
                        />
                    </div>

                    <!-- Branch selector -->
                    <div v-if="branches.length > 1" class="relative hidden md:block">
                        <button
                            class="flex items-center gap-2 text-zinc-400 hover:text-white font-headline text-sm font-semibold uppercase tracking-wider transition-all"
                            @click="branchDropdownOpen = !branchDropdownOpen"
                        >
                            <Building2 class="h-4 w-4" />
                            <span>{{ branch ? (isRtl ? branch.name.ar : branch.name.en) : t('common.all_branches') }}</span>
                            <ChevronDown class="h-4 w-4" />
                        </button>
                        <div
                            v-if="branchDropdownOpen"
                            class="absolute top-full mt-2 w-56 rounded-xl bg-surface-container-high shadow-2xl shadow-black/40 py-2 z-50"
                            :class="isRtl ? 'right-0' : 'left-0'"
                        >
                            <button
                                v-if="isSuperAdmin"
                                class="w-full text-start px-4 py-2.5 text-sm text-zinc-400 hover:text-white hover:bg-surface-container-highest font-body transition-colors"
                                @click="switchBranch(null); branchDropdownOpen = false"
                            >
                                {{ t('common.all_branches') }}
                            </button>
                            <button
                                v-for="b in branches"
                                :key="b.id"
                                class="w-full text-start px-4 py-2.5 text-sm text-zinc-400 hover:text-white hover:bg-surface-container-highest font-body transition-colors"
                                :class="{ 'text-primary-fixed': branch?.id === b.id }"
                                @click="switchBranch(b.id); branchDropdownOpen = false"
                            >
                                {{ isRtl ? b.name.ar : b.name.en }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4 sm:gap-6">
                    <!-- Language toggle -->
                    <button
                        class="text-zinc-400 hover:text-primary-fixed transition-colors font-headline text-sm font-semibold uppercase tracking-wider"
                        @click="switchLocale(locale === 'en' ? 'ar' : 'en')"
                    >
                        <Globe class="h-5 w-5 sm:hidden" />
                        <span class="hidden sm:inline">{{ locale === 'en' ? 'عربي' : 'EN' }}</span>
                    </button>

                    <!-- Notifications -->
                    <button class="text-zinc-400 hover:text-primary-fixed transition-colors relative">
                        <Bell class="h-5 w-5" />
                        <span class="absolute top-0 end-0 w-2 h-2 bg-error rounded-full" />
                    </button>

                    <!-- Help -->
                    <button class="text-zinc-400 hover:text-white transition-colors hidden sm:block">
                        <HelpCircle class="h-5 w-5" />
                    </button>

                    <!-- User Menu -->
                    <div class="relative flex items-center gap-3" :class="isRtl ? 'pr-4 border-r' : 'pl-4 border-l'" style="border-color: rgba(68, 73, 51, 0.2);">
                        <button
                            class="flex items-center gap-3"
                            @click="userMenuOpen = !userMenuOpen"
                        >
                            <div :class="isRtl ? 'text-left' : 'text-right'" class="hidden sm:block">
                                <p class="text-xs font-black font-headline uppercase text-white tracking-tighter leading-none">
                                    {{ isRtl ? user?.name?.ar : user?.name?.en }}
                                </p>
                                <p class="text-[10px] text-zinc-500 font-headline uppercase tracking-widest">
                                    {{ user?.roles?.[0] ?? 'User' }}
                                </p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-primary-fixed font-headline font-black text-sm border-2 border-primary-fixed">
                                {{ user?.name?.en?.charAt(0) ?? 'U' }}
                            </div>
                        </button>

                        <div
                            v-if="userMenuOpen"
                            class="absolute top-full mt-2 w-48 rounded-xl bg-surface-container-high shadow-2xl shadow-black/40 py-2 z-50"
                            :class="isRtl ? 'left-0' : 'right-0'"
                        >
                            <div class="px-4 py-3 mb-1" style="border-bottom: 1px solid rgba(68, 73, 51, 0.15);">
                                <p class="text-sm font-bold text-white font-headline">
                                    {{ isRtl ? user?.name?.ar : user?.name?.en }}
                                </p>
                                <p class="text-xs text-zinc-500">{{ user?.email }}</p>
                            </div>
                            <Link
                                href="/settings"
                                class="flex items-center gap-3 px-4 py-2.5 text-sm text-zinc-400 hover:text-white hover:bg-surface-container-highest transition-colors"
                                @click="userMenuOpen = false"
                            >
                                <Settings class="h-4 w-4" />
                                {{ t('nav.settings') }}
                            </Link>
                            <button
                                class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-error hover:bg-surface-container-highest transition-colors"
                                @click="logout"
                            >
                                <LogOut class="h-4 w-4" />
                                {{ t('auth.logout') }}
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash messages -->
            <div v-if="flash?.success || flash?.error || flash?.warning" class="px-4 sm:px-8 pt-4">
                <div
                    v-if="flash?.success"
                    class="rounded-xl bg-primary-fixed/10 px-4 py-3 text-sm text-primary-fixed font-medium"
                >
                    {{ flash.success }}
                </div>
                <div
                    v-if="flash?.error"
                    class="rounded-xl bg-error-container/20 px-4 py-3 text-sm text-error font-medium"
                >
                    {{ flash.error }}
                </div>
                <div
                    v-if="flash?.warning"
                    class="rounded-xl bg-tertiary-fixed-dim/10 px-4 py-3 text-sm text-tertiary-fixed-dim font-medium"
                >
                    {{ flash.warning }}
                </div>
            </div>

            <!-- Page content -->
            <main class="p-4 sm:p-8 max-w-[1600px] mx-auto">
                <slot />
            </main>
        </div>

        <!-- ═══ FAB: Floating Action Button ═══ -->
        <button class="fixed bottom-8 z-50 w-14 h-14 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shadow-2xl shadow-primary-fixed/30 active:scale-90 transition-all hover:rotate-90" :class="isRtl ? 'left-8' : 'right-8'">
            <Plus class="h-6 w-6" />
        </button>
    </div>
</template>
