<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Filter, Download, UserPlus, MessageSquare } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });
const { t } = useI18n();

const heroStats = [
    { label: 'Active Trainees', value: '12', subtitle: 'Steady', accentClass: 'text-primary-fixed' },
    { label: 'Avg Compliance', value: '88%', subtitle: 'Training & Diet', accentClass: 'text-primary-fixed' },
    { label: 'Pending Feedback', value: '4', subtitle: 'Requests', accentClass: 'text-tertiary-fixed-dim' },
];

const trainees = [
    { name: 'Marcus Thorne', joined: '4 months ago', goal: 'Hypertrophy', goalBg: 'bg-primary-fixed/20 text-primary-fixed', weight: '94.2kg', change: '+2.8%', compliance: 86, lastSession: 'Today, 08:00', sessionStatus: 'Present' },
    { name: 'Elena Vance', joined: '2 weeks ago', goal: 'Fat Loss', goalBg: 'bg-error-container/20 text-error', weight: '68.5kg', change: '-3.2%', compliance: 72, lastSession: 'Oct 24, 17:30', sessionStatus: 'No Show' },
    { name: 'Jordan Smith', joined: '6 months ago', goal: 'Performance', goalBg: 'bg-secondary-container text-on-secondary-container', weight: '82.0kg', change: '+0.5%', compliance: 95, lastSession: 'Oct 25, 06:00', sessionStatus: 'Present' },
];

const chartBars = [
    { day: 'Mon', present: 70, absent: 30 },
    { day: 'Tue', present: 85, absent: 15 },
    { day: 'Wed', present: 60, absent: 40 },
    { day: 'Thu', present: 90, absent: 10 },
    { day: 'Fri', present: 95, absent: 5 },
    { day: 'Sat', present: 50, absent: 50 },
    { day: 'Sun', present: 30, absent: 70 },
];
</script>

