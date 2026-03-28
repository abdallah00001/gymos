<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { UserPlus, Users, TrendingUp, MoreHorizontal, ChevronLeft, ChevronRight } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });
const { t } = useI18n();

const elitePerformers = [
    { name: 'Sarah Jenkins', role: 'Sales Lead', amount: '$24,400', target: '102% of target', avatar: 'SJ' },
    { name: 'David Chen', role: 'Senior Admin', amount: '$19,200', target: '86% of target', avatar: 'DC' },
    { name: 'Elena Rodriguez', role: 'Front Desk', amount: '$16,800', target: '84% of target', avatar: 'ER' },
];

const schedules = [
    { name: 'Sarah Jenkins', role: 'Sales Lead', avatar: 'SJ', shifts: ['09:00 - 16:00', '08:00 - 16:00', 'Off', '08:00 - 18:00', '08:00 - 16:00', '10:00 - 14:00', ''] },
    { name: 'David Chen', role: 'Admin', avatar: 'DC', shifts: ['14:00 - 22:00', '14:00 - 22:00', '', '14:00 - 22:00', '14:00 - 22:00', '10:00 - 20:00', ''] },
];

const roster = [
    { name: 'Monica Geller', email: 'monica.g@kinetic.com', role: 'Admin', roleBg: 'bg-primary-fixed/20 text-primary-fixed', branch: 'Downtown Hub', kpi: 108, status: 'Active' },
    { name: 'Thomas Wright', email: 't.wright@kinetic.com', role: 'Sales', roleBg: 'bg-tertiary-fixed-dim/20 text-tertiary-fixed-dim', branch: 'Eastside HQ', kpi: 94, status: 'Active' },
    { name: 'Chloe Miller', email: 'chloe.m@kinetic.com', role: 'Front Desk', roleBg: 'bg-secondary-container text-on-secondary-container', branch: 'Westside Loft', kpi: 82, status: 'On Leave' },
];

const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
</script>

