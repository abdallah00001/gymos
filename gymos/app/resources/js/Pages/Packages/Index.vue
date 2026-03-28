<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Plus, Edit, MoreVertical, Snowflake, ChevronRight } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });
const { t } = useI18n();

const heroStats = [
    { label: 'Active Subscriptions', value: '1,482', change: '+12% growth this month', positive: true },
    { label: 'Active Subscriptions (Paid)', value: '342', change: '8 paused subscriptions', positive: false },
    { label: 'Expiring This Week', value: '28', change: 'Potential revenue at $2,100', positive: false },
];

const packages = [
    { name: 'Elite Performance', badge: 'Most Popular', badgeBg: 'bg-primary-fixed text-on-primary-fixed', price: '$150', period: '/mo', duration: '30 Days / Year', features: ['24/7 Access to All 12 Global Locations', '4 Personal Training Sessions / Month', 'Recovery Lounge & Cryo Access'] },
    { name: 'Foundations', badge: 'Safe Work', badgeBg: 'bg-surface-container-highest text-zinc-400', price: '$80', period: '/mo', duration: '14 Days / Year', features: ['Home Base Gym Access (6AM - 10PM)', 'Locker & Shower Access', 'Personal Training Not Included'] },
];

const promoCodes = [
    { code: 'KINETIC30', discount: '20% Off', maxUse: '14/650', expiry: 'Dec 31, 2025', status: 'Active', statusClass: 'text-primary-fixed' },
    { code: 'SUMMER_MAX', discount: '$50 Off', maxUse: '56/50', expiry: 'Expired', status: 'Expired', statusClass: 'text-error' },
    { code: 'OPEN_HOUSE', discount: '10% Off', maxUse: '--', expiry: 'Mar 15, 2026', status: 'Draft', statusClass: 'text-zinc-400' },
];

const freezeRequests = [
    { name: 'James Miller', dates: 'Dec 1 - Dec 15', reason: 'Travel', status: 'pending' },
    { name: 'Sarah Korpal', dates: 'Jan 10 - Jan 25', reason: 'Medical', status: 'pending' },
];
</script>

