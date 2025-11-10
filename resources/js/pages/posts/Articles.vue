<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import postsRoutes from '@/routes/posts';
import type { BreadcrumbItem } from '@/types';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { History, MoreHorizontal, PenSquare, Pencil, Star, Trash2 } from 'lucide-vue-next';

interface Taxonomy {
    id: number;
    name: string;
    slug: string;
}

interface PostResource {
    id: number;
    title: string;
    slug: string | null;
    excerpt: string | null;
    status: 'draft' | 'scheduled' | 'published' | 'archived';
    is_featured: boolean;
    read_time_minutes: number | null;
    published_at: string | null;
    scheduled_for: string | null;
    categories: Taxonomy[];
    keywords: Taxonomy[];
    author?: {
        id: number;
        name: string;
    } | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Pagination<T> {
    data: T[];
    links: PaginationLink[];
}

interface ActivityLogPayload {
    [key: string]: unknown;
}

interface ActivityLog {
    id: number;
    action: string;
    payload: ActivityLogPayload | null;
    created_at: string | null;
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

interface Props {
    filters: {
        status: string | null;
        search: string | null;
    };
    posts: Pagination<PostResource>;
    metrics: Record<string, number>;
    upcoming: Array<{ id: number; title: string; scheduled_for: string | null }>;
    categories: Taxonomy[];
    keywords: Taxonomy[];
    activity: ActivityLog[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Post', href: postsRoutes.articles.index().url },
    { title: 'Article' , href: '#' },
];

const statusStyles: Record<
    PostResource['status'],
    { label: string; variant: 'default' | 'secondary' | 'destructive' | 'outline' }
> = {
    draft: { label: 'Draft', variant: 'secondary' },
    scheduled: { label: 'Scheduled', variant: 'outline' },
    published: { label: 'Published', variant: 'default' },
    archived: { label: 'Archived', variant: 'destructive' },
};

const hasArticles = computed(() => props.posts.data.length > 0);
const paginationLinks = computed(() => props.posts.links ?? []);
const hasActivity = computed(() => props.activity.length > 0);

function formatDateTime(value: string | null): string {
    if (!value) return '-';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(date);
}

function publicationStatus(post: Pick<PostResource, 'published_at' | 'scheduled_for' | 'status'>): string {
    if (post.published_at) {
        return `Published · ${formatDateTime(post.published_at)}`;
    }

    if (post.status === 'scheduled' && post.scheduled_for) {
        return `Scheduled · ${formatDateTime(post.scheduled_for)}`;
    }

    return 'Belum diterbitkan';
}

const activityLabels: Record<string, string> = {
    created: 'Artikel dibuat',
    published: 'Artikel dipublikasikan',
    scheduled: 'Artikel dijadwalkan',
};

function payloadString(payload: ActivityLogPayload | null, key: string): string | null {
    if (!payload) return null;

    const value = payload[key];

    return typeof value === 'string' ? value : null;
}

function activityDetail(log: ActivityLog): string | null {
    if (log.action === 'created') {
        const status = payloadString(log.payload, 'status');
        return status ? `Status awal: ${status}` : null;
    }

    if (log.action === 'published') {
        const publishedAt = payloadString(log.payload, 'published_at');
        return publishedAt ? `Terbit ${formatDateTime(publishedAt)}` : null;
    }

    if (log.action === 'scheduled') {
        const scheduledFor = payloadString(log.payload, 'scheduled_for');
        return scheduledFor ? `Dijadwalkan ${formatDateTime(scheduledFor)}` : null;
    }

    return null;
}

function editArticle(article: PostResource) {
    router.visit(postsRoutes.articles.create().url, {
        data: { article: article.id },
        preserveState: true,
    });
}

function deleteArticle(article: PostResource) {
    if (!confirm(`Hapus artikel "${article.title}"?`)) {
        return;
    }

    router.delete(postsRoutes.articles.destroy(article.id).url, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Post · Article" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-6xl px-6 py-12 md:px-10">
            <header class="flex flex-col gap-4 border-b border-border/60 pb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <h1 class="text-3xl font-semibold tracking-tight text-foreground md:text-4xl">
                        Artikel
                    </h1>
                    <p class="text-sm text-muted-foreground">
                        Kelola artikel yang sudah dibuat dan lihat status publikasinya dalam tampilan tabel yang ringkas.
                    </p>
                </div>
                <Link :href="postsRoutes.articles.create().url">
                    <Button class="flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold uppercase tracking-wider">
                        <PenSquare class="size-4" />
                        Add Article
                    </Button>
                </Link>
            </header>

            <div
                v-if="hasArticles"
                class="mt-8 overflow-hidden rounded-3xl border border-border/60 bg-white shadow-sm"
            >
                <table class="min-w-full divide-y divide-border/80 text-left">
                    <thead class="bg-muted/40 text-xs font-semibold uppercase tracking-[0.28em] text-muted-foreground">
                        <tr>
                            <th scope="col" class="px-6 py-4">Judul</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4">Kategori</th>
                            <th scope="col" class="px-6 py-4">Keyword</th>
                            <th scope="col" class="px-6 py-4">Publikasi</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/60 text-sm">
                        <tr
                            v-for="article in props.posts.data"
                            :key="article.id"
                            class="transition-colors hover:bg-muted/40"
                        >
                            <td class="px-6 py-5">
                                <div class="flex flex-col gap-1">
                                    <span class="font-medium text-foreground">
                                        {{ article.title }}
                                    </span>
                                    <span class="text-xs font-medium text-muted-foreground">
                                        {{ article.slug || 'Slug otomatis' }}
                                    </span>
                                    <span
                                        v-if="article.excerpt"
                                        class="line-clamp-2 text-xs text-muted-foreground"
                                    >
                                        {{ article.excerpt }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <Badge :variant="statusStyles[article.status].variant">
                                        {{ statusStyles[article.status].label }}
                                    </Badge>
                                    <Badge
                                        v-if="article.is_featured"
                                        variant="outline"
                                        class="gap-1 text-amber-600"
                                    >
                                        <Star class="size-3.5" />
                                        Featured
                                    </Badge>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap gap-1.5">
                                    <Badge
                                        v-for="category in article.categories"
                                        :key="category.id"
                                        variant="outline"
                                        class="text-xs font-medium"
                                    >
                                        {{ category.name }}
                                    </Badge>
                                    <span
                                        v-if="!article.categories.length"
                                        class="text-xs text-muted-foreground"
                                    >
                                        -
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap gap-1.5">
                                    <Badge
                                        v-for="keyword in article.keywords"
                                        :key="keyword.id"
                                        variant="secondary"
                                        class="text-xs font-medium"
                                    >
                                        {{ keyword.name }}
                                    </Badge>
                                    <span
                                        v-if="!article.keywords.length"
                                        class="text-xs text-muted-foreground"
                                    >
                                        -
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm text-muted-foreground">
                                {{ publicationStatus(article) }}
                                <div
                                    v-if="article.read_time_minutes"
                                    class="text-xs text-muted-foreground/80"
                                >
                                    {{ article.read_time_minutes }} menit baca
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex justify-end">
                                    <DropdownMenu>
                                        <DropdownMenuTrigger as-child>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                class="rounded-full text-muted-foreground hover:text-foreground"
                                            >
                                                <MoreHorizontal class="size-4" />
                                                <span class="sr-only">Aksi artikel</span>
                                            </Button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent
                                            class="w-48 rounded-xl"
                                            align="end"
                                            :side-offset="6"
                                        >
                                            <DropdownMenuItem
                                                class="gap-2"
                                                @select.prevent="editArticle(article)"
                                            >
                                                <Pencil class="size-3.5" />
                                                Edit
                                            </DropdownMenuItem>
                                            <DropdownMenuSeparator />
                                            <DropdownMenuItem
                                                class="gap-2 text-destructive focus:text-destructive"
                                                @select.prevent="deleteArticle(article)"
                                            >
                                                <Trash2 class="size-3.5" />
                                                Hapus
                                            </DropdownMenuItem>
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </div>
                            </td>
                        </tr>
                        <tr class="bg-muted/20 text-sm text-muted-foreground">
                            <td class="px-6 py-5">
                                <div class="flex flex-col gap-1">
                                    <span class="font-medium text-foreground">
                                        Contoh Artikel Demo
                                    </span>
                                    <span class="text-xs font-medium text-muted-foreground">
                                        contoh-artikel-demo
                                    </span>
                                    <span class="line-clamp-2 text-xs text-muted-foreground">
                                        Baris dummy untuk mencontohkan tampilan artikel pada tabel.
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <Badge variant="outline">
                                        Dummy
                                    </Badge>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap gap-1.5">
                                    <Badge variant="outline" class="text-xs font-medium">
                                        Demo Category
                                    </Badge>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap gap-1.5">
                                    <Badge variant="secondary" class="text-xs font-medium">
                                        Demo Keyword
                                    </Badge>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                Contoh publikasi · -
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-2">
                                    <Button size="sm" variant="outline" disabled>
                                        Edit
                                    </Button>
                                    <Button size="sm" variant="ghost" disabled>
                                        Hapus
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-else
                class="mt-10 rounded-3xl border border-dashed border-border/60 bg-white px-10 py-16 text-center shadow-sm"
            >
                <div class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                    <PenSquare class="size-7" />
                </div>
                <h2 class="mt-6 text-2xl font-semibold tracking-tight text-foreground">
                    Belum ada artikel
                </h2>
                <p class="mt-2 text-sm text-muted-foreground">
                    Mulai dokumentasikan ide dan tulisan Anda. Artikel yang dibuat akan muncul di sini dalam format tabel.
                </p>
                <div class="mt-6 flex justify-center">
                    <Link :href="postsRoutes.articles.create().url">
                        <Button class="flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold uppercase tracking-wider">
                            <PenSquare class="size-4" />
                            Add Article
                        </Button>
                    </Link>
                </div>
            </div>

            <section class="mt-12">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                        <History class="size-5" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-foreground">
                            Aktivitas Terbaru
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Rekam jejak perubahan artikel oleh tim.
                        </p>
                    </div>
                </div>

                <div
                    v-if="hasActivity"
                    class="overflow-hidden rounded-3xl border border-border/60 bg-white shadow-sm"
                >
                    <ul class="divide-y divide-border/60">
                        <li
                            v-for="log in props.activity"
                            :key="log.id"
                            class="px-6 py-4"
                        >
                            <div class="flex flex-col gap-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <Badge variant="outline" class="text-xs font-semibold uppercase tracking-widest">
                                            {{ activityLabels[log.action] ?? log.action }}
                                        </Badge>
                                        <span class="text-sm font-medium text-foreground">
                                            {{ log.post?.title ?? 'Post tidak tersedia' }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-muted-foreground">
                                        {{ formatDateTime(log.created_at) }}
                                    </span>
                                </div>
                                <p class="text-xs text-muted-foreground">
                                    Oleh {{ log.actor?.name ?? 'Sistem' }}
                                </p>
                                <p
                                    v-if="activityDetail(log)"
                                    class="text-xs text-muted-foreground/80"
                                >
                                    {{ activityDetail(log) }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div
                    v-else
                    class="rounded-3xl border border-dashed border-border/60 bg-white px-8 py-10 text-center shadow-sm"
                >
                    <p class="text-sm text-muted-foreground">
                        Belum ada aktivitas tercatat.
                    </p>
                </div>
            </section>

            <nav
                v-if="paginationLinks.length > 1"
                class="mt-8 flex justify-center"
                aria-label="Navigasi halaman artikel"
            >
                <ul class="flex items-center gap-2 text-sm">
                    <li
                        v-for="link in paginationLinks"
                        :key="link.label"
                    >
                        <component
                            :is="link.url ? Link : 'span'"
                            :href="link.url ?? undefined"
                            v-html="link.label"
                            class="inline-flex min-w-9 items-center justify-center rounded-lg border border-border/60 px-3 py-1.5 transition-colors"
                            :class="[
                                link.active
                                    ? 'bg-primary text-primary-foreground border-primary'
                                    : link.url
                                        ? 'bg-white text-foreground hover:bg-muted/60'
                                        : 'cursor-not-allowed text-muted-foreground bg-muted/40',
                            ]"
                        />
                    </li>
                </ul>
            </nav>
        </div>
    </AppLayout>
</template>
