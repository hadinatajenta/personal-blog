<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Keyword;
use App\Models\Post;
use App\Models\PostActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'hadinatajenta122@gmail.com'],
            [
                'name' => 'Hadinata Jenta',
                'password' => Hash::make('12345678'),
            ],
        );

        $categories = collect([
            [
                'name' => 'Growth Marketing',
                'slug' => 'growth-marketing',
                'description' => 'Strategi akuisisi dan retensi untuk mempercepat pertumbuhan produk.',
                'display_order' => 1,
            ],
            [
                'name' => 'Content Ops',
                'slug' => 'content-ops',
                'description' => 'Sistem dan workflow untuk produksi konten berkualitas secara konsisten.',
                'display_order' => 2,
            ],
            [
                'name' => 'Product Experiment',
                'slug' => 'product-experiment',
                'description' => 'Eksperimen produk dan analitik untuk memahami perilaku pengguna.',
                'display_order' => 3,
            ],
        ])->mapWithKeys(function (array $attributes) {
            $category = Category::updateOrCreate(
                ['slug' => $attributes['slug']],
                [
                    'name' => $attributes['name'],
                    'description' => $attributes['description'],
                    'display_order' => $attributes['display_order'],
                    'is_active' => true,
                ],
            );

            return [$attributes['slug'] => $category];
        });

        $keywords = collect([
            [
                'name' => 'Content Marketing',
                'slug' => 'content-marketing',
                'intent' => 'informational',
                'tone' => 'strategic',
            ],
            [
                'name' => 'Keyword Research',
                'slug' => 'keyword-research',
                'intent' => 'informational',
                'tone' => 'practical',
            ],
            [
                'name' => 'SEO',
                'slug' => 'seo',
                'intent' => 'informational',
                'tone' => 'analytical',
            ],
            [
                'name' => 'Email Marketing',
                'slug' => 'email-marketing',
                'intent' => 'transactional',
                'tone' => 'conversational',
            ],
        ])->mapWithKeys(function (array $attributes) {
            $keyword = Keyword::updateOrCreate(
                ['slug' => $attributes['slug']],
                [
                    'name' => $attributes['name'],
                    'intent' => $attributes['intent'],
                    'tone' => $attributes['tone'],
                ],
            );

            return [$attributes['slug'] => $keyword];
        });

        $posts = [
            [
                'title' => 'Strategi Konten Evergreen untuk 2024',
                'slug' => 'strategi-konten-evergreen-2024',
                'excerpt' => 'Framework langkah demi langkah untuk membangun konten evergreen yang tetap relevan sepanjang tahun.',
                'content' => '<p>Strategi konten evergreen memastikan setiap investasi tulisan terus memberikan traffic jangka panjang. Artikel ini mengurai riset, produksi, dan distribusi yang berkelanjutan.</p>',
                'status' => 'published',
                'is_featured' => true,
                'read_time_minutes' => 8,
                'published_at' => Carbon::now()->subDays(7),
                'categories' => ['growth-marketing'],
                'keywords' => ['content-marketing', 'seo'],
                'meta' => [
                    'meta_title' => 'Strategi Konten Evergreen 2024',
                    'meta_description' => 'Pelajari framework konten evergreen untuk menjaga traffic organik tetap stabil.',
                ],
            ],
            [
                'title' => 'Membangun Library Keyword Internal',
                'slug' => 'membangun-library-keyword-internal',
                'excerpt' => 'Sistem sederhana untuk mengumpulkan keyword riset dan memetakan intent pengguna.',
                'content' => '<p>Menyusun library keyword internal memudahkan tim konten menemukan peluang baru dan mengukur performa SERP secara teratur.</p>',
                'status' => 'scheduled',
                'scheduled_for' => Carbon::now()->addDays(3)->setTime(9, 0),
                'read_time_minutes' => 6,
                'categories' => ['content-ops'],
                'keywords' => ['keyword-research'],
                'meta' => [
                    'meta_title' => 'Library Keyword Internal',
                    'meta_description' => 'Template dan proses membangun library keyword untuk tim konten.',
                ],
            ],
            [
                'title' => 'Playbook Distribusi Newsletter Mingguan',
                'slug' => 'playbook-distribusi-newsletter-mingguan',
                'excerpt' => 'Checklist distribusi newsletter agar engagement subscriber terus meningkat.',
                'content' => '<p>Newsletter tetap efektif jika distribusi berjalan konsisten. Playbook ini merangkum kanal, timeline, dan template evaluasi mingguan.</p>',
                'status' => 'draft',
                'read_time_minutes' => 5,
                'categories' => ['growth-marketing', 'content-ops'],
                'keywords' => ['email-marketing'],
                'meta' => [
                    'meta_title' => 'Playbook Distribusi Newsletter',
                    'meta_description' => 'Langkah praktis menyebarkan newsletter mingguan dengan efektif.',
                ],
            ],
        ];

        foreach ($posts as $data) {
            $post = Post::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'author_id' => $user->id,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => $data['content'],
                    'status' => $data['status'],
                    'is_featured' => $data['is_featured'] ?? false,
                    'read_time_minutes' => $data['read_time_minutes'] ?? null,
                    'hero_image_path' => $data['hero_image_path'] ?? null,
                    'scheduled_for' => $data['scheduled_for'] ?? null,
                    'published_at' => $data['published_at'] ?? null,
                    'meta' => $data['meta'] ?? null,
                ],
            );

            $post->categories()->sync(
                collect($data['categories'] ?? [])
                    ->map(fn (string $slug) => $categories[$slug]->id ?? null)
                    ->filter()
                    ->all(),
            );

            $post->keywords()->sync(
                collect($data['keywords'] ?? [])
                    ->map(fn (string $slug) => $keywords[$slug]->id ?? null)
                    ->filter()
                    ->all(),
            );

            PostActivityLog::updateOrCreate(
                [
                    'post_id' => $post->id,
                    'action' => 'created',
                ],
                [
                    'actor_id' => $user->id,
                    'payload' => [
                        'title' => $post->title,
                        'status' => $post->status,
                    ],
                    'created_at' => $post->created_at ?? Carbon::now(),
                ],
            );

            if ($post->status === 'published' && $post->published_at) {
                PostActivityLog::updateOrCreate(
                    [
                        'post_id' => $post->id,
                        'action' => 'published',
                    ],
                    [
                        'actor_id' => $user->id,
                        'payload' => [
                            'published_at' => $post->published_at->toIso8601String(),
                        ],
                        'created_at' => $post->published_at,
                    ],
                );
            }

            if ($post->status === 'scheduled' && $post->scheduled_for) {
                PostActivityLog::updateOrCreate(
                    [
                        'post_id' => $post->id,
                        'action' => 'scheduled',
                    ],
                    [
                        'actor_id' => $user->id,
                        'payload' => [
                            'scheduled_for' => $post->scheduled_for->toIso8601String(),
                        ],
                        'created_at' => $post->scheduled_for->copy()->subMinutes(30),
                    ],
                );
            }
        }
    }
}
