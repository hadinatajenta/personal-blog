<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import type { BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import {
    BarChart,
    CheckCircle2,
    Gauge,
    Layers,
    Link as LinkIcon,
    Mic,
    Search,
    Share2,
    Sparkles,
    TrendingUp,
} from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Post', href: '/posts/articles' },
    { title: 'SEO' },
];

const optimizationIdeas = [
    {
        title: 'Content Refresh Pipeline',
        description:
            'Jadwalkan audit konten lama dan beri prioritas pada artikel dengan CTR turun tetapi impressions tinggi.',
        impact: 'High impact',
    },
    {
        title: 'Programmatic Landing Pages',
        description:
            'Generate halaman tematik otomatis dari kombinasi kategori + keyword untuk menjangkau long-tail search.',
        impact: 'Experimental',
    },
    {
        title: 'Knowledge Panel Optimization',
        description:
            'Kumpulkan FAQ dan snippet berbasis skema agar lebih sering muncul di People Also Ask.',
        impact: 'Medium impact',
    },
];

const recommendedFeatures = [
    {
        icon: Search,
        title: 'Schema Builder',
        description:
            'Editor visual untuk menyusun structured data (Article, FAQ, HowTo) lalu injeksikan langsung ke halaman.',
    },
    {
        icon: BarChart,
        title: 'SERP Pulse Board',
        description:
            'Dashboard memantau ranking harian, CTR, dan share of voice berdasarkan kategori konten.',
    },
    {
        icon: Mic,
        title: 'AI Meta Assistant',
        description:
            'Generasi otomatis meta title/description berbeda per kanal distribusi dengan A/B test bawaan.',
    },
    {
        icon: Share2,
        title: 'Content Repurpose Kit',
        description:
            'Buat snippet sosial, newsletter highlight, dan thread LinkedIn dari satu artikel unggulan.',
    },
    {
        icon: LinkIcon,
        title: 'Backlink Outreach Manager',
        description:
            'Kelola daftar publisher, status pitch, dan anchor text yang ingin dioptimasi.',
    },
    {
        icon: Gauge,
        title: 'Core Web Vitals Monitor',
        description:
            'Pantau LCP, CLS, INP dari artikel populer dan beri rekomendasi perbaikan frontend.',
    },
];
</script>

<template>
    <Head title="Post · SEO" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-8 px-6 py-10 md:px-10"
        >
            <header
                class="flex flex-col gap-6 rounded-2xl border border-sidebar-border/70 bg-sidebar p-6 shadow-sm md:flex-row md:items-center md:justify-between"
            >
                <div class="space-y-2">
                    <span
                        class="text-xs font-semibold uppercase tracking-[0.32em] text-muted-foreground"
                    >
                        Growth Strategy
                    </span>
                    <h1 class="text-3xl font-semibold tracking-tight">
                        SEO Playbook
                    </h1>
                    <p class="max-w-xl text-sm text-muted-foreground">
                        Mantapkan fondasi teknis dan konten untuk mengerek
                        organic views. Gunakan rekomendasi berikut sebagai
                        starting point sebelum mengeksekusi campaign.
                    </p>
                </div>
                <div class="flex flex-col gap-3 md:flex-row md:items-center">
                    <Button class="justify-center md:w-auto" size="sm">
                        <Sparkles class="size-4" />
                        Generate quick wins
                    </Button>
                    <Button variant="outline" class="md:w-auto" size="sm">
                        <TrendingUp class="size-4" />
                        Lihat laporan SEO
                    </Button>
                </div>
            </header>

            <section class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <Card class="border border-sidebar-border/70 shadow-sm">
                    <CardHeader>
                        <CardTitle class="text-lg">
                            Roadmap peningkatan views
                        </CardTitle>
                        <CardDescription>
                            Fokuskan effort pada eksperimen dengan leverage
                            tinggi dan siklus evaluasi mingguan.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-3">
                            <label class="text-sm font-medium text-foreground">
                                Target kuartal ini
                            </label>
                            <Input
                                placeholder="mis. Tingkatkan organic views +30% dari kategori Platform Engineering"
                            />
                        </div>
                        <div class="grid gap-3">
                            <label class="text-sm font-medium text-foreground">
                                Prioritas eksperimen
                            </label>
                            <div class="space-y-3">
                                <div
                                    v-for="idea in optimizationIdeas"
                                    :key="idea.title"
                                    class="rounded-xl border border-sidebar-border/70 bg-background/80 p-4 shadow-sm"
                                >
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-foreground">
                                            {{ idea.title }}
                                        </p>
                                        <Badge variant="secondary">
                                            {{ idea.impact }}
                                        </Badge>
                                    </div>
                                    <p class="mt-2 text-sm text-muted-foreground">
                                        {{ idea.description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card
                    class="border border-dashed border-sidebar-border/60 bg-sidebar/60 shadow-sm"
                >
                    <CardHeader>
                        <CardTitle class="text-lg">
                            Health check teknis
                        </CardTitle>
                        <CardDescription>
                            Pastikan pondasi teknis tetap stabil sebelum
                            menjalankan growth experiments.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4 text-sm text-muted-foreground">
                        <div class="flex items-start gap-3 rounded-xl border border-sidebar-border/60 bg-background/80 p-4">
                            <CheckCircle2 class="mt-0.5 size-5 text-emerald-500" />
                            <div class="space-y-1">
                                <p class="font-medium text-foreground">
                                    Indexability & crawl budget
                                </p>
                                <p>
                                    Monitor sitemap, status code, dan canonical
                                    agar Googlebot memprioritaskan konten baru.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-sidebar-border/60 bg-background/80 p-4">
                            <Layers class="mt-0.5 size-5 text-sky-500" />
                            <div class="space-y-1">
                                <p class="font-medium text-foreground">
                                    Structured data coverage
                                </p>
                                <p>
                                    Pasang schema Article, FAQ, dan Breadcrumb
                                    untuk mendapatkan rich result.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-sidebar-border/60 bg-background/80 p-4">
                            <Gauge class="mt-0.5 size-5 text-amber-500" />
                            <div class="space-y-1">
                                <p class="font-medium text-foreground">
                                    Core Web Vitals
                                </p>
                                <p>
                                    Prioritaskan perbaikan LCP & INP pada artikel
                                    dengan trafik tertinggi untuk mengurangi bounce.
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </section>

            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight">
                            Fitur rekomendasi untuk boost views
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Rancang modul frontend & operasional yang mendukung
                            pertumbuhan organik secara konsisten.
                        </p>
                    </div>
                    <Button variant="ghost" size="sm" class="hidden md:flex">
                        Simpan sebagai backlog
                    </Button>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <Card
                        v-for="feature in recommendedFeatures"
                        :key="feature.title"
                        class="border border-sidebar-border/70 shadow-sm transition hover:border-primary/40 hover:shadow-lg"
                    >
                        <CardHeader class="flex flex-row items-start gap-3">
                            <div class="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                <component :is="feature.icon" class="size-4" />
                            </div>
                            <div>
                                <CardTitle class="text-base">
                                    {{ feature.title }}
                                </CardTitle>
                                <CardDescription>
                                    {{ feature.description }}
                                </CardDescription>
                            </div>
                        </CardHeader>
                    </Card>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
