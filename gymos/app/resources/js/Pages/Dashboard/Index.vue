<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    TrendingUp,
    UserPlus,
    Clock,
    AlertTriangle,
    MapPin,
    MessageSquare,
    Package,
    Award,
    Users,
    Activity,
    BarChart3,
    Dumbbell,
} from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });

const { t } = useI18n();

interface Props {
    stats?: {
        live_checkins: number;
        active_members: number;
        expiring_soon: number;
        revenue_today: number;
        new_enrollments: number;
        staff_on_shift: number;
        lead_pipeline: number;
        classes_today: number;
        currently_in_gym: number;
        frozen_subs: number;
        stock_alerts: number;
        unsigned_waivers: number;
    };
}

const props = withDefaults(defineProps<Props>(), {
    stats: () => ({
        live_checkins: 47,
        active_members: 1204,
        expiring_soon: 28,
        revenue_today: 142800,
        new_enrollments: 48,
        staff_on_shift: 12,
        lead_pipeline: 34,
        classes_today: 8,
        currently_in_gym: 84,
        frozen_subs: 15,
        stock_alerts: 3,
        unsigned_waivers: 5,
    }),
});

const heroMetrics = [
    {
        label: 'Total Revenue',
        value: '$142.8k',
        trend: '+12.4% vs LY',
        trendIcon: TrendingUp,
        trendColor: 'text-primary-fixed',
        accent: 'primary-fixed',
    },
    {
        label: 'Active Members',
        value: '1,204',
        trend: '+48 this week',
        trendIcon: UserPlus,
        trendColor: 'text-primary-fixed',
        accent: 'primary-fixed',
    },
    {
        label: 'Trainer Utilization',
        value: '84%',
        trend: 'Peak: 6PM - 8PM',
        trendIcon: Clock,
        trendColor: 'text-zinc-500',
        accent: 'primary-fixed',
    },
    {
        label: 'Inventory Alerts',
        value: '03',
        trend: 'Restock required',
        trendIcon: AlertTriangle,
        trendColor: 'text-error',
        accent: 'tertiary-fixed-dim',
    },
];

const chartBars = [
    { day: 'MON', height: '40%', active: false },
    { day: 'TUE', height: '55%', active: false },
    { day: 'WED', height: '75%', active: true },
    { day: 'THU', height: '65%', active: false },
    { day: 'FRI', height: '90%', active: true },
    { day: 'SAT', height: '45%', active: false },
    { day: 'SUN', height: '30%', active: false },
];

const activityItems = [
    {
        icon: UserPlus,
        iconBg: 'bg-primary-fixed/10',
        iconColor: 'text-primary-fixed',
        title: 'New member: Marcus Aurelius',
        subtitle: "Signed up for 'Elite Performance' Plan",
        time: '2 minutes ago',
    },
    {
        icon: MessageSquare,
        iconBg: 'bg-tertiary-fixed-dim/10',
        iconColor: 'text-tertiary-fixed-dim',
        title: 'Trainer feedback update',
        subtitle: 'Coach Sarah logged weekly session notes',
        time: '14 minutes ago',
    },
    {
        icon: Package,
        iconBg: 'bg-error-container/20',
        iconColor: 'text-error',
        title: 'Low Inventory: Whey Isolate',
        subtitle: 'Central Branch down to 5 units',
        time: '1 hour ago',
    },
    {
        icon: Award,
        iconBg: 'bg-secondary-container/20',
        iconColor: 'text-secondary-fixed-dim',
        title: 'Milestone Achieved',
        subtitle: 'Revenue hit 100% of monthly target',
        time: '3 hours ago',
    },
];