<template>
    <Head :title="t('nav.trainers')" />

    <div class="space-y-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <h1 class="text-4xl md:text-5xl font-black font-headline text-white uppercase tracking-tighter">
                    Trainer Command
                </h1>
                <p class="text-sm text-primary-fixed font-headline font-bold uppercase tracking-widest mt-1">
                    Managing 12 Active Trainees
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-surface-container-highest px-4 py-2 rounded-lg text-[10px] font-headline font-bold uppercase tracking-widest text-zinc-400 flex items-center gap-2">
                    System Status
                    <span class="flex items-center gap-1 text-primary-fixed">
                        <span class="w-2 h-2 rounded-full bg-primary-fixed animate-pulse"></span>
                        Live Sync Active
                    </span>
                </span>
            </div>
        </div>

        <!-- Hero Stats -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div v-for="stat in heroStats" :key="stat.label" class="bg-surface-container-low p-8 rounded-xl relative overflow-hidden group">
                <div class="absolute inset-0 bg-primary-fixed opacity-5 group-hover:opacity-10 transition-opacity"></div>
                <p class="text-[10px] font-black font-headline text-zinc-400 uppercase tracking-[0.2em] mb-1">{{ stat.label }}</p>
                <div class="flex items-end gap-3">
                    <h2 class="text-5xl font-black font-headline text-white tracking-tighter">{{ stat.value }}</h2>
                    <span class="text-xs font-bold uppercase mb-2" :class="stat.accentClass">{{ stat.subtitle }}</span>
                </div>
            </div>
        </section>

        <!-- Active Roster -->
        <section>
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black font-headline text-white uppercase italic tracking-tighter">Active Roster</h3>
                <div class="flex gap-3">
                    <button class="text-zinc-400 hover:text-white transition-colors"><Filter class="h-5 w-5" /></button>
                    <button class="text-zinc-400 hover:text-white transition-colors"><Download class="h-5 w-5" /></button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-body">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(68, 73, 51, 0.1);">
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Trainee</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Primary Goal</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Latest InBody</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Compliance</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Last Session</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="trainee in trainees" :key="trainee.name" class="group hover:bg-surface-container-high/30 transition-colors" style="border-bottom: 1px solid rgba(68, 73, 51, 0.05);">
                            <td class="py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-white font-bold text-xs">
                                        {{ trainee.name.split(' ').map(n => n[0]).join('') }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-white text-sm">{{ trainee.name }}</p>
                                        <p class="text-[10px] text-zinc-500 uppercase">Joined {{ trainee.joined }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5">
                                <span class="px-2 py-1 rounded text-[9px] font-black font-headline uppercase tracking-wider" :class="trainee.goalBg">
                                    {{ trainee.goal }}
                                </span>
                            </td>
                            <td class="py-5">
                                <p class="text-sm text-white font-bold">{{ trainee.weight }}</p>
                                <p class="text-[10px]" :class="trainee.change.startsWith('+') ? 'text-primary-fixed' : 'text-error'">{{ trainee.change }}</p>
                            </td>
                            <td class="py-5">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                        <div class="h-full rounded-full" :class="trainee.compliance >= 90 ? 'bg-primary-fixed' : trainee.compliance >= 75 ? 'bg-secondary-fixed-dim' : 'bg-tertiary-fixed-dim'" :style="{ width: trainee.compliance + '%' }"></div>
                                    </div>
                                    <span class="text-xs font-bold text-zinc-400">{{ trainee.compliance }}%</span>
                                </div>
                            </td>
                            <td class="py-5">
                                <p class="text-sm text-zinc-400">{{ trainee.lastSession }}</p>
                                <p class="text-[10px] font-bold uppercase" :class="trainee.sessionStatus === 'Present' ? 'text-primary-fixed' : 'text-error'">{{ trainee.sessionStatus }}</p>
                            </td>
                            <td class="py-5">
                                <button class="w-8 h-8 rounded-full bg-primary-fixed/10 flex items-center justify-center hover:bg-primary-fixed/20 transition-colors">
                                    <UserPlus class="h-4 w-4 text-primary-fixed" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Squad Performance + AI Insight -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-surface-container-low p-8 rounded-xl">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-black font-headline text-white uppercase tracking-tighter">Squad Performance</h3>
                        <p class="text-[10px] text-zinc-500 font-headline uppercase tracking-widest">Weekly Attendance Overview</p>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex items-center gap-2 text-[10px] font-bold text-zinc-400"><span class="w-2 h-2 rounded-full bg-primary-fixed"></span> Present</span>
                        <span class="flex items-center gap-2 text-[10px] font-bold text-zinc-400"><span class="w-2 h-2 rounded-full bg-surface-container-highest"></span> Absent</span>
                    </div>
                </div>
                <div class="flex items-end justify-between h-40 gap-4 px-4">
                    <div v-for="bar in chartBars" :key="bar.day" class="w-full flex flex-col items-center gap-1">
                        <div class="w-full flex flex-col gap-0.5" style="height: 140px;">
                            <div class="bg-primary-fixed rounded-t" :style="{ height: bar.present + '%' }"></div>
                            <div class="bg-surface-container-highest rounded-b flex-1"></div>
                        </div>
                        <span class="text-[10px] font-bold text-zinc-500 uppercase">{{ bar.day }}</span>
                    </div>
                </div>
            </div>

            <!-- AI Insight Card -->
            <div class="bg-primary-fixed rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-black font-headline text-on-primary-fixed uppercase tracking-tighter mb-4">
                        Optimize Recovery Cycles
                    </h3>
                    <p class="text-sm text-on-primary-fixed/80 leading-relaxed">
                        Check compliance for Trainee Elena. High frequency of missed sessions often indicates excessive CNS fatigue or low motivation. Schedule a 1:1 check-in.
                    </p>
                </div>
                <button class="mt-6 bg-on-primary-fixed text-primary-fixed px-4 py-3 rounded-lg font-headline font-black uppercase text-[10px] tracking-widest text-center hover:bg-on-primary-fixed/90 transition-colors">
                    Action Insights
                </button>
            </div>
        </div>
    </div>
</template>
