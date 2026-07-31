<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $brands = Brand::query()
            ->withCount(['posts', 'publishedPosts'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.brands.index', compact('brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Brand::query()->create($data);

        return back()->with('success', 'Marca creada.');
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->validated($request, $brand));

        return back()->with('success', 'Marca actualizada.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->posts()->exists()) {
            return back()->with('error', 'No se puede eliminar: tiene publicaciones asociadas.');
        }

        $brand->delete();

        return back()->with('success', 'Marca eliminada.');
    }

    private function validated(Request $request, ?Brand $brand = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'color' => ['required', 'string', 'max:20'],
            'summary' => ['nullable', 'string'],
            'best_for' => ['nullable', 'string', 'max:150'],
            'price_level' => ['nullable', 'string', 'max:80'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'strengths_text' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'tagline' => $data['tagline'] ?? null,
            'color' => $data['color'],
            'summary' => $data['summary'] ?? null,
            'best_for' => $data['best_for'] ?? null,
            'price_level' => $data['price_level'] ?? null,
            'score' => $data['score'] ?? 0,
            'strengths' => collect(preg_split('/\r\n|\r|\n/', (string) ($data['strengths_text'] ?? '')))
                ->map(fn ($line) => trim($line))
                ->filter()
                ->values()
                ->all(),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $data['sort_order'] ?? ($brand?->sort_order ?? 0),
        ];
    }
}
