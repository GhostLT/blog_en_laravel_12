<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function home(): View
    {
        $featured = Post::query()
            ->published()
            ->featured()
            ->with(['category', 'brand'])
            ->latest('published_at')
            ->take(6)
            ->get();

        $latest = Post::query()
            ->published()
            ->with(['category', 'brand'])
            ->latest('published_at')
            ->take(6)
            ->get();

        $brands = Brand::query()->active()->get();

        return view('blog.home', compact('featured', 'latest', 'brands'));
    }

    public function index(Request $request): View
    {
        $activeCategory = $request->query('categoria');
        $search = $request->query('q');

        $posts = Post::query()
            ->published()
            ->with(['category', 'brand', 'tags'])
            ->when($activeCategory, function ($query) use ($activeCategory) {
                $query->whereHas('category', function ($q) use ($activeCategory) {
                    $q->where('name', $activeCategory)
                        ->orWhere('slug', $activeCategory);
                });
            })
            ->search($search)
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()
            ->whereHas('posts', fn ($q) => $q->published())
            ->orderBy('name')
            ->get();

        $brands = Brand::query()->active()->get();

        return view('blog.index', compact('posts', 'categories', 'activeCategory', 'brands', 'search'));
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with(['category', 'brand', 'tags', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $post->increment('views');

        $related = Post::query()
            ->published()
            ->with(['category', 'brand'])
            ->where('id', '!=', $post->id)
            ->where(function ($q) use ($post) {
                $q->where('category_id', $post->category_id);
                if ($post->brand_id) {
                    $q->orWhere('brand_id', $post->brand_id);
                }
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        $brand = $post->brand;
        $brands = Brand::query()->active()->get();

        return view('blog.show', compact('post', 'related', 'brand', 'brands'));
    }

    public function brand(string $slug): View
    {
        $brand = Brand::query()->active()->where('slug', $slug)->firstOrFail();

        $posts = Post::query()
            ->published()
            ->with(['category', 'brand'])
            ->where(function ($q) use ($brand) {
                $q->where('brand_id', $brand->id)
                    ->orWhere('title', 'like', '%'.$brand->name.'%')
                    ->orWhere('excerpt', 'like', '%'.$brand->name.'%');
            })
            ->latest('published_at')
            ->get();

        $brands = Brand::query()->active()->get();

        return view('blog.brand', compact('brand', 'posts', 'brands'));
    }

    public function about(): View
    {
        $brands = Brand::query()->active()->get();

        return view('blog.about', compact('brands'));
    }
}