<template>
    <Head :title="t('nav.packages')" />

    <div class="space-y-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <h1 class="text-4xl md:text-5xl font-black font-headline text-white uppercase tracking-tighter">
                    Subscription<br/>Command
                </h1>
                <p class="text-sm text-zinc-500 mt-1">Configure authority-level gym access tiers, manage promotional engines, and monitor member status reports from a centralized hub.</p>
            </div>
            <div class="flex gap-3">
                <button class="bg-surface-container-highest px-5 py-3 rounded-lg font-headline font-black uppercase text-primary-fixed text-[10px] tracking-widest flex items-center gap-2 hover:bg-surface-bright transition-colors">
                    Generate Promo
                </button>
                <button class="kinetic-gradient-cta px-5 py-3 rounded-lg font-headline font-black uppercase text-on-primary-fixed text-[10px] tracking-widest flex items-center gap-2">
                    <Plus class="h-4 w-4" />
                    Create New Package
                </button>
            </div>
        </div>

        <!-- Hero Stats -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div v-for="stat in heroStats" :key="stat.label" class="bg-surface-container-low p-8 rounded-xl relative overflow-hidden group">
                <div class="absolute inset-0 bg-primary-fixed opacity-5 group-hover:opacity-10 transition-opacity"></div>
                <p class="text-[10px] font-black font-headline text-zinc-400 uppercase tracking-[0.2em] mb-1">{{ stat.label }}</p>
                <h2 class="text-4xl font-black font-headline text-white tracking-tighter">{{ stat.value }}</h2>
                <p class="text-xs mt-2 font-bold" :class="stat.positive ? 'text-primary-fixed' : 'text-zinc-500'">{{ stat.change }}</p>
            </div>
        </section>

        <!-- Active Tier Deployment -->
        <section>
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black font-headline text-white uppercase italic tracking-tighter">Active Tier Deployment</h3>
                <button class="text-xs font-headline font-bold text-primary-fixed uppercase tracking-widest hover:text-primary-fixed-dim transition-colors">View Archived Tiers</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div v-for="pkg in packages" :key="pkg.name" class="bg-surface-container-high rounded-xl overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="px-3 py-1 rounded text-[9px] font-black font-headline uppercase tracking-wider" :class="pkg.badgeBg">{{ pkg.badge }}</span>
                            <p class="text-[10px] text-zinc-500 uppercase tracking-widest font-headline font-bold">Tier Level</p>
                        </div>
                        <h4 class="text-xl font-black font-headline text-white uppercase tracking-tight mb-2">{{ pkg.name }}</h4>
                        <div class="flex items-baseline gap-1 mb-4">
                            <span class="text-3xl font-black font-headline text-white">{{ pkg.price }}</span>
                            <span class="text-sm text-zinc-500">{{ pkg.period }}</span>
                            <span class="ms-4 text-[10px] text-zinc-500 font-headline uppercase tracking-widest">Freeze: {{ pkg.duration }}</span>
                        </div>
                        <ul class="space-y-2">
                            <li v-for="feature in pkg.features" :key="feature" class="flex items-start gap-2 text-sm text-zinc-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary-fixed mt-1.5 shrink-0"></span>
                                {{ feature }}
                            </li>
                        </ul>
                    </div>
                    <div class="flex" style="border-top: 1px solid rgba(68, 73, 51, 0.1);">
                        <button class="flex-1 py-4 text-center text-[10px] font-black font-headline uppercase tracking-widest text-zinc-400 hover:text-white hover:bg-surface-container-highest transition-colors">Edit Logic</button>
                        <div style="border-left: 1px solid rgba(68, 73, 51, 0.1);"></div>
                        <button class="px-5 py-4 text-zinc-400 hover:text-white hover:bg-surface-container-highest transition-colors">
                            <MoreVertical class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Promo Code Engine + Freeze Control -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Promo Codes -->
            <div class="lg:col-span-2 bg-surface-container-high rounded-xl p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-black font-headline text-white uppercase tracking-tighter">Promo Code Engine</h3>
                    <button class="bg-primary-fixed text-on-primary-fixed px-4 py-2 rounded text-[10px] font-black font-headline uppercase tracking-widest">Add New Code</button>
                </div>
                <table class="w-full text-left font-body">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(68, 73, 51, 0.1);">
                            <th class="py-3 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Campaign Code</th>
                            <th class="py-3 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Discount</th>
                            <th class="py-3 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Usage</th>
                            <th class="py-3 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Expiry</th>
                            <th class="py-3 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="promo in promoCodes" :key="promo.code" style="border-bottom: 1px solid rgba(68, 73, 51, 0.05);">
                            <td class="py-4 font-bold text-white text-sm uppercase tracking-tight">{{ promo.code }}</td>
                            <td class="py-4 text-sm text-primary-fixed font-bold">{{ promo.discount }}</td>
                            <td class="py-4 text-sm text-zinc-400">{{ promo.maxUse }}</td>
                            <td class="py-4 text-sm text-zinc-400">{{ promo.expiry }}</td>
                            <td class="py-4">
                                <span class="text-xs font-bold uppercase" :class="promo.statusClass">{{ promo.status }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Freeze Control -->
            <div class="bg-surface-container-high rounded-xl p-6">
                <h3 class="text-lg font-black font-headline text-white uppercase tracking-tighter mb-6">Freeze Control</h3>
                <div class="space-y-4">
                    <div v-for="req in freezeRequests" :key="req.name" class="bg-surface-container-low p-4 rounded-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <Snowflake class="h-4 w-4 text-secondary-fixed-dim" />
                            <span class="font-bold text-white text-sm">{{ req.name }}</span>
                        </div>
                        <p class="text-xs text-zinc-400">{{ req.dates }}</p>
                        <p class="text-[10px] text-zinc-500 uppercase mt-1">{{ req.reason }}</p>
                        <div class="flex gap-2 mt-3">
                            <button class="bg-primary-fixed/20 text-primary-fixed px-3 py-1.5 rounded text-[9px] font-black font-headline uppercase tracking-wider hover:bg-primary-fixed/30 transition-colors">Approve</button>
                            <button class="bg-surface-container-highest text-zinc-400 px-3 py-1.5 rounded text-[9px] font-black font-headline uppercase tracking-wider hover:text-white transition-colors">Deny</button>
                        </div>
                    </div>
                </div>
                <button class="w-full mt-4 py-3 text-center text-[10px] font-black font-headline text-primary-fixed uppercase tracking-widest hover:bg-surface-container-low transition-colors rounded-lg">
                    View All Requests (5)
                </button>
            </div>
        </div>
    </div>
</template>
