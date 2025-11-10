<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import { computed } from 'vue';
import { History } from 'lucide-vue-next';
import { Badge } from '@/components/ui/badge';

interface ActivityLogPayload {
    [key: string]: unknown;
}

interface ActivityLog {
    id: number;
    action: string;
    created_at: string | null;
    payload: ActivityLogPayload | null;
    post: {
        id: number;
        title: string;
        slug: string;
    } | null;
    actor: {
        id: number;
        name: string;
    } | null;
}

const props = withDefaults(
    defineProps<{
        logs?: ActivityLog[];
    }>(),
    {
        logs: () => [],
    },
);

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Logs', href: '#' },
];

const hasLogs = computed(() => props.logs.length > 0);

const actionLabels: Record<string, string> = {
    created: 'Dibuat',
    updated: 'Diperbarui',
    deleted: 'Dihapus',
    restored: 'Dipulihkan',
    published: 'Dipublikasikan',
    scheduled: 'Dijadwalkan',
};

const actionVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    created: 'default',
    updated: 'secondary',
    deleted: 'destructive',
    restored: 'outline',
    published: 'default',
    scheduled: 'outline',
};

function formatDateTime(value: string | null): string {
    if (!value) return '-';

    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(date);
}

function detailText(log: ActivityLog): string | null {
    if (!log.payload) return null;

    if (log.action === 'updated' && typeof log.payload['changes'] === 'string') {
        return `Perubahan: ${log.payload['changes']}`;
    }

    if (log.action === 'scheduled' && typeof log.payload['scheduled_for'] === 'string') {
        return `Jadwal: ${formatDateTime(log.payload['scheduled_for'])}`;
    }

    if (log.action === 'published' && typeof log.payload['published_at'] === 'string') {
        return `Publikasi: ${formatDateTime(log.payload['published_at'])}`;
    }

    if (log.action === 'deleted' && typeof log.payload['reason'] === 'string') {
        return `Alasan: ${log.payload['reason']}`;
    }

    return null;
}
</script>

<template>
    <Head title="Dashboard · Activity Logs" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-6xl px-6 py-12 md:px-10">
            <header
                class="flex flex-col gap-4 rounded-3xl border border-border/60 bg-white px-6 py-8 shadow-sm md:flex-row md:items-center md:justify-between"
            >
                <div class="flex items-start gap-4">
                    <div class="flex size-14 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                        <History class="size-6" />
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-muted-foreground">
                            Rekam Aktivitas
                        </p>
                        <h1 class="text-3xl font-semibold tracking-tight text-foreground md:text-4xl">
                            Log Aktivitas Sistem
                        </h1>
                        <p class="max-w-2xl text-sm text-muted-foreground">
                            Setiap aksi tercatat otomatis untuk menjaga akuntabilitas dan bukti perubahan konten.
                            Catatan tidak dapat dimodifikasi sehingga timeline dapat diaudit dengan percaya diri.
                        </p>
                    </div>
                </div>
            </header>

            <section class="mt-10">
                <div
                    v-if="hasLogs"
                    class="overflow-hidden rounded-3xl border border-border/60 bg-white shadow-sm"
                >
                    <table class="min-w-full divide-y divide-border/80 text-left">
                        <thead class="bg-muted/60 text-xs font-semibold uppercase tracking-[0.24em] text-muted-foreground">
                            <tr>
                                <th scope="col" class="px-6 py-4">Waktu</th>
                                <th scope="col" class="px-6 py-4">Aktor</th>
                                <th scope="col" class="px-6 py-4">Aksi</th>
                                <th scope="col" class="px-6 py-4">Entitas</th>
                                <th scope="col" class="px-6 py-4">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/80 text-sm">
                            <tr
                                v-for="log in props.logs"
                                :key="log.id"
                                class="transition-colors hover:bg-muted/40"
                            >
                                <td class="px-6 py-4">
                                    <p class="font-medium text-foreground">
                                        {{ formatDateTime(log.created_at) }}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        ID Log: {{ log.id }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-foreground">
                                        {{ log.actor?.name ?? 'Sistem' }}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        {{ log.actor ? `#${log.actor.id}` : 'Automasi' }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <Badge
                                        :variant="actionVariants[log.action] ?? 'outline'"
                                        class="uppercase tracking-[0.2em]"
                                    >
                                        {{ actionLabels[log.action] ?? log.action }}
                                    </Badge>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-foreground">
                                        {{ log.post?.title ?? 'Entitas tidak tersedia' }}
                                    </p>
                                    <p
                                        v-if="log.post?.slug"
                                        class="text-xs text-muted-foreground"
                                    >
                                        {{ log.post.slug }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <p
                                        v-if="detailText(log)"
                                        class="text-sm text-muted-foreground"
                                    >
                                        {{ detailText(log) }}
                                    </p>
                                    <p
                                        v-else
                                        class="text-sm text-muted-foreground"
                                    >
                                        Tidak ada detail tambahan.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    v-else
                    class="rounded-3xl border border-dashed border-border/60 bg-white px-8 py-12 text-center shadow-sm"
                >
                    <p class="text-sm text-muted-foreground">
                        Belum ada log aktivitas yang tercatat.
                    </p>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
