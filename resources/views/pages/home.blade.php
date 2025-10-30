@extends('layouts.blog')

@section('title', 'PersonalBlog.tech — Insight Teknologi Modern')
@section('meta_description', 'Berbagi insight seputar engineering, produk digital, dan developer experience dengan sudut pandang praktis.')
@section('meta_keywords', 'engineering, teknologi, product management, developer experience, AI, cloud native')
@section('og_type', 'website')
@section('og_title', 'PersonalBlog.tech — Insight Teknologi Modern')
@section('og_description', 'Insight seputar engineering, produk digital, dan developer experience yang kurasi setiap minggu.')
@section('twitter_title', 'PersonalBlog.tech — Insight Teknologi Modern')
@section('twitter_description', 'Insight seputar engineering, produk digital, dan developer experience yang kurasi setiap minggu.')

@section('content')
    <section class="grid gap-12 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="relative overflow-hidden rounded-3xl border border-border/80 bg-gradient-to-br from-slate-900 via-zinc-900 to-slate-950 p-10 text-white">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1 text-xs uppercase tracking-[0.3em] text-white/80">
                Featured Insight
            </span>
            <h1 class="mt-6 max-w-2xl text-4xl font-semibold tracking-tight md:text-5xl">
                {{ $featuredPost['title'] }}
            </h1>
            <p class="mt-4 max-w-xl text-base text-white/70">
                {{ $featuredPost['excerpt'] }}
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-4 text-sm text-white/60">
                <span>{{ $featuredPost['author'] }}</span>
                <span class="h-1 w-1 rounded-full bg-white/40"></span>
                <time datetime="{{ $featuredPost['published_at']->toDateString() }}">
                    {{ $featuredPost['published_at']->translatedFormat('d F Y') }}
                </time>
                <span class="h-1 w-1 rounded-full bg-white/40"></span>
                <span>{{ $featuredPost['reading_time'] }}</span>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                @foreach ($featuredPost['tags'] as $tag)
                    <span class="rounded-full border border-white/20 px-3 py-1 text-xs uppercase tracking-wide text-white/80">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
            <a
                href="{{ route('blog.article', $featuredPost['slug']) }}"
                class="mt-10 inline-flex items-center gap-3 rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100"
            >
                Baca Artikel
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.25 8.75 21 12l-3.75 3.25M21 12H3" />
                </svg>
            </a>
            <img
                src="{{ $featuredPost['cover_image'] }}"
                alt="{{ $featuredPost['title'] }}"
                class="pointer-events-none absolute inset-y-0 right-0 hidden h-full w-1/2 object-cover opacity-50 mix-blend-screen lg:block"
                loading="lazy"
            >
        </div>
        <aside class="flex flex-col gap-6 rounded-3xl border border-border/60 bg-white/70 p-8 shadow-sm">
            <h2 class="text-lg font-semibold tracking-tight text-foreground">Topik Sorotan</h2>
            <p class="text-sm text-muted-foreground">Kurasi pendekatan strategis untuk mengelola produk digital dan tim engineering.</p>
            <div class="space-y-6">
                @foreach ($spotlightTopics as $topic)
                    <div class="rounded-2xl border border-border/60 p-5 shadow-sm transition hover:border-sky-500/40 hover:shadow-md">
                        <h3 class="text-base font-semibold text-foreground">{{ $topic['title'] }}</h3>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $topic['description'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="rounded-2xl border border-sky-500/40 bg-sky-500/10 p-6 text-sm text-sky-900">
                <h3 class="text-base font-semibold">Toolkit & Template</h3>
                <p class="mt-2 text-sm">Dapatkan template workflow dan checklist engineering terkini via newsletter.</p>
                <a href="{{ route('blog.archive') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700">
                    Lihat koleksi → 
                </a>
            </div>
        </aside>
    </section>

    <section class="mt-20">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-foreground">Rilisan Terbaru</h2>
                <p class="mt-1 text-sm text-muted-foreground">Artikel pilihan untuk founder, product manager, dan engineer.</p>
            </div>
            <a href="{{ route('blog.archive') }}" class="hidden text-sm font-semibold text-sky-600 transition hover:text-sky-700 md:inline-flex">
                Lihat semua artikel →
            </a>
        </div>
        <div class="mt-8 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($latestPosts as $post)
                <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-border/60 bg-white/70 shadow-sm transition hover:-translate-y-1 hover:border-sky-500/50 hover:shadow-lg">
                    <div class="relative h-48 overflow-hidden">
                        <img
                            src="{{ $post['cover_image'] }}"
                            alt="{{ $post['title'] }}"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 flex gap-2 text-xs">
                            @foreach ($post['tags'] as $tag)
                                <span class="rounded-full bg-black/40 px-2 py-1 font-semibold uppercase tracking-wide text-white/80">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-lg font-semibold text-foreground transition group-hover:text-sky-600">{{ $post['title'] }}</h3>
                        <p class="mt-3 text-sm text-muted-foreground">{{ $post['excerpt'] }}</p>
                        <div class="mt-6 flex items-center gap-3 text-xs text-muted-foreground">
                            <time datetime="{{ $post['published_at']->toDateString() }}">
                                {{ $post['published_at']->translatedFormat('d M Y') }}
                            </time>
                            <span class="h-1 w-1 rounded-full bg-muted-foreground/40"></span>
                            <span>{{ $post['reading_time'] }}</span>
                        </div>
                        <a
                            href="{{ route('blog.article', $post['slug']) }}"
                            class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700"
                        >
                            Baca selengkapnya →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
        <a href="{{ route('blog.archive') }}" class="mt-10 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700 md:hidden">
            Lihat semua artikel →
        </a>
    </section>

    <section class="mt-20 rounded-3xl border border-sky-500/40 bg-sky-500/10 p-10 shadow-inner">
        <div class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr]">
            <div>
                <h2 class="text-3xl font-semibold tracking-tight text-sky-900">Weekly Ship Log</h2>
                <p class="mt-3 max-w-2xl text-base text-sky-900/80">
                    Newsletter berisi insight praktis, template Miro / Notion, serta resource yang saya pakai untuk membangun produk dan platform engineering.
                </p>
                <ul class="mt-6 space-y-3 text-sm text-sky-900/80">
                    <li class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-2.5 w-2.5 flex-none rounded-full bg-sky-500"></span>
                        <span>Checklist implementasi AI seimbang antara value bisnis dan cost operasional.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-2.5 w-2.5 flex-none rounded-full bg-sky-500"></span>
                        <span>Framework discovery produk berbasis riset kualitatif & kuantitatif.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1 inline-flex h-2.5 w-2.5 flex-none rounded-full bg-sky-500"></span>
                        <span>Refleksi mingguan seputar developer experience dan budaya tim.</span>
                    </li>
                </ul>
            </div>
            <form class="flex flex-col gap-4 rounded-2xl border border-white/40 bg-white/90 p-6 shadow-lg">
                <label class="text-sm font-semibold text-foreground" for="newsletter-name">Nama</label>
                <input
                    id="newsletter-name"
                    type="text"
                    placeholder="Nama lengkap Anda"
                    class="rounded-xl border border-border bg-white px-4 py-3 text-sm text-foreground outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30"
                >
                <label class="text-sm font-semibold text-foreground" for="newsletter-email">Email</label>
                <input
                    id="newsletter-email"
                    type="email"
                    placeholder="email@domain.com"
                    class="rounded-xl border border-border bg-white px-4 py-3 text-sm text-foreground outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30"
                >
                <label class="text-sm font-semibold text-foreground" for="newsletter-role">Peran</label>
                <select
                    id="newsletter-role"
                    class="rounded-xl border border-border bg-white px-4 py-3 text-sm text-foreground outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30"
                >
                    <option>Founder / Executive</option>
                    <option>Product Manager</option>
                    <option>Software Engineer</option>
                    <option>Design / Research</option>
                    <option>Ops / Others</option>
                </select>
                <button type="submit" class="mt-4 inline-flex items-center justify-center rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-500">
                    Kirim akses pertama
                </button>
                <p class="text-xs text-muted-foreground">
                    Dengan mendaftar, Anda setuju menerima email mingguan dan dapat berhenti kapan saja.
                </p>
            </form>
        </div>
    </section>

    <section class="mt-20">
        <h2 class="text-2xl font-semibold tracking-tight text-foreground">Cerita di balik layar</h2>
        <div class="mt-6 grid gap-6 md:grid-cols-3">
            <div class="rounded-3xl border border-border/60 bg-white/70 p-6 shadow-sm transition hover:border-sky-500/50 hover:shadow-lg">
                <h3 class="text-base font-semibold text-foreground">Eksperimen Produk</h3>
                <p class="mt-2 text-sm text-muted-foreground">Catatan eksperimen produk digital untuk menemukan product-market fit dan growth loops yang berkelanjutan.</p>
                <a href="{{ route('blog.archive') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700">
                    Telusuri →
                </a>
            </div>
            <div class="rounded-3xl border border-border/60 bg-white/70 p-6 shadow-sm transition hover:border-sky-500/50 hover:shadow-lg">
                <h3 class="text-base font-semibold text-foreground">Platform Engineering</h3>
                <p class="mt-2 text-sm text-muted-foreground">Blueprint membangun platform internal yang memudahkan tim rilis fitur tanpa drama operasional.</p>
                <a href="{{ route('blog.archive') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700">
                    Lihat blueprint →
                </a>
            </div>
            <div class="rounded-3xl border border-border/60 bg-white/70 p-6 shadow-sm transition hover:border-sky-500/50 hover:shadow-lg">
                <h3 class="text-base font-semibold text-foreground">People & Culture</h3>
                <p class="mt-2 text-sm text-muted-foreground">Bagaimana membangun kultur engineering yang human-friendly sembari menjaga outcome produk.</p>
                <a href="{{ route('blog.archive') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700">
                    Pelajari →
                </a>
            </div>
        </div>
    </section>
@endsection
