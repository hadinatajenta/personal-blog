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
    Hash,
    ListChecks,
    LoaderCircle,
    Search,
    Sparkles,
    Trash2,
} from 'lucide-vue-next';
import type { BreadcrumbItem } from '@/types';

interface KeywordResource {
    id: number;
    name: string;
    slug: string;
    intent: string | null;
    tone: string | null;
    posts_count: number;
}

interface TopKeyword {
    id: number;
    name: string;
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
    keywords: Pagination<KeywordResource>;
    topKeywords: TopKeyword[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Post', href: postsRoutes.articles.index().url },
    { title: 'Keyword' },
];

const createForm = useForm({
    name: '',
    slug: '',
    intent: '',
    tone: '',
});

const editingId = ref<number | null>(null);
const editForm = useForm({
    name: '',
    slug: '',
    intent: '',
    tone: '',
});

const searchTerm = ref(props.filters.search ?? '');

const topMomentum = computed(() =>
    props.topKeywords.map((keyword, idx) => ({
        ...keyword,
        momentum: `${(idx + 1) * 4}%`,
    })),
);

function submitCreate() {
    createForm.post(postsRoutes.keywords.store().url, {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset();
        },
    });
}

function startEdit(keyword: KeywordResource) {
    editingId.value = keyword.id;
    editForm.reset({
        name: keyword.name,
        slug: keyword.slug,
        intent: keyword.intent ?? '',
        tone: keyword.tone ?? '',
    });
}

function submitEdit(id: number) {
    editForm.put(postsRoutes.keywords.update(id).url, {
        preserveScroll: true,
        onSuccess: () => {
            editingId.value = null;
        },
    });
}

function deleteKeyword(id: number) {
    if (!confirm('Hapus keyword ini?')) {
        return;
    }

    router.delete(postsRoutes.keywords.destroy(id).url, {
        preserveScroll: true,
    });
}

