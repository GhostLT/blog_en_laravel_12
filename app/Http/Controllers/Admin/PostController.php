<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with(['category', 'brand', 'author'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $term) => $q->search($term))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post([
                'status' => Post::STATUS_DRAFT,
                'image' => 'compare',
                'featured' => false,
            ]),
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->active()->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'selectedTags' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Post::uniqueSlug($data['slug'] ?: $data['title']);

        $post = Post::query()->create($data);
        $post->tags()->sync($this->resolveTagIds($request));

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('success', 'Publicación creada correctamente.');
    }

    public function edit(Post $post): View
    {
        $post->load('tags');

        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->active()->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'selectedTags' => $post->tags->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post);
        $data['slug'] = Post::uniqueSlug($data['slug'] ?: $data['title'], $post->id);

        $post->update($data);
        $post->tags()->sync($this->resolveTagIds($request));

        return redirect()
            ->route('admin.posts.edit', $post)
            ->with('success', 'Publicación actualizada.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Publicación eliminada.');
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'image' => ['required', 'string', 'max:50'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:120'],
            'featured' => ['sometimes', 'boolean'],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'new_tags' => ['nullable', 'string', 'max:500'],
        ]);

        $data = collect($validated)->except(['tags', 'new_tags'])->all();

        $data['featured'] = $request->boolean('featured');
        $data['brand_id'] = $data['brand_id'] ?: null;
        $data['published_at'] = $data['published_at'] ?? (
            $data['status'] === Post::STATUS_PUBLISHED
                ? ($post?->published_at ?? now())
                : $post?->published_at
        );

        if (blank($data['meta_title'])) {
            $data['meta_title'] = $data['title'];
        }
        if (blank($data['meta_description'])) {
            $data['meta_description'] = Str::limit($data['excerpt'], 160);
        }

        return $data;
    }

    /** @return list<int> */
    private function resolveTagIds(Request $request): array
    {
        $ids = collect($request->input('tags', []))->map(fn ($id) => (int) $id)->all();

        $newTags = collect(explode(',', (string) $request->input('new_tags', '')))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->unique();

        foreach ($newTags as $name) {
            $tag = Tag::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
            $ids[] = $tag->id;
        }

        return array_values(array_unique($ids));
    }
}
