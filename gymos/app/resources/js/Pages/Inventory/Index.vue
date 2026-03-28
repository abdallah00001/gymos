<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Plus, ShoppingCart, AlertTriangle, TrendingUp, Search } from 'lucide-vue-next';

defineOptions({ layout: AdminLayout });
const { t } = useI18n();

const heroStats = [
    { label: 'Total Stock Value', value: '$42,850.22', change: '+$1,274 from last month', positive: true },
    { label: 'Monthly Sales Revenue', value: '$12,412.00', change: '8.1% increase', positive: true },
    { label: 'Active Restock Alerts', value: '08', change: '4 critical thresholds', positive: false },
];

const categories = ['All Items', 'Drinks', 'Supplements', 'Merch'];
const activeCategory = 'All Items';

const items = [
    { name: 'Whey Isolate', variant: 'Chocolate · 2kg', category: 'Supplement', badge: 'Low', badgeBg: 'bg-error-container/20 text-error', price: '$54.99', stock: 5 },
    { name: 'BCAA Drink', variant: 'Berry Blast · 500ml', category: 'Drink', badge: 'In Stock', badgeBg: 'bg-primary-fixed/20 text-primary-fixed', price: '$4.00', stock: 120 },
    { name: 'Peak Workout Meal (Chicken)', variant: 'Ready to Eat · 350g', category: 'Food', badge: '', badgeBg: '', price: '$14.00', stock: 45 },
];

const recentSales = [
    { buyer: 'Selina Kyle', item: 'Whey Isolate x2', time: '10 min ago' },
    { buyer: 'Marcus Aurelius', item: 'BCAA Drink x3', time: '25 min ago' },
    { buyer: 'Diana Prince', item: 'Creatine Mono x1', time: '1 hour ago' },
];

const quickRestock = [
    { name: 'Whey Isolate 2kg', qty: '+24' },
    { name: 'Creatine Pure 250 Units', qty: '+100' },
];
</script>

<template>
    <Head :title="t('nav.inventory')" />

    <div class="space-y-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-headline font-bold text-zinc-500 uppercase tracking-[0.2em] mb-1">Warehouse & Supply</p>
                <h1 class="text-4xl md:text-5xl font-black font-headline text-white uppercase tracking-tighter">
                    Inventory<br/>Command
                </h1>
            </div>
            <button class="kinetic-gradient-cta px-5 py-3 rounded-lg font-headline font-black uppercase text-on-primary-fixed text-[10px] tracking-widest flex items-center gap-2">
                <ShoppingCart class="h-4 w-4" />
                Create Purchase Order
            </button>
        </div>

        <!-- Hero Stats -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div v-for="stat in heroStats" :key="stat.label" class="bg-surface-container-low p-8 rounded-xl relative overflow-hidden group">
                <div class="absolute inset-0 bg-primary-fixed opacity-5 group-hover:opacity-10 transition-opacity"></div>
                <p class="text-[10px] font-black font-headline text-zinc-400 uppercase tracking-[0.2em] mb-1">{{ stat.label }}</p>
                <h2 class="text-3xl font-black font-headline text-white tracking-tighter">{{ stat.value }}</h2>
                <p class="text-xs mt-2 font-bold" :class="stat.positive ? 'text-primary-fixed' : 'text-error'">
                    <span class="flex items-center gap-1">
                        <TrendingUp v-if="stat.positive" class="h-3 w-3" />
                        <AlertTriangle v-else class="h-3 w-3" />
                        {{ stat.change }}
                    </span>
                </p>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Product Grid -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Category Tabs -->
                <div class="flex gap-2">
                    <button
                        v-for="cat in categories"
                        :key="cat"
                        class="px-4 py-2 rounded text-[10px] font-black font-headline uppercase tracking-widest transition-colors"
                        :class="cat === activeCategory ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-highest text-zinc-400 hover:text-white'"
                    >
                        {{ cat }}
                    </button>
                </div>

                <!-- Search -->
                <div class="relative group">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-500 group-focus-within:text-primary-fixed" />
                    <input
                        class="w-full bg-surface-container-highest border-none rounded-lg py-2.5 pl-10 pr-4 text-sm text-on-surface placeholder:text-zinc-500 focus:ring-1 focus:ring-primary-fixed font-body"
                        placeholder="Search inventory..."
                        type="text"
                    />
                </div>

                <!-- Items Table -->
                <div class="bg-surface-container-high rounded-xl overflow-hidden">
                    <table class="w-full text-left font-body">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(68, 73, 51, 0.1);">
                                <th class="py-4 px-6 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Product</th>
                                <th class="py-4 px-6 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest">Status</th>
                                <th class="py-4 px-6 text-[10px] font-black font-headline text-zinc-500 uppercase tracking-widest text-end">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in items" :key="item.name" class="hover:bg-surface-container-highest/30 transition-colors cursor-pointer" style="border-bottom: 1px solid rgba(68, 73, 51, 0.05);">
                                <td class="py-5 px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center">
                                            <ShoppingCart class="h-5 w-5 text-zinc-500" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-white text-sm">{{ item.name }}</p>
                                            <p class="text-xs text-zinc-500">{{ item.variant }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <span v-if="item.badge" class="px-2 py-1 rounded text-[9px] font-black font-headline uppercase tracking-wider" :class="item.badgeBg">
                                        {{ item.badge }}
                                    </span>
                                    <span v-else class="text-xs text-zinc-400">{{ item.stock }} units</span>
                                </td>
                                <td class="py-5 px-6 text-end">
                                    <span class="text-lg font-bold text-white">{{ item.price }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Sidebar: Recent Sales + Quick Restock -->
            <div class="space-y-6">
                <!-- Recent Sales -->
                <div class="bg-surface-container-high rounded-xl p-6">
                    <h4 class="text-sm font-black font-headline text-white uppercase tracking-tight mb-4">Recent Sales</h4>
                    <div class="space-y-4">
                        <div v-for="sale in recentSales" :key="sale.buyer" class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-xs font-bold text-white">
                                {{ sale.buyer.split(' ').map(n => n[0]).join('') }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-white font-medium truncate">{{ sale.buyer }}</p>
                                <p class="text-[10px] text-zinc-500">{{ sale.item }}</p>
                            </div>
                            <span class="text-[10px] text-zinc-600 font-bold uppercase whitespace-nowrap">{{ sale.time }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Restock -->
                <div class="bg-primary-fixed rounded-xl p-6">
                    <h4 class="text-sm font-black font-headline text-on-primary-fixed uppercase tracking-tight mb-4">Quick Restock</h4>
                    <div class="space-y-3">
                        <div v-for="item in quickRestock" :key="item.name" class="flex items-center justify-between">
                            <span class="text-sm text-on-primary-fixed/80">{{ item.name }}</span>
                            <span class="text-sm font-bold text-on-primary-fixed">{{ item.qty }}</span>
                        </div>
                    </div>
                    <button class="w-full mt-4 bg-on-primary-fixed text-primary-fixed py-3 rounded-lg font-headline font-black uppercase text-[10px] tracking-widest hover:bg-on-primary-fixed/90 transition-colors">
                        Confirm Purchases
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
