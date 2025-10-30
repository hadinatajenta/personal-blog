<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('meta_description', 'Catatan teknologi modern seputar engineering, produk, dan developer experience.')">
        <meta name="keywords" content="@yield('meta_keywords', 'tech blog, engineering, product, developer experience, AI, cloud native')">
        <meta name="author" content="Eren D. Taufiq">
        <meta name="robots" content="@yield('meta_robots', 'index,follow')">
        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:title" content="@yield('og_title', config('app.name').' — Tech Narratives')">
        <meta property="og:description" content="@yield('og_description', 'Insight praktis tentang teknologi, produk digital, dan pengalaman developer.')">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="@yield('og_image', asset('favicon.ico'))">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('twitter_title', config('app.name').' — Tech Narratives')">
        <meta name="twitter:description" content="@yield('twitter_description', 'Insight praktis tentang teknologi, produk digital, dan pengalaman developer.')">
        <meta name="twitter:image" content="@yield('twitter_image', asset('favicon.ico'))">
        <link rel="canonical" href="{{ url()->current() }}">

        <title>@yield('title', config('app.name').' — Tech Narratives')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

        @vite('resources/css/app.css')

        @stack('head')
    </head>
    <body class="bg-background text-foreground antialiased selection:bg-sky-500/20 selection:text-sky-700">
        <header class="sticky top-0 z-50 border-b border-border/60 bg-white/80 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <a href="{{ route('blog.home') }}" class="text-lg font-semibold tracking-tight text-foreground transition hover:text-sky-600">
                    PersonalBlog<span class="text-sky-500">.tech</span>
                </a>
                @php
                    $navigation = [
                        ['label' => 'Artikel', 'route' => route('blog.archive')],
                        ['label' => 'Tentang', 'route' => route('blog.about')],
                        ['label' => 'Kontak', 'route' => route('blog.contact')],
                    ];
                @endphp
                <nav class="hidden items-center gap-6 text-sm font-medium text-muted-foreground md:flex">
                    @foreach ($navigation as $item)
                        <a href="{{ $item['route'] }}" class="transition hover:text-foreground">{{ $item['label'] }}</a>
                    @endforeach
                    <a href="{{ route('blog.archive') }}" class="rounded-full border border-sky-500/30 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-sky-600 transition hover:border-sky-500 hover:bg-sky-500/10">
                        Langganan Newsletter
                    </a>
                </nav>
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-border/80 text-muted-foreground transition hover:text-foreground md:hidden"
                    aria-label="Toggle navigation"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </header>

        <main class="mx-auto min-h-[70vh] max-w-6xl px-6 py-16">
            @yield('content')
        </main>

        <footer class="border-t border-border/60 bg-white/60 py-12">
            <div class="mx-auto flex max-w-6xl flex-col gap-12 px-6 md:flex-row md:items-start md:justify-between">
                <div class="max-w-sm">
                    <span class="text-lg font-semibold text-foreground">PersonalBlog<span class="text-sky-500">.tech</span></span>
                    <p class="mt-3 text-sm text-muted-foreground">
                        Insight teknologi dengan perspektif produk dan developer experience. Kurasi mingguan langsung ke inbox Anda.
                    </p>
                </div>
                <div class="grid flex-1 grid-cols-1 gap-8 text-sm text-muted-foreground sm:grid-cols-2 md:grid-cols-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground/70">Navigasi</p>
                        <ul class="mt-3 space-y-2">
                            <li><a href="{{ route('blog.home') }}" class="transition hover:text-foreground">Beranda</a></li>
                            <li><a href="{{ route('blog.archive') }}" class="transition hover:text-foreground">Artikel</a></li>
                            <li><a href="{{ route('blog.about') }}" class="transition hover:text-foreground">Tentang</a></li>
                            <li><a href="{{ route('blog.contact') }}" class="transition hover:text-foreground">Kontak</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground/70">Kategori Unggulan</p>
                        <ul class="mt-3 space-y-2">
                            <li><a href="{{ route('blog.archive') }}" class="transition hover:text-foreground">Artificial Intelligence</a></li>
                            <li><a href="{{ route('blog.archive') }}" class="transition hover:text-foreground">Platform Engineering</a></li>
                            <li><a href="{{ route('blog.archive') }}" class="transition hover:text-foreground">Product Strategy</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground/70">Stay in touch</p>
                        <p class="mt-3 text-sm">Dapatkan rangkuman artikel terbaru setiap Jumat.</p>
                        <form class="mt-4 flex gap-2">
                            <input type="email" placeholder="email@anda.com" class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-500">Daftar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="mt-12 border-t border-border/60 py-6">
                <p class="text-center text-xs text-muted-foreground">&copy; {{ now()->year }} PersonalBlog.tech. Semua hak cipta dilindungi.</p>
            </div>
        </footer>

        @stack('scripts')
    </body>
</html>
