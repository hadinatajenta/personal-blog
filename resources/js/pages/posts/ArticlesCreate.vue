<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import postsRoutes from '@/routes/posts';
import type { BreadcrumbItem } from '@/types';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import InputError from '@/components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import {
    ArrowLeft,
    LoaderCircle,
    Save,
} from 'lucide-vue-next';

type PostStatus = 'draft' | 'scheduled' | 'published' | 'archived';

interface Option {
    label: string;
    value: PostStatus;
}

interface Taxonomy {
    id: number;
    name: string;
    slug: string;
}

interface Defaults {
    status: PostStatus;
    meta: {
        meta_title: string | null;
        meta_description: string | null;
        canonical_url: string | null;
        focus_keyword: string | null;
    };
}

interface Props {
    statusOptions: Option[];
    categories: Taxonomy[];
    keywords: Taxonomy[];
    defaults: Defaults;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Post', href: postsRoutes.articles.index().url },
    { title: 'Add Article', href: '#' },
];

const editor = ClassicEditor;
const editorConfig = {
    toolbar: [
        'heading',
        '|',
        'bold',
        'italic',
        'link',
        'bulletedList',
        'numberedList',
        'blockQuote',
        'codeBlock',
        'insertTable',
        '|',
        'undo',
        'redo',
    ],
};

const form = useForm({
    title: '',
    slug: '',
    excerpt: '',
    content: '',
    status: props.defaults.status,
    is_featured: false,
    read_time_minutes: null as number | null,
    hero_image_path: '',
    scheduled_for: '',
    category_ids: [] as number[],
    keyword_ids: [] as number[],
    meta: {
        meta_title: props.defaults.meta.meta_title ?? '',
        meta_description: props.defaults.meta.meta_description ?? '',
        canonical_url: props.defaults.meta.canonical_url ?? '',
        focus_keyword: props.defaults.meta.focus_keyword ?? '',
    },
});

const shouldShowSchedule = computed(() => form.status === 'scheduled');

watch(
    () => form.title,
    (value) => {
        if (!form.slug) {
            form.slug = slugify(value);
        }
    },
);

watch(
    () => form.status,
    (value) => {
        if (value !== 'scheduled') {
            form.scheduled_for = '';
        }
    },
);

function slugify(value: string): string {
    if (!value) {
        return '';
    }

    const normalized = value.normalize('NFKD').replace(/[\u0300-\u036F]/g, '');

    return normalized
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
}

function handleSlugInput(event: Event) {
    const target = event.target as HTMLInputElement;
    form.slug = slugify(target.value);
}

