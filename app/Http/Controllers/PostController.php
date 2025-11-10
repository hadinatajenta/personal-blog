<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Keyword;
use App\Models\Post;
use App\Models\PostActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->string('status')->toString() ?: null;
        $search = $request->string('search')->toString() ?: null;

        $postsQuery = Post::query()
            ->with([
                'author:id,name',
                'categories:id,name,slug',
                'keywords:id,name,slug',
            ])
            ->filterStatus($status)
            ->search($search)
            ->orderByDesc(DB::raw('COALESCE(published_at, created_at)'))
            ->orderByDesc('is_featured');

        $posts = $postsQuery
            ->paginate(8)
            ->withQueryString()
            ->through(function (Post $post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'slug' => $post->slug,
                    'excerpt' => $post->excerpt,
                    'status' => $post->status,
                    'is_featured' => $post->is_featured,
                    'read_time_minutes' => $post->read_time_minutes,
                    'published_at' => optional($post->published_at)->toIso8601String(),
                    'scheduled_for' => optional($post->scheduled_for)->toIso8601String(),
                    'categories' => $post->categories->map->only(['id', 'name', 'slug']),
                    'keywords' => $post->keywords->map->only(['id', 'name', 'slug']),
                    'author' => $post->author?->only(['id', 'name']),
                ];
            });

        $metrics = [
            'published' => Post::where('status', 'published')->count(),
            'draft' => Post::where('status', 'draft')->count(),
            'scheduled' => Post::where('status', 'scheduled')->count(),
            'featured' => Post::where('is_featured', true)->count(),
        ];

        $upcoming = Post::query()
            ->where('status', 'scheduled')
            ->orderBy('scheduled_for')
            ->take(3)
            ->get(['id', 'title', 'scheduled_for'])
            ->map(fn (Post $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'scheduled_for' => optional($post->scheduled_for)->toIso8601String(),
            ]);

        $activity = PostActivityLog::query()
            ->with([
                'post:id,title,slug',
                'actor:id,name',
            ])
            ->latest('created_at')
            ->take(10)
            ->get()
            ->map(fn (PostActivityLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'payload' => $log->payload,
                'created_at' => optional($log->created_at)->toIso8601String(),
                'post' => $log->post
                    ? [
                        'id' => $log->post->id,
                        'title' => $log->post->title,
                        'slug' => $log->post->slug,
                    ]
                    : null,
                'actor' => $log->actor
                    ? [
                        'id' => $log->actor->id,
                        'name' => $log->actor->name,
                    ]
                    : null,
            ]);

        return Inertia::render('posts/Articles', [
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
            'posts' => $posts,
            'metrics' => $metrics,
            'upcoming' => $upcoming,
            'categories' => Category::orderBy('name')
                ->get(['id', 'name', 'slug']),
            'keywords' => Keyword::orderBy('name')
                ->get(['id', 'name', 'slug']),
            'activity' => $activity,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('posts/ArticlesCreate', [
            'statusOptions' => [
                ['label' => 'Draft', 'value' => 'draft'],
                ['label' => 'Terjadwal', 'value' => 'scheduled'],
                ['label' => 'Published', 'value' => 'published'],
                ['label' => 'Archived', 'value' => 'archived'],
            ],
            'categories' => Category::orderBy('name')
                ->get(['id', 'name', 'slug']),
            'keywords' => Keyword::orderBy('name')
                ->get(['id', 'name', 'slug']),
            'defaults' => [
                'status' => 'draft',
                'meta' => [
                    'meta_title' => null,
                    'meta_description' => null,
                    'canonical_url' => null,
                    'focus_keyword' => null,
                ],
            ],
        ]);
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        if (array_key_exists('slug', $validated) && filled($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        $meta = $validated['meta'] ?? null;

        if (is_array($meta)) {
            $meta = array_map(
                fn ($value) => is_string($value) ? trim($value) : $value,
                $meta
            );

            $meta = array_filter(
                $meta,
                fn ($value) => ! is_null($value) && $value !== ''
            );
        }

        $validated['meta'] = $meta ?: null;

        $post = DB::transaction(function () use ($validated, $request) {
            $post = Post::create([
                'author_id' => $request->user()->id,
                'title' => $validated['title'],
                'slug' => $validated['slug'] ?? null,
                'excerpt' => $validated['excerpt'] ?? null,
                'content' => $validated['content'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $validated['is_featured'] ?? false,
                'read_time_minutes' => $validated['read_time_minutes'] ?? null,
                'scheduled_for' => $validated['scheduled_for'] ?? null,
                'hero_image_path' => $validated['hero_image_path'] ?? null,
                'meta' => $validated['meta'],
            ]);

            $post->categories()->sync($validated['category_ids'] ?? []);
            $post->keywords()->sync($validated['keyword_ids'] ?? []);

            $this->logActivity($post, 'created');

            return $post;
        });

        return redirect()
            ->route('posts.articles.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $validated = $request->validated();

        if (array_key_exists('slug', $validated)) {
            $validated['slug'] = filled($validated['slug'])
                ? Str::slug($validated['slug'])
                : null;
        }

        if (array_key_exists('meta', $validated) && is_array($validated['meta'])) {
            $validated['meta'] = array_map(
                fn ($value) => is_string($value) ? trim($value) : $value,
                $validated['meta']
            );

            $validated['meta'] = array_filter(
                $validated['meta'],
                fn ($value) => ! is_null($value) && $value !== ''
            ) ?: null;
        }

        DB::transaction(function () use ($post, $validated) {
            $post->fill($validated);
            $post->save();

            if (array_key_exists('category_ids', $validated)) {
                $post->categories()->sync($validated['category_ids'] ?? []);
            }

            if (array_key_exists('keyword_ids', $validated)) {
                $post->keywords()->sync($validated['keyword_ids'] ?? []);
            }

            $this->logActivity($post, 'updated', $validated);
        });

        return redirect()
            ->back()
            ->with('success', 'Artikel diperbarui.');
    }

    public function destroy(Post $post)
    {
        DB::transaction(function () use ($post) {
            $this->logActivity($post, 'deleted');
            $post->delete();
        });

        return redirect()
            ->back()
            ->with('success', 'Artikel dihapus.');
    }

    public function toggleFeatured(Post $post)
    {
        $post->update([
            'is_featured' => ! $post->is_featured,
        ]);

        $this->logActivity($post, $post->is_featured ? 'marked_featured' : 'unmarked_featured');

        return redirect()
            ->back()
            ->with('success', 'Status featured diperbarui.');
    }

    protected function logActivity(Post $post, string $action, ?array $payload = null): void
    {
        PostActivityLog::create([
            'post_id' => $post->id,
            'actor_id' => auth()->id(),
            'action' => $action,
            'payload' => $payload,
            'created_at' => now(),
        ]);
    }
}
