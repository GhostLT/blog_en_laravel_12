<?php

namespace Database\Seeders;

use App\Data\BlogContent;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->firstOrCreate(
            ['email' => 'admin@toolwire.test'],
            [
                'name' => 'Admin ToolWire',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $sort = 0;
        foreach (BlogContent::brands() as $data) {
            Brand::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'tagline' => $data['tagline'],
                    'color' => $data['color'],
                    'accent' => $data['accent'],
                    'summary' => $data['summary'],
                    'strengths' => $data['strengths'],
                    'best_for' => $data['best_for'],
                    'price_level' => $data['price_level'],
                    'score' => $data['score'],
                    'is_active' => true,
                    'sort_order' => $sort++,
                ]
            );
        }

        $categoryMap = [];
        foreach (['Comparativas', 'Marcas', 'Guías', 'Técnica'] as $name) {
            $category = Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => "Artículos de {$name} para electricistas",
                ]
            );
            $categoryMap[$name] = $category->id;
        }

        $tagNames = [
            'baterías', 'obra', 'kit', 'comparativa', 'ergonomía',
            'presupuesto', 'M18', '20V MAX', 'LXT', 'One+',
        ];
        $tags = collect($tagNames)->mapWithKeys(function (string $name) {
            $tag = Tag::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );

            return [$name => $tag->id];
        });

        foreach (BlogContent::posts() as $data) {
            $brandId = null;
            if (! empty($data['brand'])) {
                $brandId = Brand::query()->where('slug', $data['brand'])->value('id');
            }

            $post = Post::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $author->id,
                    'category_id' => $categoryMap[$data['category']] ?? $categoryMap['Guías'],
                    'brand_id' => $brandId,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => $data['content'],
                    'image' => $data['image'] ?? 'compare',
                    'read_time' => $data['read_time'] ?? 5,
                    'featured' => (bool) ($data['featured'] ?? false),
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => Carbon::parse($data['date']),
                    'meta_title' => $data['title'],
                    'meta_description' => Str::limit($data['excerpt'], 160),
                ]
            );

            $relatedTags = match ($data['category']) {
                'Comparativas' => ['comparativa', 'baterías', 'kit'],
                'Marcas' => ['obra', 'baterías'],
                'Guías' => ['kit', 'obra'],
                'Técnica' => ['baterías', 'obra'],
                default => ['obra'],
            };

            if (! empty($data['brand'])) {
                $brandTag = match ($data['brand']) {
                    'milwaukee' => 'M18',
                    'dewalt' => '20V MAX',
                    'makita' => 'LXT',
                    'ryobi' => 'One+',
                    default => null,
                };
                if ($brandTag) {
                    $relatedTags[] = $brandTag;
                }
            }

            $post->tags()->sync(
                collect($relatedTags)
                    ->map(fn ($name) => $tags[$name] ?? null)
                    ->filter()
                    ->unique()
                    ->values()
                    ->all()
            );
        }
    }
}