<template>
    <Head :title="t('nav.staff')" />

    <div class="space-y-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <h1 class="text-4xl md:text-5xl font-black font-headline text-white uppercase tracking-tighter">
                    Staff Authority
                </h1>
                <p class="text-sm text-zinc-500 mt-1">Managing 24 performance personnel across 3 regional branches.</p>
            </div>
            <div class="flex gap-3">
                <button class="kinetic-gradient-cta px-5 py-3 rounded-lg font-headline font-black uppercase text-on-primary-fixed text-[10px] tracking-widest flex items-center gap-2">
                    <UserPlus class="h-4 w-4" />
                    Add Staff Member
                </button>
                <button class="bg-surface-container-highest px-5 py-3 rounded-lg font-headline font-black uppercase text-primary-fixed text-[10px] tracking-widest flex items-center gap-2 hover:bg-surface-bright transition-colors">
                    <Users class="h-4 w-4" />
                    Client Assignment
                </button>
            </div>
        </div>

        <!-- KPI + Elite Performers -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Global KPI -->
            <div class="bg-surface-container-low p-8 rounded-xl relative overflow-hidden">
                <p class="text-[10px] font-black font-headline text-primary-fixed uppercase tracking-[0.2em] mb-1">Global KPI Progress</p>
                <h2 class="text-5xl font-black font-headline text-white tracking-tighter">$142k</h2>
                <p class="text-xs text-zinc-500 mt-1">Total Sales This Month</p>
                <div class="mt-6">
                    <div class="flex justify-between text-[10px] font-headline font-bold uppercase tracking-widest mb-2">
                        <span class="text-zinc-400">Target $160k</span>
                        <span class="text-primary-fixed">89%</span>
                    </div>
                    <div class="w-full h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                        <div class="w-[89%] h-full bg-primary-fixed rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Elite Performers -->
            <div class="lg:col-span-2 bg-surface-container-high p-8 rounded-xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-black font-headline text-white uppercase tracking-tight">Elite Performers</h3>
                    <span class="text-[10px] font-headline font-bold text-zinc-500 uppercase tracking-widest">Live Rankings</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div v-for="(performer, i) in elitePerformers" :key="performer.name" class="bg-surface-container-low p-5 rounded-xl">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-white font-headline font-bold text-xs">
                                {{ performer.avatar }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white uppercase tracking-tight">{{ performer.name }}</p>
                                <p class="text-[10px] text-zinc-500 uppercase tracking-wider">{{ performer.role }}</p>
                            </div>
                        </div>
                        <p class="text-2xl font-black font-headline tracking-tighter" :class="i === 0 ? 'text-primary-fixed' : 'text-white'">
                            {{ performer.amount }}
                        </p>
                        <p class="text-[10px] text-zinc-500 mt-1 uppercase">{{ performer.target }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personnel Deployments (Shift Schedule) -->
        <section>
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black font-headline text-white uppercase italic tracking-tighter">Personnel Deployments</h3>
                <div class="flex items-center gap-4">
                    <button class="text-zinc-500 hover:text-white transition-colors"><ChevronLeft class="h-5 w-5" /></button>
                    <span class="text-xs font-headline font-bold text-zinc-400 uppercase tracking-widest">Oct 22 - Oct 28, 2025</span>
                    <button class="text-zinc-500 hover:text-white transition-colors"><ChevronRight class="h-5 w-5" /></button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-body">
                    <thead>
                        <tr>
                            <th class="py-3 pe-6 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest w-48">Staff Member</th>
                            <th v-for="day in days" :key="day" class="py-3 px-2 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest text-center">
                                {{ day.slice(0, 3) }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="staff in schedules" :key="staff.name" style="border-bottom: 1px solid rgba(68, 73, 51, 0.05);">
                            <td class="py-4 pe-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-xs font-bold text-white">
                                        {{ staff.avatar }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-white">{{ staff.name }}</p>
                                        <p class="text-[10px] text-zinc-500 uppercase">{{ staff.role }}</p>
                                    </div>
                                </div>
                            </td>
                            <td v-for="(shift, i) in staff.shifts" :key="i" class="py-4 px-2 text-center">
                                <span v-if="shift" class="text-[10px] font-bold text-zinc-300 bg-surface-container-highest px-2 py-1 rounded">
                                    {{ shift }}
                                </span>
                                <span v-else class="text-[10px] text-zinc-600">Off</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Core Staff Roster -->
        <section class="bg-surface-container-high rounded-xl p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black font-headline text-white uppercase italic tracking-tighter">Core Staff Roster</h3>
                <div class="flex gap-3 items-center">
                    <button class="bg-surface-container-highest text-zinc-400 px-4 py-2 rounded text-[10px] font-black font-headline uppercase tracking-widest">All Branches</button>
                    <button class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center">
                        <UserPlus class="h-4 w-4 text-on-primary-fixed" />
                    </button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left font-body">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(68, 73, 51, 0.1);">
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Name & Profile</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Role</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Branch</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">KPI Performance</th>
                            <th class="py-4 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Status</th>
                            <th class="py-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="member in roster" :key="member.name" class="group hover:bg-surface-container-highest/30 transition-colors" style="border-bottom: 1px solid rgba(68, 73, 51, 0.05);">
                            <td class="py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-white font-bold text-xs">
                                        {{ member.name.split(' ').map(n => n[0]).join('') }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-white text-sm">{{ member.name }}</p>
                                        <p class="text-xs text-zinc-500">{{ member.email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5">
                                <span class="px-2 py-1 rounded text-[9px] font-black font-headline uppercase tracking-wider" :class="member.roleBg">
                                    {{ member.role }}
                                </span>
                            </td>
                            <td class="py-5 text-sm text-zinc-400">{{ member.branch }}</td>
                            <td class="py-5">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                        <div class="h-full rounded-full" :class="member.kpi >= 100 ? 'bg-primary-fixed' : member.kpi >= 80 ? 'bg-secondary-fixed-dim' : 'bg-tertiary-fixed-dim'" :style="{ width: Math.min(member.kpi, 100) + '%' }"></div>
                                    </div>
                                    <span class="text-xs font-bold" :class="member.kpi >= 100 ? 'text-primary-fixed' : 'text-zinc-400'">{{ member.kpi }}%</span>
                                </div>
                            </td>
                            <td class="py-5">
                                <span class="flex items-center gap-1.5 text-xs font-bold" :class="member.status === 'Active' ? 'text-primary-fixed' : 'text-tertiary-fixed-dim'">
                                    <span class="w-2 h-2 rounded-full" :class="member.status === 'Active' ? 'bg-primary-fixed' : 'bg-tertiary-fixed-dim'"></span>
                                    {{ member.status }}
                                </span>
                            </td>
                            <td class="py-5">
                                <button class="text-zinc-500 hover:text-white transition-colors">
                                    <MoreHorizontal class="h-5 w-5" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-6">
                <p class="text-xs text-zinc-500">Showing 3 of 24 members</p>
                <div class="flex gap-2">
                    <button class="bg-surface-container-highest px-4 py-2 rounded text-[10px] font-black font-headline uppercase tracking-widest text-zinc-400 hover:text-white transition-colors">Previous</button>
                    <button class="bg-surface-container-highest px-4 py-2 rounded text-[10px] font-black font-headline uppercase tracking-widest text-zinc-400 hover:text-white transition-colors">Next</button>
                </div>
            </div>
        </section>
    </div>
</template>
