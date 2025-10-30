<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $featuredPost = [
            'title' => 'Merancang Infrastruktur AI yang Tangguh untuk Startup Teknologi',
            'slug' => 'merancang-infrastruktur-ai-yang-tangguh-untuk-startup-teknologi',
            'excerpt' => 'Panduan praktis menyusun arsitektur AI masa kini—dari fondasi data, pemodelan, sampai orkestrasi workloads di cloud native.',
            'author' => 'Eren D. Taufiq',
            'published_at' => now()->subDays(2),
            'reading_time' => '8 menit baca',
            'tags' => ['AI Infrastructure', 'Cloud Native', 'DevOps'],
            'cover_image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80',
        ];

        $latestPosts = collect($this->samplePosts())
            ->sortByDesc('published_at')
            ->take(6)
            ->values()
            ->all();

        $spotlightTopics = [
            [
                'title' => 'Engineering Leadership',
                'description' => 'Skalakan tim dan proses engineering tanpa kehilangan kultur produk.',
            ],
            [
                'title' => 'Product Thinking',
                'description' => 'Dari discovery hingga delivery—framework berpikir produk yang grounded.',
            ],
            [
                'title' => 'Developer Experience',
                'description' => 'Refactor toolchain agar developer produktif dan happy.',
            ],
        ];

        return view('pages.home', [
            'featuredPost' => $featuredPost,
            'latestPosts' => $latestPosts,
            'spotlightTopics' => $spotlightTopics,
        ]);
    }

    public function show(string $slug)
    {
        $post = collect($this->samplePosts())->firstWhere('slug', $slug);

        abort_if(is_null($post), 404);

        $relatedPosts = collect($this->samplePosts())
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('pages.article', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function archive()
    {
        $archives = collect($this->samplePosts())
            ->groupBy(function ($post) {
                return $post['published_at']->format('Y');
            })
            ->map(fn ($posts) => $posts->sortByDesc('published_at')->values()->all())
            ->sortKeysDesc()
            ->all();

        return view('pages.archive', [
            'archives' => $archives,
        ]);
    }

    public function about()
    {
        $timeline = [
            [
                'year' => '2024',
                'title' => 'Membangun Personal Blog Tech',
                'description' => 'Meracik ulang portfolio menjadi publikasi yang menampung insight dari eksperimen AI, developer tooling, dan product research.',
            ],
            [
                'year' => '2021',
                'title' => 'Lead Engineer @ Scale-up',
                'description' => 'Mempercepat tim platform dengan menerapkan self-serve infra serta observability terpadu.',
            ],
            [
                'year' => '2018',
                'title' => 'Masuk Dunia Product & DX',
                'description' => 'Menggabungkan desain UX dengan backend engineering saat membantu startup SaaS lokal.',
            ],
        ];

        return view('pages.about', [
            'timeline' => $timeline,
        ]);
    }

    public function contact()
    {
        $preferredChannels = [
            [
                'label' => 'Email',
                'value' => 'hello@personalblog.dev',
                'href' => 'mailto:hello@personalblog.dev',
                'description' => 'Kirim pitch kolaborasi, undangan talk, atau pertanyaan mendalam seputar produk & engineering.',
            ],
            [
                'label' => 'LinkedIn',
                'value' => 'linkedin.com/in/erendt',
                'href' => 'https://linkedin.com/in/erendt',
                'description' => 'Koneksi profesional dan update singkat tentang eksperimen terbaru.',
            ],
            [
                'label' => 'GitHub',
                'value' => 'github.com/erendt',
                'href' => 'https://github.com/erendt',
                'description' => 'Lihat kode sumber side project dan kontribusi open source.',
            ],
        ];

        return view('pages.contact', [
            'preferredChannels' => $preferredChannels,
        ]);
    }

    /**
     * Sample post fixtures to drive the Blade templates.
     *
     * @return array<int, array<string, mixed>>
     */
    private function samplePosts(): array
    {
        return [
            [
                'title' => 'Menerapkan Edge Functions untuk API Real-time',
                'slug' => 'menerapkan-edge-functions-untuk-api-real-time',
                'excerpt' => 'Edge computing bukan sekadar buzzword—ini cara praktis menurunkan latency API real-time Anda tanpa memelihara cluster besar.',
                'author' => 'Eren D. Taufiq',
                'published_at' => now()->subDays(5),
                'reading_time' => '6 menit baca',
                'tags' => ['Edge', 'Serverless', 'Latency'],
                'cover_image' => 'https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?auto=format&fit=crop&w=1600&q=80',
                'content' => $this->markdownStub(),
            ],
            [
                'title' => 'Checklist Observability untuk Microservices yang Sehat',
                'slug' => 'checklist-observability-untuk-microservices-yang-sehat',
                'excerpt' => 'Dari tracing hingga SLO—ini panduan menyusun observability stack yang benar-benar terpakai oleh engineer Anda.',
                'author' => 'Eren D. Taufiq',
                'published_at' => now()->subDays(12),
                'reading_time' => '10 menit baca',
                'tags' => ['Observability', 'SRE'],
                'cover_image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80',
                'content' => $this->markdownStub(),
            ],
            [
                'title' => 'Design System untuk Dokumentasi API Developer',
                'slug' => 'design-system-untuk-dokumentasi-api-developer',
                'excerpt' => 'Dokumentasi API yang mudah dipakai developer memerlukan layout, komponen, serta micro-interaction yang konsisten.',
                'author' => 'Eren D. Taufiq',
                'published_at' => now()->subDays(20),
                'reading_time' => '7 menit baca',
                'tags' => ['Design Systems', 'Developer Experience'],
                'cover_image' => 'https://images.unsplash.com/photo-1517430816045-df4b7de11d1d?auto=format&fit=crop&w=1600&q=80',
                'content' => $this->markdownStub(),
            ],
            [
                'title' => 'Meningkatkan Time-to-First-Byte dengan Caching Terukur',
                'slug' => 'meningkatkan-time-to-first-byte-dengan-caching-terukur',
                'excerpt' => 'Optimasi caching bukan hanya memasang Redis—ini strategi staging, invalidation, dan metrics yang relevan.',
                'author' => 'Eren D. Taufiq',
                'published_at' => now()->subDays(28),
                'reading_time' => '9 menit baca',
                'tags' => ['Performance', 'Caching', 'Backend'],
                'cover_image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1600&q=80',
                'content' => $this->markdownStub(),
            ],
            [
                'title' => 'Strategi Content Ops untuk Tim Engineering',
                'slug' => 'strategi-content-ops-untuk-tim-engineering',
                'excerpt' => 'Content ops membantu tim tech mendistribusikan insight ke blog, newsletter, hingga talk dengan pipeline yang rapi.',
                'author' => 'Eren D. Taufiq',
                'published_at' => now()->subDays(34),
                'reading_time' => '5 menit baca',
                'tags' => ['Content Ops', 'Workflow'],
                'cover_image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80',
                'content' => $this->markdownStub(),
            ],
            [
                'title' => 'Menilai Kesiapan Tim untuk Platform Engineering',
                'slug' => 'menilai-kesiapan-tim-untuk-platform-engineering',
                'excerpt' => 'Platform engineering bukan solusi universal—identifikasi sinyal kesiapan organisasi sebelum berinvestasi besar.',
                'author' => 'Eren D. Taufiq',
                'published_at' => now()->subDays(48),
                'reading_time' => '11 menit baca',
                'tags' => ['Platform Engineering', 'Team Culture'],
                'cover_image' => 'https://images.unsplash.com/photo-1523475472560-d2df97ec485c?auto=format&fit=crop&w=1600&q=80',
                'content' => $this->markdownStub(),
            ],
        ];
    }

    /**
     * Provide placeholder content for article templates.
     */
    private function markdownStub(): string
    {
        return Str::markdown(<<<'MD'
## Kenapa topik ini penting

Industri teknologi bergerak cepat. Dengan fondasi engineering yang modern, tim dapat merilis produk lebih sering tanpa mengorbankan stabilitas.

## Apa saja yang kita bahas

- **Strategi** — kerangka berpikir yang bisa dipakai ulang.
- **Implementasi** — contoh arsitektur dan tooling.
- **People** — bagaimana menyelaraskan tim lintas fungsi.

## Takeaway praktis

Mulai dari eksperimen kecil, ukur dampaknya, baru skalakan. Dokumentasikan prosesnya agar bisa dibagikan kembali kepada komunitas.
MD);
    }
}
