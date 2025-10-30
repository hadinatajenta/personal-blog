@extends('layouts.blog')

@section('title', 'Kontak — PersonalBlog.tech')
@section('meta_description', 'Terhubung dengan penulis untuk kolaborasi, konsultasi, atau diskusi seputar teknologi dan produk digital.')

@section('content')
    <section class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">Kontak</h1>
        <p class="mt-4 text-base text-muted-foreground">
            Kirim pesan untuk kolaborasi, mentoring, atau pertanyaan mendalam. Saya akan merespon dalam 1–2 hari kerja.
        </p>

        <div class="mt-10 grid gap-8 md:grid-cols-[1fr_1.2fr]">
            <aside class="space-y-6 rounded-3xl border border-border/60 bg-white/70 p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-foreground">Preferensi Kanal</h2>
                <p class="text-sm text-muted-foreground">
                    Pilih kanal yang paling sesuai dengan kebutuhan Anda. Untuk proposal terstruktur, email tetap pilihan terbaik.
                </p>
                <div class="space-y-4">
                    @foreach ($preferredChannels as $channel)
                        <div class="rounded-2xl border border-border/60 p-5 transition hover:border-sky-500/40">
                            <p class="text-sm font-semibold text-foreground">{{ $channel['label'] }}</p>
                            <p class="mt-2 text-sm">
                                <a href="{{ $channel['href'] }}" class="text-sky-600 transition hover:text-sky-700">
                                    {{ $channel['value'] }}
                                </a>
                            </p>
                            <p class="mt-2 text-xs text-muted-foreground">{{ $channel['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </aside>

            <form class="flex flex-col gap-5 rounded-3xl border border-border/60 bg-white/80 p-8 shadow-sm">
                <div>
                    <label for="name" class="text-sm font-semibold text-foreground">Nama</label>
                    <input id="name" type="text" placeholder="Nama lengkap" class="mt-2 w-full rounded-xl border border-border bg-white px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30">
                </div>
                <div>
                    <label for="email" class="text-sm font-semibold text-foreground">Email</label>
                    <input id="email" type="email" placeholder="email@perusahaan.com" class="mt-2 w-full rounded-xl border border-border bg-white px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30">
                </div>
                <div>
                    <label for="topic" class="text-sm font-semibold text-foreground">Topik</label>
                    <select id="topic" class="mt-2 w-full rounded-xl border border-border bg-white px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30">
                        <option>Kolaborasi Konten</option>
                        <option>Mentoring / Coaching</option>
                        <option>Workshop / Training</option>
                        <option>Konsultasi Produk / Engineering</option>
                        <option>Lainnya</option>
                    </select>
                </div>
                <div>
                    <label for="message" class="text-sm font-semibold text-foreground">Pesan</label>
                    <textarea id="message" rows="5" placeholder="Ceritakan kebutuhan atau ide Anda..." class="mt-2 w-full rounded-xl border border-border bg-white px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30"></textarea>
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-500">
                    Kirim Pesan
                </button>
                <p class="text-xs text-muted-foreground">Form ini placeholder. Integrasikan dengan form handler favorit Anda untuk menerima pesan secara real-time.</p>
            </form>
        </div>
    </section>
@endsection
