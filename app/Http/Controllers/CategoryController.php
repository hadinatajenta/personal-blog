<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString() ?: null;

        $categories = Category::query()
            ->withCount('posts')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderByDesc('posts_count')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'display_order' => $category->display_order,
                'is_active' => $category->is_active,
                'posts_count' => $category->posts_count,
            ]);

        $totalActive = Category::where('is_active', true)->count();
        $totalPosts = Category::withCount('posts')->get()->sum('posts_count');

        return Inertia::render('posts/Categories', [
            'filters' => [
                'search' => $search,
            ],
            'categories' => $categories,
            'stats' => [
                'total_active' => $totalActive,
                'total_posts' => $totalPosts,
            ],
        ]);
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()
            ->back()
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()
            ->back()
            ->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        DB::transaction(function () use ($category) {
            $category->posts()->detach();
            $category->delete();
        });

        return redirect()
            ->back()
            ->with('success', 'Kategori dihapus.');
    }
}