function applySearch() {
    router.get(
        postsRoutes.keywords.index.url({
            query: {
                search: searchTerm.value || undefined,
            },
        }),
        undefined,
        { preserveState: true, preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Post · Keywords" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-8 px-6 py-10 md:px-10">
            <header
                class="flex flex-col gap-6 rounded-3xl border border-white/10 bg-gradient-to-tr from-slate-900 via-slate-950 to-black p-8 text-white shadow-2xl"
            >
                <div class="space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-[0.32em] text-white/60">
                        SEO toolkit
                    </span>
                    <h1 class="text-3xl font-semibold tracking-tight md:text-4xl">
                        Keyword intelligence
                    </h1>
                    <p class="max-w-xl text-sm text-white/70">
                        Kelola keyword untuk memastikan konsistensi tone serta optimasi pencarian. Mapping keyword membantu tim konten berpindah dari ide ke eksekusi lebih cepat.
                    </p>
                </div>
                <div class="grid gap-4 lg:grid-cols-[1.1fr_0.9fr]">
                    <form
                        class="space-y-4 rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur"
                        @submit.prevent="submitCreate"
                    >
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-white/80">
                                Simpan keyword baru
                            </p>
                            <Badge variant="secondary" class="bg-sky-500/20 text-sky-100">
                                Growth Focus
                            </Badge>
                        </div>
                        <div class="grid gap-3">
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-wide text-white/60">
                                    Keyword utama
                                </label>
                                <Input
                                    v-model="createForm.name"
                                    placeholder="mis. Developer Enablement"
                                    required
                                    class="h-11 rounded-xl border-white/20 bg-black/40 text-white placeholder:text-white/40 focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                                />
                                <InputError :message="createForm.errors.name" />
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-semibold uppercase tracking-wide text-white/60">
                                    Slug (opsional)
                                </label>
                                <Input
                                    v-model="createForm.slug"
                                    placeholder="developer-enablement"
                                    class="h-11 rounded-xl border-white/20 bg-black/40 text-white placeholder:text-white/40 focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                                />
                                <InputError :message="createForm.errors.slug" />
                            </div>
                            <div class="grid gap-2 md:grid-cols-2">
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-wide text-white/60">
                                        Search intent
                                    </label>
                                    <Input
                                        v-model="createForm.intent"
                                        placeholder="Informational, Commercial..."
                                        class="h-11 rounded-xl border-white/20 bg-black/40 text-white placeholder:text-white/40 focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                                    />
                                    <InputError :message="createForm.errors.intent" />
                                </div>
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-wide text-white/60">
                                        Tone / konteks
                                    </label>
                                    <Input
                                        v-model="createForm.tone"
                                        placeholder="Eksperimental, Playbook..."
                                        class="h-11 rounded-xl border-white/20 bg-black/40 text-white placeholder:text-white/40 focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                                    />
                                    <InputError :message="createForm.errors.tone" />
                                </div>
                            </div>
                        </div>
                        <Button
                            type="submit"
                            class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-sky-500 text-sm font-semibold text-white transition hover:bg-sky-400"
                            :disabled="createForm.processing"
                        >
                            <LoaderCircle v-if="createForm.processing" class="mr-2 h-4 w-4 animate-spin" />
                            Simpan keyword
                        </Button>
                    </form>

                    <Card class="border border-white/10 bg-black/40 text-white/80">
                        <CardHeader>
                            <CardTitle class="text-lg text-white">
                                Saran keyword lanjutan
                            </CardTitle>
                            <CardDescription class="text-white/60">
                                Rekomendasi berdasarkan artikel yang paling sering terpublikasi.
                            </CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="flex flex-wrap gap-2">
                                <Badge
                                    v-for="keyword in topMomentum"
                                    :key="keyword.id"
                                    variant="outline"
                                    class="flex items-center gap-2 rounded-full border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-white/80"
                                >
                                    <Hash class="size-3.5 text-sky-200" />
                                    {{ keyword.name }}
                                    <span class="text-[10px] text-sky-200">{{ keyword.momentum }}</span>
                                </Badge>
                            </div>
                            <div class="rounded-xl border border-white/15 bg-white/5 p-4 text-sm text-white/70">
                                <p class="font-semibold text-white">Insight</p>
                                <p>
                                    Keyword dengan momentum terbaik berasal dari artikel eksperimen AI dan developer productivity. Perluas dengan format case study & toolkit.
                                </p>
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
                        <h2 class="text-lg font-semibold tracking-tight">Klaster keyword aktif</h2>
                        <p class="text-sm text-muted-foreground">
                            Lihat performa keyword yang sering dipakai dan momentum pertumbuhannya.
                        </p>
                    </div>
                    <div class="relative">
                        <Input
                            v-model="searchTerm"
                            placeholder="Cari keyword…"
                            class="min-w-[260px] pl-9"
                            @keyup.enter="applySearch"
                        />
                        <Search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                    </div>
                </div>
            </section>

            <section class="grid gap-4 md:grid-cols-2">
                <div
                    v-for="keyword in keywords.data"
                    :key="keyword.id"
                    class="flex flex-col gap-4 rounded-3xl border border-sidebar-border/70 bg-sidebar/60 p-5 shadow-sm transition hover:border-primary/40 hover:shadow-lg"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <h3 class="text-xl font-semibold text-foreground">{{ keyword.name }}</h3>
                                <Badge variant="outline" class="text-xs uppercase tracking-widest">
                                    {{ keyword.slug }}
                                </Badge>
                            </div>
                            <p class="text-sm text-muted-foreground" v-if="keyword.intent">
                                Intent: <span class="font-medium text-foreground">{{ keyword.intent }}</span>
                            </p>
                            <p class="text-sm text-muted-foreground" v-if="keyword.tone">
                                Tone: <span class="font-medium text-foreground">{{ keyword.tone }}</span>
                            </p>
                            <div class="flex items-center gap-3 text-xs text-muted-foreground">
                                <span class="inline-flex items-center gap-2">
                                    <ListChecks class="size-3.5" />
                                    Digunakan {{ keyword.posts_count }} artikel
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <Button variant="outline" size="sm" @click="startEdit(keyword)">
                                Edit
                            </Button>
                            <Button
                                variant="ghost"
                                size="sm"
                class="text-destructive hover:text-destructive"
                                @click="deleteKeyword(keyword.id)"
                            >
                                <Trash2 class="mr-1 size-4" />
                                Hapus
                            </Button>
                        </div>
                    </div>

                    <div
                        v-if="editingId === keyword.id"
                        class="rounded-2xl border border-dashed border-sidebar-border/60 bg-sidebar/40 p-4"
                    >
                        <form class="grid gap-4" @submit.prevent="submitEdit(keyword.id)">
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
                            <div class="grid gap-2 md:grid-cols-2">
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                        Intent
                                    </label>
                                    <Input v-model="editForm.intent" />
                                    <InputError :message="editForm.errors.intent" />
                                </div>
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                        Tone
                                    </label>
                                    <Input v-model="editForm.tone" />
                                    <InputError :message="editForm.errors.tone" />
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
                                    <LoaderCircle v-if="editForm.processing" class="mr-2 h-4 w-4 animate-spin" />
                                    Simpan perubahan
                                </Button>
                            </div>
                        </form>
                    </div>
                </div>
                <p
                    v-if="!keywords.data.length"
                    class="rounded-3xl border border-dashed border-sidebar-border/60 p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada keyword. Tambahkan keyword baru melalui panel di atas.
                </p>
            </section>

            <div class="flex items-center justify-end gap-2 pt-2">
                <Link
                    v-for="link in keywords.links"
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
        </div>
    </AppLayout>
</template>