const branches = [
    {
        name: 'Downtown Hub',
        members: '482 Members',
        growth: '+18.2%',
        growthPositive: true,
        occupancy: 85,
        status: 'Peak Performance',
        statusClass: 'bg-primary-fixed/10 text-primary-fixed',
        barColor: 'bg-primary-fixed',
        iconColor: 'text-primary-fixed',
        iconBg: 'bg-primary-fixed/20',
    },
    {
        name: 'The Warehouse',
        members: '312 Members',
        growth: '+5.4%',
        growthPositive: true,
        occupancy: 62,
        status: 'Steady',
        statusClass: 'bg-surface-container-highest text-zinc-400',
        barColor: 'bg-secondary-fixed-dim',
        iconColor: 'text-secondary-fixed-dim',
        iconBg: 'bg-secondary-container/20',
    },
    {
        name: 'Uptown Elite',
        members: '410 Members',
        growth: '-2.1%',
        growthPositive: false,
        occupancy: 78,
        status: 'Watchlist',
        statusClass: 'bg-error-container/20 text-error',
        barColor: 'bg-tertiary-fixed-dim',
        iconColor: 'text-tertiary-fixed-dim',
        iconBg: 'bg-tertiary-fixed-dim/20',
    },
];

const quickActions = [
    { icon: UserPlus, label: 'Add New Staff' },
    { icon: Award, label: 'Create Promo Code' },
    { icon: BarChart3, label: 'View Reports' },
];
</script>

