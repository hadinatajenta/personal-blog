<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKeywordRequest;
use App\Http\Requests\UpdateKeywordRequest;
use App\Models\Keyword;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KeywordController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString() ?: null;

        $keywords = Keyword::query()
            ->withCount('posts')
            ->when($search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->orderByDesc('posts_count')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Keyword $keyword) => [
                'id' => $keyword->id,
                'name' => $keyword->name,
                'slug' => $keyword->slug,
                'intent' => $keyword->intent,
                'tone' => $keyword->tone,
                'posts_count' => $keyword->posts_count,
            ]);

        return Inertia::render('posts/Keywords', [
            'filters' => [
                'search' => $search,
            ],
            'keywords' => $keywords,
            'topKeywords' => Keyword::withCount('posts')
                ->orderByDesc('posts_count')
                ->take(5)
                ->get([
                    'id',
                    'name',
                    'posts_count',
                ]),
        ]);
    }

    public function store(StoreKeywordRequest $request)
    {
        Keyword::create($request->validated());

        return redirect()
            ->back()
            ->with('success', 'Keyword ditambahkan.');
    }

    public function update(UpdateKeywordRequest $request, Keyword $keyword)
    {
        $keyword->update($request->validated());

        return redirect()
            ->back()
            ->with('success', 'Keyword diperbarui.');
    }

    public function destroy(Keyword $keyword)
    {
        DB::transaction(function () use ($keyword) {
            $keyword->posts()->detach();
            $keyword->delete();
        });

        return redirect()
            ->back()
            ->with('success', 'Keyword dihapus.');
    }
}
