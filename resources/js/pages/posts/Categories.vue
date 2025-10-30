<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import postsRoutes from '@/routes/posts';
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
    BarChart3,
    FolderTree,
    Layers,
    LoaderCircle,
    Search,
    Tags,
    Trash2,
} from 'lucide-vue-next';
import type { BreadcrumbItem } from '@/types';

interface CategoryResource {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    display_order: number | null;
    is_active: boolean;
    posts_count: number;
}

interface Pagination<T> {
    data: T[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
}

interface Props {
    filters: {
        search: string | null;
    };
    categories: Pagination<CategoryResource>;
    stats: {
        total_active: number;
        total_posts: number;
    };
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Post', href: postsRoutes.articles.index().url },
    { title: 'Category' },
];

const searchTerm = ref(props.filters.search ?? '');

const createForm = useForm({
    name: '',
    slug: '',
    description: '',
    display_order: 0,
    is_active: true,
});

const editingId = ref<number | null>(null);
const editForm = useForm({
    name: '',
    slug: '',
    description: '',
    display_order: 0,
    is_active: true,
});

function submitCreate() {
    createForm.post(postsRoutes.categories.store().url, {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset();
        },
    });
}

function startEdit(category: CategoryResource) {
    editingId.value = category.id;
    editForm.reset({
        name: category.name,
        slug: category.slug,
        description: category.description ?? '',
        display_order: category.display_order ?? 0,
        is_active: category.is_active,
    });
}

function submitEdit(id: number) {
    editForm.put(postsRoutes.categories.update(id).url, {
        preserveScroll: true,
        onSuccess: () => {
            editingId.value = null;
        },
    });
}

function deleteCategory(id: number) {
    if (!confirm('Hapus kategori ini?')) {
        return;
    }

    router.delete(postsRoutes.categories.destroy(id).url, {
        preserveScroll: true,
    });
}

function applySearch() {
    router.get(
        postsRoutes.categories.index.url({
            query: {
                search: searchTerm.value || undefined,
            },
        }),
        undefined,
        { preserveState: true, preserveScroll: true },
    );
}

const stats = computed(() => props.stats);
</script>

