<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Dumbbell, Activity, Scale, Utensils, Pill, MessageSquare, TrendingUp, TrendingDown } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });
const { t } = useI18n();

const inbodyStats = [
    { label: 'Total Weight', value: '94.2', unit: 'kg', change: '-1.4kg vs Prev', positive: true },
    { label: 'Body Fat', value: '12.4', unit: '%', change: '-0.8% vs Prev', positive: true },
    { label: 'Muscle Mass', value: '48.1', unit: 'kg', change: '+0.3kg vs Prev', positive: true },
];

const meals = [
    { name: 'Breakfast: Power Start', desc: '8 Egg Whites, 100g Oats, Blueberries, Almond Butter', time: '07:00 AM' },
    { name: 'Pre-Workout Fuel', desc: '180g Chicken Breast, 200g Jasmine Rice, Asparagus', time: '11:00 AM' },
    { name: 'Post-Workout Lunch', desc: '200g Lean Beef, Large Sweet Potato, Mixed Greens', time: '02:00 PM' },
];

const supplements = [
    { name: 'Omega-3 Fish Oil', dose: '2x Capsules · Morning', active: true },
    { name: 'Creatine Monohydrate', dose: '5g · Pre-workout', active: true },
    { name: 'Elite Multivitamin', dose: '1x Tablet · Lunch', active: true },
];

const feedItems = [
    { author: 'Marcus A.', role: 'member', text: '"Leg session felt explosive today. Increased squat by 2.5kg. Knees feeling 100%."', time: 'Today, 09:00am' },
    { author: 'Trainer Alex', role: 'trainer', text: '"Great work on the volume increase. Let\'s aim to maintain this for the rest of the..."', time: 'Today, 10:15am' },
];
</script>

