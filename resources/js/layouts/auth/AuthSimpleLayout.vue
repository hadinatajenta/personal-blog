<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes/blog';
import { Link } from '@inertiajs/vue3';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative flex min-h-svh flex-col justify-center overflow-hidden bg-neutral-950 text-foreground"
    >
        <div
            class="pointer-events-none absolute inset-0 opacity-70 [background:radial-gradient(circle_at_20%_20%,rgba(56,189,248,0.25),transparent_45%),radial-gradient(circle_at_80%_10%,rgba(165,180,252,0.2),transparent_45%),radial-gradient(circle_at_50%_80%,rgba(139,92,246,0.25),transparent_45%)]"
        />
        <div class="relative mx-auto w-full max-w-5xl px-6 py-12 md:px-10">
            <div
                class="grid gap-10 rounded-3xl border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-lg md:grid-cols-[1fr_0.9fr] md:p-12"
            >
                <div class="flex flex-col justify-between gap-12">
                    <div class="space-y-8">
                        <Link
                            :href="home()"
                            class="inline-flex items-center gap-3 text-lg font-semibold tracking-tight text-white transition hover:opacity-80"
                        >
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 shadow-inner"
                            >
                                <AppLogoIcon
                                    class="size-7 text-white"
                                />
                            </div>
                            PersonalBlog<span class="text-sky-300">.tech</span>
                        </Link>
                        <div class="space-y-4 text-white">
                            <p class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.32em] text-white/60">
                                Tech narratives • AI native • DX tooling
                            </p>
                            <h1 class="text-3xl font-semibold leading-tight md:text-4xl">
                                {{ title || 'Log in to continue shipping ideas' }}
                            </h1>
                            <p class="max-w-md text-sm text-white/70 md:text-base">
                                {{ description || 'Masuk untuk mengelola artikel, kategori, dan eksperimen keyword Anda. Akses dashboard untuk menyalakan growth playbook.' }}
                            </p>
                        </div>
                    </div>
                    <div
                        class="hidden gap-6 rounded-2xl border border-white/10 bg-black/40 p-6 text-sm text-white/70 md:flex"
                    >
                        <div class="space-y-1">
                            <p class="text-xs uppercase tracking-widest text-white/50">
                                Highlights
                            </p>
                            <p class="font-medium text-white">
                                Ship articles dengan pipeline editorial yang rapi, monitor performa SEO, dan kolaborasi dengan tim.
                            </p>
                        </div>
                    </div>
                </div>
                <div
                    class="flex items-center justify-center rounded-2xl border border-white/10 bg-black/60 p-6 shadow-[0_20px_45px_rgba(15,23,42,0.35)] md:p-8"
                >
                    <div class="w-full max-w-sm space-y-6">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
