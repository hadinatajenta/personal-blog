@extends('layouts.blog')

@section('title', $post['title'].' — PersonalBlog.tech')
@section('meta_description', $post['excerpt'])
@section('meta_keywords', collect($post['tags'])->implode(', '))
@section('og_type', 'article')
@section('og_title', $post['title'])
@section('og_description', $post['excerpt'])
@section('og_image', $post['cover_image'])
@section('twitter_title', $post['title'])
@section('twitter_description', $post['excerpt'])
@section('twitter_image', $post['cover_image'])

@section('content')
    <article class="mx-auto max-w-3xl">
        <header class="flex flex-col gap-6">
            <a href="{{ route('blog.home') }}" class="inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-sky-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19 3 12l7-7M3 12h18" />
                </svg>
                Kembali ke beranda
            </a>
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-wide text-sky-600">
                    @foreach ($post['tags'] as $tag)
                        <span class="rounded-full bg-sky-500/10 px-3 py-1">{{ $tag }}</span>
                    @endforeach
                </div>
                <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">{{ $post['title'] }}</h1>
                <p class="text-base text-muted-foreground">{{ $post['excerpt'] }}</p>
                <div class="flex flex-wrap items-center gap-3 text-sm text-muted-foreground">
                    <span>{{ $post['author'] }}</span>
                    <span class="h-1 w-1 rounded-full bg-muted-foreground/40"></span>
                    <time datetime="{{ $post['published_at']->toDateString() }}">
                        {{ $post['published_at']->translatedFormat('d F Y') }}
                    </time>
                    <span class="h-1 w-1 rounded-full bg-muted-foreground/40"></span>
                    <span>{{ $post['reading_time'] }}</span>
                </div>
            </div>
            <figure class="overflow-hidden rounded-3xl border border-border/60">
                <img
                    src="{{ $post['cover_image'] }}"
                    alt="{{ $post['title'] }}"
                    class="h-72 w-full object-cover md:h-96"
                    loading="lazy"
                >
            </figure>
        </header>

        <div class="prose prose-slate mt-10 max-w-none">
            {!! $post['content'] !!}
        </div>
    </article>

    <aside class="mx-auto mt-20 max-w-5xl rounded-3xl border border-border/60 bg-white/70 p-8 shadow-sm">
        <h2 class="text-lg font-semibold tracking-tight text-foreground">Artikel terkait</h2>
        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @foreach ($relatedPosts as $related)
                <article class="flex h-full flex-col rounded-2xl border border-border/60 bg-white/60 p-6 shadow-sm transition hover:border-sky-500/50 hover:shadow-lg">
                    <h3 class="text-base font-semibold text-foreground transition hover:text-sky-600">
                        <a href="{{ route('blog.article', $related['slug']) }}">
                            {{ $related['title'] }}
                        </a>
                    </h3>
                    <p class="mt-3 text-sm text-muted-foreground">{{ $related['excerpt'] }}</p>
                    <div class="mt-6 flex items-center gap-2 text-xs text-muted-foreground">
                        <time datetime="{{ $related['published_at']->toDateString() }}">
                            {{ $related['published_at']->translatedFormat('d M Y') }}
                        </time>
                        <span class="h-1 w-1 rounded-full bg-muted-foreground/40"></span>
                        <span>{{ $related['reading_time'] }}</span>
                    </div>
                    <a href="{{ route('blog.article', $related['slug']) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700">
                        Baca →
                    </a>
                </article>
            @endforeach
        </div>
    </aside>
@endsection
