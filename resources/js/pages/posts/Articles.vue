<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import postsRoutes from '@/routes/posts';
import blogRoutes from '@/routes/blog';
import type { BreadcrumbItem } from '@/types';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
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
import InputError from '@/components/InputError.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import {
    CalendarRange,
    Clock,
    Filter,
    LoaderCircle,
    MoreHorizontal,
    Pencil,
    Plus,
    Search,
    Sparkles,
    Star,
    Trash2,
} from 'lucide-vue-next';

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Keyword {
    id: number;
    name: string;
    slug: string;
}

interface PostResource {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    status: 'draft' | 'scheduled' | 'published' | 'archived';
    is_featured: boolean;
    read_time_minutes: number | null;
    published_at: string | null;
    scheduled_for: string | null;
    categories: Category[];
    keywords: Keyword[];
    author?: {
        id: number;
        name: string;
    } | null;
}

interface Pagination<T> {
    data: T[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
}

interface Props {
    filters: {
        status: string | null;
        search: string | null;
    };
    posts: Pagination<PostResource>;
    metrics: Record<string, number>;
    upcoming: Array<{ id: number; title: string; scheduled_for: string | null }>;
    categories: Category[];
    keywords: Keyword[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Post', href: postsRoutes.articles.index().url },
    { title: 'Article' },
];

const statusFilters = [
    { label: 'Semua', value: null },
    { label: 'Draft', value: 'draft' },
    { label: 'Terjadwal', value: 'scheduled' },
    { label: 'Published', value: 'published' },
    { label: 'Archived', value: 'archived' },
];

const createForm = useForm({
    title: '',
    excerpt: '',
    status: 'draft',
    read_time_minutes: null as number | null,
    category_ids: [] as number[],
    keyword_ids: [] as number[],
});

const searchTerm = ref(props.filters.search ?? '');
const selectedStatus = ref<string | null>(props.filters.status);

const editingPostId = ref<number | null>(null);
const editForm = useForm({
    title: '',
    excerpt: '',
    status: 'draft' as PostResource['status'],
    read_time_minutes: null as number | null,
    category_ids: [] as number[],
    keyword_ids: [] as number[],
});

const statusBadgeVariant = computed(() => ({
    draft: 'outline',
    scheduled: 'secondary',
    published: 'default',
    archived: 'outline',
}));

function submitCreate() {
    createForm.post(postsRoutes.articles.store().url, {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset();
        },
    });
}

function openEditor(post: PostResource) {
    editingPostId.value = post.id;
    editForm.reset({
        title: post.title,
        excerpt: post.excerpt ?? '',
        status: post.status,
        read_time_minutes: post.read_time_minutes,
        category_ids: post.categories.map((cat) => cat.id),
        keyword_ids: post.keywords.map((kw) => kw.id),
    });
}

function submitEdit(id: number) {
    editForm.put(postsRoutes.articles.update(id).url, {
        preserveScroll: true,
        onSuccess: () => {
            editingPostId.value = null;
        },
    });
}

function deletePost(id: number) {
    if (!confirm('Hapus artikel ini?')) return;
    router.delete(postsRoutes.articles.destroy(id).url, {
        preserveScroll: true,
    });
}

function toggleFeatured(id: number) {
    router.post(postsRoutes.articles.toggleFeatured(id).url, {}, {
        preserveScroll: true,
        preserveState: true,
    });
}

function applyStatus(value: string | null) {
    selectedStatus.value = value;
    router.get(
        postsRoutes.articles.index.url({
            query: {
                status: value ?? undefined,
                search: searchTerm.value || undefined,
            },
        }),
        undefined,
        { preserveState: true, preserveScroll: true },
    );
}

function applySearch() {
    router.get(
        postsRoutes.articles.index.url({
            query: {
                status: selectedStatus.value ?? undefined,
                search: searchTerm.value || undefined,
            },
        }),
        undefined,
        { preserveState: true, preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Post · Article" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-8 px-6 py-10 md:px-10">
            <header
                class="flex flex-col gap-6 rounded-3xl border border-border/60 bg-white p-8 text-foreground shadow-sm"
            >
                <div class="space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-[0.32em] text-muted-foreground">
                        Post management
                    </span>
                    <h1 class="text-3xl font-semibold tracking-tight md:text-4xl">
                        Kurasi artikel berdampak tinggi
                    </h1>
                    <p class="max-w-2xl text-sm text-muted-foreground">
                        Orkestrasikan pipeline editorial—atur status draft, jadwalkan publikasi, dan pilih artikel unggulan yang tampil di beranda publik.
                    </p>
                </div>
                <div class="grid gap-4 lg:grid-cols-[1fr_1fr]">
                    <form
                        @submit.prevent="submitCreate"
                        class="flex flex-col gap-4 rounded-2xl border border-border/60 bg-secondary/40 p-5"
                    >
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-foreground">
                                Create quick draft
                            </p>
                            <Badge variant="secondary" class="bg-sky-100 text-sky-700">
                                Auto-save
                            </Badge>
                        </div>
                        <div class="grid gap-3">
                            <Input
                                v-model="createForm.title"
                                placeholder="Judul artikel"
                                required
                                class="h-11 rounded-xl"
                            />
                            <InputError :message="createForm.errors.title" />
                            <textarea
                                v-model="createForm.excerpt"
                                rows="2"
                                placeholder="Ringkasan singkat untuk preview (opsional)"
                                class="rounded-xl border border-border bg-white px-4 py-3 text-sm text-foreground placeholder:text-muted-foreground focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                            />
                            <InputError :message="createForm.errors.excerpt" />
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-wide text-muted-foreground"
                                    >Status</label
                                >
                                <div class="flex flex-wrap gap-2">
                                    <Button
                                        v-for="option in ['draft', 'scheduled', 'published']"
                                        :key="option"
                                        type="button"
                                        variant="ghost"
                                        size="sm"
                                        class="rounded-full border border-border/60 bg-white text-xs uppercase tracking-widest text-muted-foreground hover:border-sky-400 hover:text-sky-600"
                                        :class="{ 'border-sky-400 text-sky-600 bg-sky-50': createForm.status === option }"
                                        @click="createForm.status = option as any"
                                    >
                                        {{ option }}
                                    </Button>
                                </div>
                            </div>
                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="text-xs font-semibold uppercase tracking-wide text-muted-foreground"
                                        >Kategori</label
                                    >
                                    <div
                                        class="grid max-h-32 gap-2 overflow-y-auto rounded-xl border border-border/60 bg-white p-3"
                                    >
                                        <label
                                            v-for="category in props.categories"
                                            :key="category.id"
                                            class="flex items-center gap-3 text-xs text-muted-foreground"
                                        >
                                            <input
                                                type="checkbox"
                                                class="rounded border-border/60 text-sky-500 focus:ring-sky-400"
                                                :value="category.id"
                                                v-model="createForm.category_ids"
                                            />
                                            {{ category.name }}
                                        </label>
                                    </div>
                                    <InputError :message="createForm.errors.category_ids" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-semibold uppercase tracking-wide text-muted-foreground"
                                        >Keyword</label
                                    >
                                    <div
                                        class="grid max-h-32 gap-2 overflow-y-auto rounded-xl border border-border/60 bg-white p-3"
                                    >
                                        <label
                                            v-for="keyword in props.keywords"
                                            :key="keyword.id"
                                            class="flex items-center gap-3 text-xs text-muted-foreground"
                                        >
                                            <input
                                                type="checkbox"
                                                class="rounded border-border/60 text-sky-500 focus:ring-sky-400"
                                                :value="keyword.id"
                                                v-model="createForm.keyword_ids"
                                            />
                                            {{ keyword.name }}
                                        </label>
                                    </div>
                                    <InputError :message="createForm.errors.keyword_ids" />
                                </div>
                            </div>
                        </div>
                        <Button
                            type="submit"
                            class="inline-flex h-11 items-center justify-center rounded-xl bg-sky-500 text-sm font-semibold text-white transition hover:bg-sky-400"
                            :disabled="createForm.processing"
                        >
                            <LoaderCircle v-if="createForm.processing" class="mr-2 h-4 w-4 animate-spin" />
                            Simpan draft awal
                        </Button>
                    </form>
                    <div class="rounded-2xl border border-border/60 bg-white p-6 text-sm text-muted-foreground">
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-foreground">Insight pipeline</p>
                            <Sparkles class="size-4 text-sky-500" />
                        </div>
                        <div class="mt-4 grid gap-4">
                            <div class="flex items-center justify-between rounded-xl border border-border/60 bg-secondary/40 p-4">
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-muted-foreground">Published</p>
                                    <p class="text-2xl font-semibold text-foreground">
                                        {{ metrics.published }}
                                    </p>
                                </div>
                                <Badge variant="secondary" class="bg-emerald-100 text-emerald-700">
                                    +{{ metrics.featured }} featured
                                </Badge>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-border/60 bg-secondary/40 p-4">
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-muted-foreground">Draft</p>
                                    <p class="text-2xl font-semibold text-foreground">
                                        {{ metrics.draft }}
                                    </p>
                                </div>
                                <p class="text-xs text-muted-foreground">
                                    Optimalkan outline sebelum review
                                </p>
                            </div>
                            <div class="space-y-2">
                                <p class="text-xs uppercase tracking-wider text-muted-foreground">Upcoming schedule</p>
                                <ul class="space-y-1 text-xs text-muted-foreground">
                                    <li
                                        v-for="item in upcoming"
                                        :key="item.id"
                                        class="flex items-center gap-2"
                                    >
                                        <CalendarRange class="size-3.5 text-sky-500" />
                                        <span>{{ item.title }}</span>
                                    </li>
                                    <li v-if="!upcoming.length" class="text-muted-foreground/70">
                                        Belum ada jadwal terdekat.
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <section
                class="flex flex-col gap-4 rounded-3xl border border-sidebar-border/60 bg-sidebar/60 p-6 shadow-sm"
            >
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            v-for="status in statusFilters"
                            :key="status.label"
                            type="button"
                            class="rounded-full border border-sidebar-border/60 px-3 py-1 text-xs font-medium text-muted-foreground transition hover:border-primary/40 hover:text-primary"
                            :class="{
                                'border-primary/60 bg-primary/5 text-primary':
                                    selectedStatus === status.value || (!selectedStatus && status.value === null),
                            }"
                            @click="applyStatus(status.value)"
                        >
                            {{ status.label }}
                        </button>
                    </div>

                    <div class="flex flex-col gap-2 md:flex-row md:items-center">
                        <div class="relative">
                            <Input
                                v-model="searchTerm"
                                placeholder="Cari judul atau keyword…"
                                class="min-w-[260px] pl-9"
                                @keyup.enter="applySearch"
                            />
                            <Search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                        </div>
                        <Button
                            variant="ghost"
                            size="sm"
                            class="justify-start text-muted-foreground md:w-auto"
                            @click="applySearch"
                        >
                            <Filter class="mr-2 size-4" />
                            Terapkan filter
                        </Button>
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight">Daftar artikel</h2>
                        <p class="text-sm text-muted-foreground">
                            Urutkan kurasi konten, cek status, dan lakukan tindakan cepat.
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="post in posts.data"
                        :key="post.id"
                        class="flex flex-col gap-4 rounded-3xl border border-sidebar-border/70 bg-sidebar/60 p-5 shadow-sm transition hover:border-primary/40 hover:shadow-lg"
                    >
                        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                            <div class="flex-1 space-y-3">
                                <div class="flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
                                    <Badge
                                        :variant="statusBadgeVariant[post.status]"
                                        class="capitalize"
                                    >
                                        {{ post.status }}
                                    </Badge>
                                    <span v-if="post.published_at" class="inline-flex items-center gap-1">
                                        <CalendarRange class="size-3.5" />
                                        {{ new Date(post.published_at).toLocaleDateString() }}
                                    </span>
                                    <span v-else-if="post.scheduled_for" class="inline-flex items-center gap-1">
                                        <CalendarRange class="size-3.5" />
                                        Terjadwal {{ new Date(post.scheduled_for).toLocaleDateString() }}
                                    </span>
                                    <span v-if="post.read_time_minutes" class="inline-flex items-center gap-1">
                                        <Clock class="size-3.5" />
                                        {{ post.read_time_minutes }} menit baca
                                    </span>
                                    <Badge v-if="post.is_featured" variant="secondary" class="bg-amber-500/20 text-amber-700">
                                        Featured
                                    </Badge>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-xl font-semibold leading-tight text-foreground">
                                        {{ post.title }}
                                    </h3>
                                    <p class="text-sm text-muted-foreground" v-if="post.excerpt">
                                        {{ post.excerpt }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <Badge v-for="category in post.categories" :key="category.id" variant="outline">
                                        {{ category.name }}
                                    </Badge>
                                </div>
                                <div class="flex flex-wrap gap-2 text-xs text-muted-foreground">
                                    <span v-for="keyword in post.keywords" :key="keyword.id">
                                        #{{ keyword.slug }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col items-stretch justify-between gap-3 md:items-end">
                                <div class="flex items-center gap-2">
                                    <Button variant="outline" size="sm" @click="openEditor(post)">
                                        <Pencil class="size-3.5" />
                                        Edit
                                    </Button>
                                    <DropdownMenu>
                                        <DropdownMenuTrigger as-child>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                class="text-muted-foreground hover:text-foreground"
                                            >
                                                <MoreHorizontal class="size-4" />
                                            </Button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent align="end" class="w-48 rounded-lg">
                                            <DropdownMenuItem
                                                class="flex items-center gap-2"
                                                @click="toggleFeatured(post.id)"
                                            >
                                                <Star
                                                    class="size-4"
                                                    :class="post.is_featured ? 'text-amber-500' : 'text-muted-foreground'"
                                                />
                                                {{ post.is_featured ? 'Unmark featured' : 'Mark as featured' }}
                                            </DropdownMenuItem>
                                            <DropdownMenuSeparator />
                                            <DropdownMenuItem
                                                class="flex items-center gap-2 text-destructive"
                                                @click="deletePost(post.id)"
                                            >
                                                <Trash2 class="size-4" />
                                                Hapus artikel
                                            </DropdownMenuItem>
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </div>
                                <Link
                                    :href="blogRoutes.article(post.slug).url"
                                    class="text-sm font-semibold text-sky-600 transition hover:text-sky-700"
                                >
                                    Buka versi publik →
                                </Link>
                            </div>
                        </div>

                        <div
                            v-if="editingPostId === post.id"
                            class="rounded-2xl border border-dashed border-sidebar-border/60 bg-sidebar/40 p-4"
                        >
                            <form class="grid gap-4" @submit.prevent="submitEdit(post.id)">
                                <div class="grid gap-2">
                                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                        Judul
                                    </label>
                                <Input v-model="editForm.title" required />
                                <InputError :message="editForm.errors.title" />
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Ringkasan
                                </label>
                                <textarea
                                    v-model="editForm.excerpt"
                                    rows="3"
                                    class="rounded-xl border border-input bg-background px-3 py-2 text-sm"
                                />
                                <InputError :message="editForm.errors.excerpt" />
                            </div>
                                <div class="grid gap-2">
                                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                        Status
                                    </label>
                                    <select
                                        v-model="editForm.status"
                                        class="h-10 rounded-xl border border-input bg-background px-3 text-sm"
                                    >
                                        <option value="draft">Draft</option>
                                        <option value="scheduled">Scheduled</option>
                                        <option value="published">Published</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                </div>
                                <div class="grid gap-2 md:grid-cols-2">
                                    <div>
                                        <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                            Kategori
                                        </label>
                                        <div class="mt-2 grid max-h-32 gap-1 overflow-y-auto">
                                            <label
                                                v-for="category in props.categories"
                                                :key="category.id"
                                                class="flex items-center gap-2 text-xs text-muted-foreground"
                                            >
                                                <input
                                                    type="checkbox"
                                                    :value="category.id"
                                                    v-model="editForm.category_ids"
                                                    class="rounded border-muted-foreground/20"
                                                />
                                                {{ category.name }}
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                            Keyword
                                        </label>
                                        <div class="mt-2 grid max-h-32 gap-1 overflow-y-auto">
                                            <label
                                                v-for="keyword in props.keywords"
                                                :key="keyword.id"
                                                class="flex items-center gap-2 text-xs text-muted-foreground"
                                            >
                                                <input
                                                    type="checkbox"
                                                    :value="keyword.id"
                                                    v-model="editForm.keyword_ids"
                                                    class="rounded border-muted-foreground/20"
                                                />
                                                {{ keyword.name }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-3">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        class="text-muted-foreground"
                                        @click="editingPostId = null"
                                    >
                                        Batal
                                    </Button>
                                    <Button
                                        type="submit"
                                        class="bg-sky-500 text-white hover:bg-sky-400"
                                        :disabled="editForm.processing"
                                    >
                                        <LoaderCircle
                                            v-if="editForm.processing"
                                            class="mr-2 h-4 w-4 animate-spin"
                                        />
                                        Simpan perubahan
                                    </Button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <p v-if="!posts.data.length" class="rounded-2xl border border-dashed border-sidebar-border/60 p-6 text-center text-sm text-muted-foreground">
                        Belum ada artikel. Mulai dengan menyimpan draft pada panel atas.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <Link
                        v-for="link in posts.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        class="rounded-lg px-3 py-2 text-sm transition"
                        :class="[
                            link.active
                                ? 'bg-sky-500 text-white'
                                : 'text-muted-foreground hover:bg-muted/40',
                            { 'pointer-events-none opacity-40': !link.url },
                        ]"
                        v-html="link.label"
                    />
                </div>
            </section>
        </div>
    </AppLayout>
</template>
