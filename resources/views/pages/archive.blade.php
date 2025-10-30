@extends('layouts.blog')

@section('title', 'Arsip Artikel — PersonalBlog.tech')
@section('meta_description', 'Kumpulan artikel bertema teknologi, produk digital, dan developer experience yang pernah dipublikasikan.')

@section('content')
    <section class="mx-auto max-w-4xl">
        <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">Arsip Artikel</h1>
        <p class="mt-4 text-base text-muted-foreground">
            Telusuri seluruh artikel berdasarkan tahun rilis. Gunakan arsip ini untuk menemukan insight yang sesuai dengan fase produk atau tim Anda.
        </p>

        <div class="mt-10 space-y-12">
            @forelse ($archives as $year => $posts)
                <div id="{{ \Illuminate\Support\Str::slug($year) }}">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full border border-sky-500/40 bg-sky-500/10 text-base font-semibold text-sky-600">{{ $year }}</span>
                        <h2 class="text-xl font-semibold text-foreground">Rilisan {{ $year }}</h2>
                    </div>
                    <div class="mt-6 space-y-6">
                        @foreach ($posts as $post)
                            <article class="flex flex-col gap-3 rounded-3xl border border-border/60 bg-white/70 p-6 shadow-sm transition hover:border-sky-500/40 hover:shadow-lg">
                                <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-wide text-sky-600">
                                    @foreach ($post['tags'] as $tag)
                                        <span class="rounded-full bg-sky-500/10 px-3 py-1">{{ $tag }}</span>
                                    @endforeach
                                </div>
                                <h3 class="text-lg font-semibold text-foreground">
                                    <a href="{{ route('blog.article', $post['slug']) }}" class="transition hover:text-sky-600">
                                        {{ $post['title'] }}
                                    </a>
                                </h3>
                                <p class="text-sm text-muted-foreground">{{ $post['excerpt'] }}</p>
                                <div class="flex items-center gap-3 text-xs text-muted-foreground">
                                    <time datetime="{{ $post['published_at']->toDateString() }}">
                                        {{ $post['published_at']->translatedFormat('d M Y') }}
                                    </time>
                                    <span class="h-1 w-1 rounded-full bg-muted-foreground/40"></span>
                                    <span>{{ $post['reading_time'] }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-border/60 bg-white/70 p-8 text-center text-sm text-muted-foreground shadow-sm">
                    Belum ada artikel dalam arsip.
                </p>
            @endforelse
        </div>
    </section>
@endsection
