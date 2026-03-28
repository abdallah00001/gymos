<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps<{
    module: string;
    icon?: string;
}>();
</script>

<template>
    <Head :title="module" />

    <div class="flex flex-col items-center justify-center py-20">
        <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-primary-fixed/10 mb-6">
            <span class="text-4xl">{{ icon ?? '🏗️' }}</span>
        </div>
        <h1 class="text-3xl font-black font-headline text-white uppercase tracking-tighter mb-2">
            {{ module }}
        </h1>
        <p class="text-sm text-zinc-500 font-body text-center max-w-md">
            This module is under development and will be available soon.
        </p>
        <div class="mt-6 px-4 py-2 rounded bg-surface-container-highest text-[10px] font-black font-headline text-zinc-400 uppercase tracking-widest">
            Coming Soon
        </div>
    </div>
</template>