<template>
    <Head :title="t('dashboard.title')" />

    <div class="space-y-8">
        <!-- ═══ HERO METRICS: "Metric Hero" Pattern ═══ -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div
                v-for="metric in heroMetrics"
                :key="metric.label"
                class="bg-surface-container-high p-8 rounded-xl relative overflow-hidden group"
            >
                <div
                    class="absolute inset-0 opacity-5 group-hover:opacity-10 transition-opacity"
                    :class="`bg-${metric.accent}`"
                />
                <p class="text-zinc-400 font-headline font-bold uppercase text-[10px] tracking-[0.2em] mb-2">
                    {{ metric.label }}
                </p>
                <h2 class="text-5xl font-black font-headline text-white tracking-tighter">
                    {{ metric.value }}
                </h2>
                <div class="flex items-center gap-1 mt-4 font-bold text-xs" :class="metric.trendColor">
                    <component :is="metric.trendIcon" class="h-4 w-4" />
                    <span>{{ metric.trend }}</span>
                </div>
            </div>
        </section>

        <!-- ═══ MAIN GRID: Charts + Activity ═══ -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Column 1-2: Growth + Quick Actions -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Growth Velocity Chart -->
                <div class="bg-surface-container-low p-8 rounded-xl">
                    <div class="flex justify-between items-end mb-10">
                        <div>
                            <h3 class="text-2xl font-black font-headline text-white uppercase italic tracking-tighter">
                                Growth Velocity
                            </h3>
                            <p class="text-xs text-zinc-500 font-headline font-bold tracking-widest uppercase">
                                Weekly Membership Acquisition
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <span class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded text-[10px] font-black font-headline uppercase">
                                Current
                            </span>
                            <span class="bg-surface-container-highest text-zinc-400 px-3 py-1 rounded text-[10px] font-black font-headline uppercase">
                                Projection
                            </span>
                        </div>
                    </div>

                    <!-- Chart Bars -->
                    <div class="flex items-end justify-between h-48 gap-4 px-4">
                        <div
                            v-for="bar in chartBars"
                            :key="bar.day"
                            class="w-full rounded-t-lg relative group cursor-pointer transition-all hover:opacity-80"
                            :class="bar.active ? 'bg-primary-fixed' : 'bg-surface-container-highest'"
                            :style="{ height: bar.height }"
                        >
                            <div
                                class="absolute -top-8 left-1/2 -translate-x-1/2 text-[10px] font-bold uppercase transition-opacity"
                                :class="bar.active ? 'text-primary-fixed opacity-100' : 'text-zinc-500 opacity-0 group-hover:opacity-100'"
                            >
                                {{ bar.day }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <button
                        v-for="action in quickActions"
                        :key="action.label"
                        class="bg-surface-container-high hover:bg-surface-container-highest transition-all p-6 rounded-xl flex flex-col items-center gap-3 text-center group ghost-border hover:outline-primary-fixed/20"
                    >
                        <component :is="action.icon" class="h-8 w-8 text-primary-fixed transition-transform group-hover:scale-110" />
                        <span class="text-[10px] font-black font-headline text-white uppercase tracking-widest">
                            {{ action.label }}
                        </span>
                    </button>
                </div>
            </div>

            <!-- Column 3: Live Activity Feed -->
            <div class="lg:col-span-1">
                <div class="bg-surface-container-low h-full p-8 rounded-xl flex flex-col">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-xl font-black font-headline text-white uppercase tracking-tighter">
                            Live Activity
                        </h3>
                        <Activity class="h-5 w-5 text-zinc-600" />
                    </div>

                    <div class="space-y-2 flex-1 overflow-y-auto">
                        <div
                            v-for="(item, index) in activityItems"
                            :key="index"
                            class="flex gap-4 p-4 rounded-lg hover:bg-surface-container-high transition-colors"
                        >
                            <div
                                class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
                                :class="item.iconBg"
                            >
                                <component :is="item.icon" class="h-5 w-5" :class="item.iconColor" />
                            </div>
                            <div>
                                <p class="text-sm text-white font-medium">{{ item.title }}</p>
                                <p class="text-xs text-zinc-500 mt-0.5">{{ item.subtitle }}</p>
                                <p class="text-[10px] font-bold text-zinc-600 uppercase mt-2">{{ item.time }}</p>
                            </div>
                        </div>
                    </div>

                    <button class="mt-8 text-xs font-black font-headline text-primary-fixed uppercase tracking-widest text-center py-4 w-full hover:bg-surface-container-high transition-colors" style="border-top: 1px solid rgba(68, 73, 51, 0.1);">
                        View Historical Logs
                    </button>
                </div>
            </div>
        </div>

        <!-- ═══ REGIONAL COMMAND: Branch Table ═══ -->
        <section class="bg-surface-container-high rounded-xl p-8">
            <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-8">
                <h3 class="text-2xl font-black font-headline text-white uppercase italic tracking-tighter">
                    Regional Command
                </h3>
                <div class="flex gap-3 overflow-x-auto pb-2 md:pb-0">
                    <button class="bg-primary-fixed text-on-primary-fixed px-4 py-2 rounded text-[10px] font-black font-headline uppercase tracking-widest whitespace-nowrap">
                        All Branches
                    </button>
                    <button
                        v-for="b in branches"
                        :key="b.name"
                        class="bg-surface-container-highest text-zinc-400 px-4 py-2 rounded text-[10px] font-black font-headline uppercase tracking-widest whitespace-nowrap hover:text-white transition-colors"
                    >
                        {{ b.name }}
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left font-body">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(68, 73, 51, 0.1);">
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Location</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Active Members</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Rev. Growth</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Occupancy</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="branch in branches"
                            :key="branch.name"
                            class="group hover:bg-surface-container-highest/30 transition-colors"
                            style="border-bottom: 1px solid rgba(68, 73, 51, 0.05);"
                        >
                            <td class="py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded flex items-center justify-center" :class="branch.iconBg">
                                        <MapPin class="h-4 w-4" :class="branch.iconColor" />
                                    </div>
                                    <span class="font-bold text-white uppercase tracking-tight text-sm">{{ branch.name }}</span>
                                </div>
                            </td>
                            <td class="py-5 text-sm text-zinc-400">{{ branch.members }}</td>
                            <td class="py-5 text-sm font-bold" :class="branch.growthPositive ? 'text-primary-fixed' : 'text-error'">
                                {{ branch.growth }}
                            </td>
                            <td class="py-5 text-sm text-zinc-400">
                                <div class="w-24 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                    <div
                                        class="h-full rounded-full transition-all"
                                        :class="branch.barColor"
                                        :style="{ width: branch.occupancy + '%' }"
                                    />
                                </div>
                            </td>
                            <td class="py-5 text-end">
                                <span
                                    class="px-2 py-1 text-[9px] font-black font-headline uppercase rounded"
                                    :class="branch.statusClass"
                                >
                                    {{ branch.status }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
