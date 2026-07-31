<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'posts' => Post::query()->count(),
                'published' => Post::query()->published()->count(),
                'drafts' => Post::query()->where('status', Post::STATUS_DRAFT)->count(),
                'views' => (int) Post::query()->sum('views'),
                'categories' => Category::query()->count(),
                'brands' => Brand::query()->count(),
                'tags' => Tag::query()->count(),
            ],
            'recent' => Post::query()
                ->with(['category', 'brand'])
                ->latest()
                ->take(8)
                ->get(),
            'top' => Post::query()
                ->published()
                ->orderByDesc('views')
                ->take(5)
                ->get(),
        ]);
    }
}