<template>
    <Head title="Trainee Profile" />

    <div class="space-y-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="bg-primary-fixed/20 text-primary-fixed px-3 py-1 rounded text-[10px] font-black font-headline uppercase tracking-widest">
                        Elite Performance Plan
                    </span>
                    <span class="text-[10px] text-zinc-500 uppercase tracking-widest">Active Member Since 2023</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black font-headline text-white uppercase tracking-tighter">
                    Marcus<br/>
                    <span class="text-primary-fixed">Aurelius</span>
                </h1>
            </div>
            <div class="space-y-3">
                <div class="bg-surface-container-high p-4 rounded-xl text-end">
                    <p class="text-[10px] font-headline font-bold text-zinc-400 uppercase tracking-widest">Primary Objective</p>
                    <span class="kinetic-gradient-cta px-4 py-2 rounded-lg font-headline font-black uppercase text-on-primary-fixed text-sm tracking-widest inline-block mt-1">
                        Hypertrophy
                    </span>
                </div>
                <div class="bg-surface-container-high p-4 rounded-xl">
                    <p class="text-[10px] font-headline font-bold text-zinc-400 uppercase tracking-widest mb-1">Weekly Compliance</p>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-black font-headline text-white">92%</span>
                        <span class="text-xs text-primary-fixed font-bold mb-1">+6%</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <p class="text-[10px] text-zinc-500 uppercase">Calories</p>
                            <p class="text-sm font-bold text-white">3,250 <span class="text-zinc-500 font-normal">/ day</span></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-zinc-500 uppercase">Hours Trained</p>
                            <p class="text-sm font-bold text-white">8.5 <span class="text-zinc-500 font-normal">hrs</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- InBody Statistics -->
        <section class="bg-surface-container-low p-8 rounded-xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black font-headline text-white uppercase tracking-tighter">InBody Statistics Hub</h3>
                <span class="text-[10px] text-zinc-500 font-headline uppercase tracking-widest">Last Scan: Oct 18, 2025</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div v-for="stat in inbodyStats" :key="stat.label" class="bg-surface-container-high p-6 rounded-xl">
                    <p class="text-[10px] font-headline font-bold text-zinc-400 uppercase tracking-widest mb-2">{{ stat.label }}</p>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-black font-headline text-white tracking-tighter">{{ stat.value }}</span>
                        <span class="text-lg text-zinc-500 font-headline">{{ stat.unit }}</span>
                    </div>
                    <div class="flex items-center gap-1 mt-2 text-xs font-bold" :class="stat.positive ? 'text-primary-fixed' : 'text-error'">
                        <TrendingUp v-if="stat.positive" class="h-3 w-3" />
                        <TrendingDown v-else class="h-3 w-3" />
                        <span>{{ stat.change }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Diet / Training / Supplements Tabs -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <!-- Tab Nav -->
                <div class="flex gap-1 mb-6" style="border-bottom: 1px solid rgba(68, 73, 51, 0.1);">
                    <button class="px-6 py-3 text-[10px] font-black font-headline uppercase tracking-widest text-primary-fixed" style="border-bottom: 2px solid #c8f308;">Diet</button>
                    <button class="px-6 py-3 text-[10px] font-black font-headline uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Training</button>
                    <button class="px-6 py-3 text-[10px] font-black font-headline uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Supplements</button>
                </div>

                <!-- Meal Plan -->
                <div class="space-y-1">
                    <div class="flex items-center gap-3 mb-4">
                        <h3 class="text-xl font-black font-headline text-white uppercase tracking-tighter">Meal Plan</h3>
                        <span class="bg-tertiary-fixed-dim/20 text-tertiary-fixed-dim px-2 py-1 rounded text-[9px] font-black font-headline uppercase">Phase: Bulk</span>
                        <button class="text-primary-fixed text-xs font-headline font-bold uppercase tracking-wider ms-auto hover:text-primary-fixed-dim transition-colors">
                            Customize Plan
                        </button>
                    </div>
                    <div v-for="meal in meals" :key="meal.name" class="bg-surface-container-high p-5 rounded-xl flex items-center justify-between group hover:bg-surface-container-highest transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center">
                                <Utensils class="h-5 w-5 text-zinc-400" />
                            </div>
                            <div>
                                <p class="font-bold text-white text-sm">{{ meal.name }}</p>
                                <p class="text-xs text-zinc-500 mt-0.5">{{ meal.desc }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] text-zinc-500 font-headline font-bold uppercase tracking-widest">{{ meal.time }}</span>
                    </div>
                </div>
            </div>

            <!-- Supplements + Feed -->
            <div class="space-y-6">
                <!-- Supplement Stack -->
                <div class="bg-surface-container-high p-6 rounded-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <Pill class="h-4 w-4 text-primary-fixed" />
                        <h4 class="text-sm font-black font-headline text-white uppercase tracking-tight">Supplement Stack</h4>
                    </div>
                    <div class="space-y-3">
                        <div v-for="supp in supplements" :key="supp.name" class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-white font-medium">{{ supp.name }}</p>
                                <p class="text-[10px] text-zinc-500 uppercase">{{ supp.dose }}</p>
                            </div>
                            <span class="w-5 h-5 rounded-full bg-primary-fixed/20 flex items-center justify-center">
                                <span class="w-2 h-2 rounded-full bg-primary-fixed"></span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Performance Feed -->
                <div class="bg-surface-container-high p-6 rounded-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <MessageSquare class="h-4 w-4 text-primary-fixed" />
                        <h4 class="text-sm font-black font-headline text-white uppercase tracking-tight">Performance Feed</h4>
                    </div>
                    <div class="space-y-4">
                        <div v-for="item in feedItems" :key="item.time" class="bg-surface-container-low p-4 rounded-lg">
                            <p class="text-xs font-bold uppercase tracking-wider mb-2" :class="item.role === 'trainer' ? 'text-primary-fixed' : 'text-white'">
                                {{ item.author }}
                            </p>
                            <p class="text-sm text-zinc-400 leading-relaxed">{{ item.text }}</p>
                            <p class="text-[10px] text-zinc-600 mt-2 uppercase">{{ item.time }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