function submit() {
    form.post(postsRoutes.articles.store().url, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Post · Add Article" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-8 px-6 py-10 md:px-10">
            <form
                class="flex flex-col gap-6"
                @submit.prevent="submit"
            >
                <div
                    class="flex flex-col gap-4 rounded-3xl border border-border/60 bg-white p-6 text-foreground shadow-sm md:flex-row md:items-center md:justify-between"
                >
                    <div class="space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-[0.32em] text-muted-foreground">
                            Editorial workflow
                        </span>
                        <h1 class="text-3xl font-semibold tracking-tight md:text-4xl">
                            Tulis artikel baru
                        </h1>
                        <p class="max-w-2xl text-sm text-muted-foreground">
                            Lengkapi konten utama, optimasi meta, dan tandai distribusi agar artikel siap dipublikasikan.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <Link :href="postsRoutes.articles.index().url">
                            <Button
                                type="button"
                                variant="ghost"
                                class="flex items-center gap-2 rounded-xl border border-border/60 bg-white px-4 py-2 text-sm font-medium text-muted-foreground hover:border-border hover:bg-secondary/40"
                            >
                                <ArrowLeft class="size-4" />
                                Batal
                            </Button>
                        </Link>
                        <Button
                            type="submit"
                            class="flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold uppercase tracking-wider"
                            :disabled="form.processing"
                        >
                            <LoaderCircle
                                v-if="form.processing"
                                class="size-4 animate-spin"
                            />
                            <Save v-else class="size-4" />
                            Simpan artikel
                        </Button>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
                    <section
                        class="space-y-6 rounded-3xl border border-border/60 bg-white p-6 shadow-sm"
                    >
                        <div class="space-y-2">
                            <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                Judul
                            </label>
                            <Input
                                v-model="form.title"
                                placeholder="Masukkan judul artikel"
                                required
                                class="h-11 rounded-xl"
                            />
                            <InputError :message="form.errors.title" />
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                Slug
                            </label>
                            <Input
                                :value="form.slug"
                                placeholder="slug-artikel-anda"
                                class="h-11 rounded-xl"
                                @input="handleSlugInput"
                            />
                            <p class="text-xs text-muted-foreground">
                                Slug digunakan untuk URL publik. Biarkan kosong untuk menghasilkan otomatis.
                            </p>
                            <InputError :message="form.errors.slug" />
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                Ringkasan
                            </label>
                            <textarea
                                v-model="form.excerpt"
                                rows="3"
                                placeholder="Ringkasan singkat untuk preview di listing"
                                class="rounded-xl border border-border bg-white px-4 py-3 text-sm text-foreground placeholder:text-muted-foreground focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                            />
                            <InputError :message="form.errors.excerpt" />
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Konten utama
                                </label>
                                <span class="text-[11px] uppercase tracking-[0.3em] text-muted-foreground">
                                    CKEditor
                                </span>
                            </div>
                            <ckeditor
                                v-model="form.content"
                                :editor="editor"
                                :config="editorConfig"
                            />
                            <InputError :message="form.errors.content" />
                        </div>
                    </section>

                    <section class="space-y-6">
                        <div class="space-y-4 rounded-3xl border border-border/60 bg-white p-6 shadow-sm">
                            <h2 class="text-sm font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                Pengaturan publikasi
                            </h2>
                            <div class="space-y-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Status
                                </label>
                                <select
                                    v-model="form.status"
                                    class="h-11 rounded-xl border border-border bg-white px-4 text-sm text-foreground focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                                >
                                    <option
                                        v-for="option in props.statusOptions"
                                        :key="option.value"
                                        :value="option.value"
                                    >
                                        {{ option.label }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>

                            <div
                                v-if="shouldShowSchedule"
                                class="space-y-2"
                            >
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Jadwalkan publish
                                </label>
                                <Input
                                    v-model="form.scheduled_for"
                                    type="datetime-local"
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="form.errors.scheduled_for" />
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Estimasi waktu baca (menit)
                                </label>
                                <Input
                                    v-model.number="form.read_time_minutes"
                                    type="number"
                                    min="1"
                                    max="60"
                                    placeholder="Contoh: 8"
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="form.errors.read_time_minutes" />
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Hero image URL
                                </label>
                                <Input
                                    v-model="form.hero_image_path"
                                    placeholder="https://"
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="form.errors.hero_image_path" />
                            </div>

                            <label class="flex items-center gap-3 rounded-xl border border-border/60 bg-secondary/30 px-4 py-3 text-sm text-foreground">
                                <input
                                    v-model="form.is_featured"
                                    type="checkbox"
                                    class="rounded border-border text-sky-500 focus:ring-sky-400"
                                />
                                Tandai sebagai artikel unggulan
                            </label>
                            <InputError :message="form.errors.is_featured" />
                        </div>

                        <div class="space-y-4 rounded-3xl border border-border/60 bg-white p-6 shadow-sm">
                            <h2 class="text-sm font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                Kategori
                            </h2>
                            <p class="text-xs text-muted-foreground">
                                Pilih kategori agar artikel mudah diindex dan dieksplor pembaca.
                            </p>
                            <div
                                class="grid max-h-52 gap-2 overflow-y-auto rounded-xl border border-border/60 bg-secondary/20 p-3"
                            >
                                <label
                                    v-for="category in props.categories"
                                    :key="category.id"
                                    class="flex items-center gap-3 rounded-xl bg-white/60 px-3 py-2 text-xs text-muted-foreground shadow-sm"
                                >
                                    <input
                                        v-model="form.category_ids"
                                        :value="category.id"
                                        type="checkbox"
                                        class="rounded border-border text-sky-500 focus:ring-sky-400"
                                    />
                                    <span class="font-medium text-foreground">{{ category.name }}</span>
                                </label>
                                <p
                                    v-if="!props.categories.length"
                                    class="text-xs text-muted-foreground"
                                >
                                    Belum ada kategori terdaftar.
                                </p>
                            </div>
                            <InputError :message="form.errors['category_ids']" />
                        </div>

                        <div class="space-y-4 rounded-3xl border border-border/60 bg-white p-6 shadow-sm">
                            <h2 class="text-sm font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                Keyword
                            </h2>
                            <p class="text-xs text-muted-foreground">
                                Kaitkan keyword untuk membantu tracking SERP dan cluster riset.
                            </p>
                            <div
                                class="grid max-h-52 gap-2 overflow-y-auto rounded-xl border border-border/60 bg-secondary/20 p-3"
                            >
                                <label
                                    v-for="keyword in props.keywords"
                                    :key="keyword.id"
                                    class="flex items-center gap-3 rounded-xl bg-white/60 px-3 py-2 text-xs text-muted-foreground shadow-sm"
                                >
                                    <input
                                        v-model="form.keyword_ids"
                                        :value="keyword.id"
                                        type="checkbox"
                                        class="rounded border-border text-sky-500 focus:ring-sky-400"
                                    />
                                    <span class="font-medium text-foreground">{{ keyword.name }}</span>
                                </label>
                                <p
                                    v-if="!props.keywords.length"
                                    class="text-xs text-muted-foreground"
                                >
                                    Belum ada keyword terdaftar.
                                </p>
                            </div>
                            <InputError :message="form.errors['keyword_ids']" />
                        </div>

                        <div class="space-y-4 rounded-3xl border border-border/60 bg-white p-6 shadow-sm">
                            <h2 class="text-sm font-semibold uppercase tracking-[0.3em] text-muted-foreground">
                                Optimasi SEO
                            </h2>
                            <div class="space-y-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Meta title
                                </label>
                                <Input
                                    v-model="form.meta.meta_title"
                                    placeholder="Judul meta untuk SERP"
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="form.errors['meta.meta_title']" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Meta description
                                </label>
                                <textarea
                                    v-model="form.meta.meta_description"
                                    rows="3"
                                    placeholder="Tuliskan deskripsi meta maksimal 160 karakter"
                                    class="rounded-xl border border-border bg-white px-4 py-3 text-sm text-foreground placeholder:text-muted-foreground focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                                />
                                <InputError :message="form.errors['meta.meta_description']" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Canonical URL
                                </label>
                                <Input
                                    v-model="form.meta.canonical_url"
                                    placeholder="https://blogmu.com/artikel"
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="form.errors['meta.canonical_url']" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                                    Focus keyword
                                </label>
                                <Input
                                    v-model="form.meta.focus_keyword"
                                    placeholder="Kata kunci utama"
                                    class="h-11 rounded-xl"
                                />
                                <InputError :message="form.errors['meta.focus_keyword']" />
                            </div>
                        </div>
                    </section>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