<template>
    <Head title="Post · Categories" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-8 px-6 py-10 md:px-10">
            <header
                class="flex flex-col gap-6 rounded-3xl border border-border/60 bg-white p-8 text-foreground shadow-sm"
            >
                <div class="space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-[0.32em] text-muted-foreground">
                        Taxonomy
                    </span>
                    <h1 class="text-3xl font-semibold tracking-tight md:text-4xl">
                        Category
                    </h1>
                    <p class="max-w-2xl text-sm text-muted-foreground">
                        Strukturkan arsip konten agar pembaca mudah eksplorasi.
                        Kelompokkan artikel berdasarkan tema inti, lalu monitor kategori yang paling sering digunakan.
                    </p>
                </div>
                <div class="grid gap-4 md:grid-cols-[1.1fr_0.9fr]">
                    <form
                        class="space-y-4 rounded-2xl border border-border/60 bg-secondary/40 p-6"
                        @submit.prevent="submitCreate"
                    >
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-foreground">
                                Tambah kategori
                            </p>
                            <Badge variant="secondary" class="bg-sky-100 text-sky-700">
                                {{ stats.total_active }} aktif
                            </Badge>
                        </div>
                        <div class="grid gap-3">
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                    Nama kategori
                                </label>
                                <Input
                                    v-model="createForm.name"
                                    placeholder="Platform Engineering"
                                    required
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="createForm.errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                    Slug (opsional)
                                </label>
                                <Input
                                    v-model="createForm.slug"
                                    placeholder="platform-engineering"
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="createForm.errors.slug" />
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                    Deskripsi
                                </label>
                                <textarea
                                    v-model="createForm.description"
                                    rows="3"
                                    placeholder="Ringkasan kategori untuk membantu pembaca menemukan konten relevan."
                                    class="rounded-xl border border-border bg-white px-4 py-3 text-sm text-foreground placeholder:text-muted-foreground focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                                />
                                <InputError :message="createForm.errors.description" />
                            </div>
                            <div class="grid gap-2 md:grid-cols-2">
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                        Urutan tampil
                                    </label>
                                    <Input
                                        v-model="createForm.display_order"
                                        type="number"
                                        min="0"
                                        class="h-10 rounded-xl"
                                    />
                                    <InputError :message="createForm.errors.display_order" />
                                </div>
                                <div class="flex items-end">
                                    <label class="flex items-center gap-3 text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                        <input
                                            type="checkbox"
                                            v-model="createForm.is_active"
                                            class="rounded border-border/60 text-sky-500 focus:ring-sky-400"
                                        />
                                        Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                        <Button
                            type="submit"
                            class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-sky-500 text-sm font-semibold text-white transition hover:bg-sky-400"
                            :disabled="createForm.processing"
                        >
                            <LoaderCircle v-if="createForm.processing" class="mr-2 h-4 w-4 animate-spin" />
                            Simpan kategori
                        </Button>
                    </form>
                <Card class="border border-border/60 bg-white text-muted-foreground">
                    <CardHeader>
                        <CardTitle class="text-lg text-foreground">Panduan kurasi</CardTitle>
                        <CardDescription class="text-muted-foreground">
                            Pastikan setiap kategori punya narasi yang jelas.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4 text-sm">
                        <div class="flex items-start gap-3 rounded-xl border border-border/60 bg-secondary/40 p-4">
                            <FolderTree class="mt-0.5 size-5 text-sky-500" />
                            <div class="space-y-1">
                                <p class="font-medium text-foreground">
                                    Struktur hierarki yang lugas
                                </p>
                                <p class="text-muted-foreground">
                                    Gunakan 5–7 kategori utama agar navigasi tetap sederhana.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-border/60 bg-secondary/40 p-4">
                            <Tags class="mt-0.5 size-5 text-violet-500" />
                            <div class="space-y-1">
                                <p class="font-medium text-foreground">
                                    Sertakan kata kunci pendukung
                                </p>
                                <p class="text-muted-foreground">
                                    Kombinasikan kategori dengan keyword untuk meningkatkan relevansi pencarian.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-border/60 bg-secondary/40 p-4">
                            <Layers class="mt-0.5 size-5 text-amber-500" />
                            <div class="space-y-1">
                                <p class="font-medium text-foreground">
                                    Review berkala
                                </p>
                                <p class="text-muted-foreground">
                                    Evaluasi kategori setiap kuartal, gabungkan jika performanya rendah.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-border/60 bg-secondary/40 p-4">
                            <div>
                                <p class="text-xs uppercase tracking-widest text-muted-foreground">Total artikel</p>
                                <p class="text-2xl font-semibold text-foreground">
                                    {{ stats.total_posts }}
                                </p>
                            </div>
                            <BarChart3 class="size-5 text-sky-500" />
                        </div>
                    </CardContent>
                </Card>
                </div>
            </header>

            <section
                class="flex flex-col gap-4 rounded-3xl border border-sidebar-border/60 bg-sidebar/60 p-6 shadow-sm"
            >
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight">Daftar kategori</h2>
                        <p class="text-sm text-muted-foreground">
                            Pantau jumlah artikel per kategori dan lakukan aksi cepat.
                        </p>
                    </div>
                    <div class="relative">
                        <Input
                            v-model="searchTerm"
                            placeholder="Cari kategori…"
                            class="min-w-[260px] pl-9"
                            @keyup.enter="applySearch"
                        />
                        <Search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                    </div>
                </div>
            </section>

            <section class="space-y-3">
                <div
                    v-for="category in categories.data"
                    :key="category.id"
                    class="rounded-3xl border border-sidebar-border/70 bg-sidebar/60 p-5 shadow-sm transition hover:border-primary/40 hover:shadow-lg"
                >
                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-semibold text-foreground">
                                    {{ category.name }}
                                </h3>
                                <Badge variant="outline" class="text-xs uppercase tracking-widest">
                                    {{ category.slug }}
                                </Badge>
                                <Badge
                                    variant="secondary"
                                    v-if="category.is_active"
                                    class="bg-emerald-500/15 text-emerald-600"
                                >
                                    Active
                                </Badge>
                                <Badge
                                    variant="secondary"
                                    v-else
                                    class="bg-rose-500/15 text-rose-600"
                                >
                                    Inactive
                                </Badge>
                            </div>
                            <p class="text-sm text-muted-foreground" v-if="category.description">
                                {{ category.description }}
                            </p>
                            <div class="flex items-center gap-3 text-xs text-muted-foreground">
                                <span class="inline-flex items-center gap-2">
                                    <BarChart3 class="size-3.5" />
                                    Digunakan {{ category.posts_count }} artikel
                                </span>
                                <span class="inline-flex items-center gap-2">
                                    <Layers class="size-3.5" />
                                    Urutan #{{ category.display_order ?? 0 }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <Button variant="outline" size="sm" @click="startEdit(category)">
                                Edit
                            </Button>
                            <Button
                                variant="ghost"
                                size="sm"
                                class="text-destructive hover:text-destructive"
                                @click="deleteCategory(category.id)"
                            >
                                <Trash2 class="mr-1 size-4" />
                                Hapus
                            </Button>
                        </div>
                    </div>

                    <div
                        v-if="editingId === category.id"
                        class="mt-4 rounded-2xl border border-dashed border-sidebar-border/60 bg-sidebar/40 p-4"
                    >
                        <form class="grid gap-4" @submit.prevent="submitEdit(category.id)">
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Nama
                                </label>
                                <Input v-model="editForm.name" required />
                                <InputError :message="editForm.errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Slug
                                </label>
                                <Input v-model="editForm.slug" />
                                <InputError :message="editForm.errors.slug" />
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Deskripsi
                                </label>
                                <textarea
                                    v-model="editForm.description"
                                    rows="3"
                                    class="rounded-xl border border-input bg-background px-3 py-2 text-sm"
                                />
                                <InputError :message="editForm.errors.description" />
                            </div>
                            <div class="grid gap-3 md:grid-cols-2">
                                <div class="grid gap-2">
                                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                        Urutan
                                    </label>
                                    <Input v-model="editForm.display_order" type="number" min="0" />
                                    <InputError :message="editForm.errors.display_order" />
                                </div>
                                <div class="flex items-end">
                                    <label class="flex items-center gap-3 text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                        <input
                                            type="checkbox"
                                            v-model="editForm.is_active"
                                            class="rounded border-muted-foreground/20"
                                        />
                                        Aktif
                                    </label>
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-3">
                                <Button type="button" variant="ghost" @click="editingId = null">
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
                <p
                    v-if="!categories.data.length"
                    class="rounded-3xl border border-dashed border-sidebar-border/60 p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada kategori. Tambahkan kategori baru melalui panel di atas.
                </p>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <Link
                        v-for="link in categories.links"
                        :key="link.label"
                        :href="link.url || ''"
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
