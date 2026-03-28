<script setup lang="ts">
import { useLocale } from '@/Composables/useLocale';
import { Globe } from 'lucide-vue-next';

const { locale, switchLocale } = useLocale();
</script>

<template>
    <div class="min-h-screen bg-surface flex flex-col items-center justify-center p-4 relative overflow-hidden">
        <!-- Background watermark -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none opacity-[0.03]">
            <span class="text-[20rem] font-black font-headline text-white uppercase tracking-tighter leading-none">
                KINETIC
            </span>
        </div>

        <!-- Language toggle -->
        <div class="absolute top-6 end-6 z-10">
            <button
                class="flex items-center gap-2 text-zinc-400 hover:text-primary-fixed transition-colors font-headline text-sm font-semibold uppercase tracking-wider"
                @click="switchLocale(locale === 'en' ? 'ar' : 'en')"
            >
                <Globe class="h-4 w-4" />
                <span>{{ locale === 'en' ? 'عربي' : 'EN' }}</span>
            </button>
        </div>

        <!-- Content -->
        <div class="w-full max-w-md relative z-10">
            <!-- Brand -->
            <div class="text-center mb-10">
                <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-primary-fixed mb-4">
                    <span class="text-on-primary-fixed font-headline font-black text-2xl">G</span>
                </div>
                <h1 class="text-2xl font-black font-headline text-primary-fixed uppercase tracking-wider">
                    GymOS
                </h1>
                <p class="text-[10px] text-zinc-500 font-headline font-bold uppercase tracking-[0.3em] mt-1">
                    Performance Hub
                </p>
            </div>

            <slot />
        </div>

        <!-- Footer -->
        <div class="absolute bottom-6 text-center">
            <p class="text-[10px] text-zinc-600 font-headline uppercase tracking-widest">
                &copy; {{ new Date().getFullYear() }} GymOS. All rights reserved.
            </p>
        </div>
    </div>
</template>
