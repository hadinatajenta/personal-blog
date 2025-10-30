@extends('layouts.blog')

@section('title', 'Tentang — PersonalBlog.tech')
@section('meta_description', 'Mengenal latar belakang penulis serta misi personal blog bertema teknologi, produk digital, dan developer experience.')

@section('content')
    <section class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">Tentang PersonalBlog.tech</h1>
        <p class="mt-4 text-base text-muted-foreground">
            Blog ini saya bangun sebagai ruang dokumentasi eksperimen produk dan engineering. Setiap minggu saya berbagi temuan yang dapat membantu founder,
            product manager, dan engineer mengambil keputusan yang lebih informasional.
        </p>
        <div class="mt-10 rounded-3xl border border-border/60 bg-white/80 p-8 shadow-sm">
            <h2 class="text-lg font-semibold text-foreground">Misi</h2>
            <p class="mt-3 text-sm text-muted-foreground">
                Menghubungkan disiplin produk, engineering, dan pengalaman developer melalui insight yang dapat langsung diaplikasikan.
            </p>
            <ul class="mt-6 space-y-4 text-sm text-muted-foreground">
                <li class="flex gap-3">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 flex-none rounded-full bg-sky-500"></span>
                    <span>Membantu tim teknologi merancang fondasi arsitektur yang scalable dan human-friendly.</span>
                </li>
                <li class="flex gap-3">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 flex-none rounded-full bg-sky-500"></span>
                    <span>Menyederhanakan pengambilan keputusan produk dengan framework teruji.</span>
                </li>
                <li class="flex gap-3">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 flex-none rounded-full bg-sky-500"></span>
                    <span>Menguatkan budaya belajar di komunitas teknologi Indonesia.</span>
                </li>
            </ul>
        </div>

        <section class="mt-12">
            <h2 class="text-lg font-semibold text-foreground">Perjalanan Singkat</h2>
            <div class="mt-6 space-y-6 border-l-2 border-sky-500/60 pl-6">
                @foreach ($timeline as $item)
                    <div class="relative rounded-3xl border border-border/60 bg-white/70 p-6 shadow-sm">
                        <span class="absolute -left-[38px] flex h-8 w-8 items-center justify-center rounded-full border border-sky-500/40 bg-sky-500/10 text-sm font-semibold text-sky-600">
                            {{ $item['year'] }}
                        </span>
                        <h3 class="text-base font-semibold text-foreground">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mt-12 rounded-3xl border border-border/60 bg-white/80 p-8 shadow-sm">
            <h2 class="text-lg font-semibold text-foreground">Kolaborasi</h2>
            <p class="mt-3 text-sm text-muted-foreground">
                Saya terbuka untuk sesi mentoring, workshop in-house, atau kolaborasi konten seputar strategi produk, platform engineering, dan developer experience.
                Kirimkan ide Anda melalui halaman kontak.
            </p>
            <a href="{{ route('blog.contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-sky-600 transition hover:text-sky-700">
                Hubungi saya →
            </a>
        </section>
    </section>
@endsection
