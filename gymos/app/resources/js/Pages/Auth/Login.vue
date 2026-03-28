<script setup lang="ts">
import { useForm, Head } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AuthLayout from '@/Layouts/AuthLayout.vue';

defineOptions({ layout: AuthLayout });

const { t } = useI18n();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head :title="t('auth.login')" />

    <div class="bg-surface-container-low rounded-2xl p-8">
        <h2 class="text-xl font-black font-headline text-white uppercase tracking-tight mb-1">
            {{ t('auth.login_title') }}
        </h2>
        <p class="text-xs text-zinc-500 font-headline uppercase tracking-widest mb-8">
            {{ t('auth.login_subtitle') }}
        </p>

        <form @submit.prevent="submit" class="space-y-6">
            <!-- Email -->
            <div>
                <label for="email" class="block text-[10px] font-black font-headline text-zinc-400 uppercase tracking-[0.2em] mb-2">
                    {{ t('auth.email') }}
                </label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full bg-surface-container-highest border-none rounded-lg py-3 px-4 text-sm text-on-surface placeholder:text-zinc-500 focus:ring-1 focus:ring-primary-fixed transition-all font-body"
                    :class="{ 'ring-1 ring-error': form.errors.email }"
                />
                <p v-if="form.errors.email" class="mt-2 text-xs text-error font-medium">
                    {{ form.errors.email }}
                </p>
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="password" class="block text-[10px] font-black font-headline text-zinc-400 uppercase tracking-[0.2em]">
                        {{ t('auth.password') }}
                    </label>
                    <a href="#" class="text-xs text-primary-fixed hover:text-primary-fixed-dim font-headline font-bold uppercase tracking-wider transition-colors">
                        {{ t('auth.forgot_password') }}
                    </a>
                </div>
                <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full bg-surface-container-highest border-none rounded-lg py-3 px-4 text-sm text-on-surface placeholder:text-zinc-500 focus:ring-1 focus:ring-primary-fixed transition-all font-body"
                    :class="{ 'ring-1 ring-error': form.errors.password }"
                />
                <p v-if="form.errors.password" class="mt-2 text-xs text-error font-medium">
                    {{ form.errors.password }}
                </p>
            </div>

            <!-- Remember me -->
            <div class="flex items-center gap-3">
                <input
                    id="remember"
                    v-model="form.remember"
                    type="checkbox"
                    class="h-4 w-4 rounded bg-surface-container-highest border-none text-primary-fixed focus:ring-primary-fixed focus:ring-offset-0"
                />
                <label for="remember" class="text-sm text-zinc-400 font-body">
                    {{ t('auth.remember_me') }}
                </label>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="form.processing"
                class="kinetic-gradient-cta w-full py-4 rounded-lg font-headline font-black uppercase text-on-primary-fixed text-xs tracking-widest shadow-lg shadow-primary-fixed/20 active:scale-[0.98] transition-transform disabled:opacity-50 disabled:cursor-not-allowed"
            >
                <span v-if="form.processing">{{ t('common.loading') }}</span>
                <span v-else>{{ t('auth.login') }}</span>
            </button>
        </form>
    </div>
</template>
