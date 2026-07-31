@extends('layouts.admin')

@section('title', $post->exists ? 'Editar publicación' : 'Nueva publicación')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl font-bold text-white">
        {{ $post->exists ? 'Editar publicación' : 'Nueva publicación' }}
    </h1>
    <p class="mt-1 text-sm text-slate-400">
        @if($post->exists)
            <a href="{{ route('admin.posts.index') }}" class="hover:text-amber-300">← Volver al listado</a>
        @else
            Completa los campos y publica cuando esté listo
        @endif
    </p>
</div>

<form method="POST"
      action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      class="grid gap-8 xl:grid-cols-3">
    @csrf
    @if($post->exists)
        @method('PUT')
    @endif

    <div class="space-y-5 xl:col-span-2">
        <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-5 space-y-4">
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Título *</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                       class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-white outline-none focus:border-amber-400/40">
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Slug (URL)</label>
                <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="se-genera-automatico"
                       class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-300 outline-none focus:border-amber-400/40">
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Extracto *</label>
                <textarea name="excerpt" rows="3" required maxlength="500"
                          class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400/40">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Contenido HTML *</label>
                <textarea name="content" rows="18" required
                          class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 font-mono text-sm text-slate-200 outline-none focus:border-amber-400/40">{{ old('content', $post->content) }}</textarea>
                <p class="mt-1 text-xs text-slate-500">Puedes usar HTML: &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;, &lt;strong&gt;, etc.</p>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-5 space-y-4">
            <h2 class="font-display text-lg font-semibold text-white">SEO</h2>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Meta título</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}"
                       class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400/40">
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Meta descripción</label>
                <textarea name="meta_description" rows="2" maxlength="300"
                          class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400/40">{{ old('meta_description', $post->meta_description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="space-y-5">
        <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-5 space-y-4">
            <h2 class="font-display text-lg font-semibold text-white">Publicación</h2>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Estado</label>
                <select name="status" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2.5 text-sm text-white">
                    <option value="draft" @selected(old('status', $post->status) === 'draft')>Borrador</option>
                    <option value="published" @selected(old('status', $post->status) === 'published')>Publicado</option>
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Fecha de publicación</label>
                <input type="datetime-local" name="published_at"
                       value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2.5 text-sm text-white">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-300">
                <input type="checkbox" name="featured" value="1" @checked(old('featured', $post->featured))
                       class="rounded border-white/20 bg-slate-950 text-amber-400">
                Destacar en portada
            </label>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Tiempo de lectura (min)</label>
                <input type="number" name="read_time" min="1" max="120" value="{{ old('read_time', $post->read_time ?: 5) }}"
                       class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2.5 text-sm text-white">
                <p class="mt-1 text-xs text-slate-500">Si lo dejas vacío o editas el contenido, se recalcula solo.</p>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-5 space-y-4">
            <h2 class="font-display text-lg font-semibold text-white">Clasificación</h2>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Categoría *</label>
                <select name="category_id" required class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2.5 text-sm text-white">
                    <option value="">Selecciona…</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Marca (opcional)</label>
                <select name="brand_id" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2.5 text-sm text-white">
                    <option value="">Sin marca</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand_id', $post->brand_id) == $brand->id)>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Estilo de portada</label>
                <select name="image" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2.5 text-sm text-white">
                    @foreach(['compare','milwaukee','dewalt','makita','ryobi','kit','impact','battery'] as $img)
                        <option value="{{ $img }}" @selected(old('image', $post->image ?: 'compare') === $img)>{{ $img }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-300">Tags</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <label class="inline-flex items-center gap-1.5 rounded-full border border-white/10 px-2.5 py-1 text-xs text-slate-300">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                   @checked(in_array($tag->id, old('tags', $selectedTags)))>
                            {{ $tag->name }}
                        </label>
                    @endforeach
                </div>
                <input type="text" name="new_tags" value="{{ old('new_tags') }}" placeholder="Nuevos tags, separados por coma"
                       class="mt-3 w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white outline-none focus:border-amber-400/40">
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-amber-300">
                {{ $post->exists ? 'Guardar cambios' : 'Crear publicación' }}
            </button>
            <a href="{{ route('admin.posts.index') }}" class="rounded-xl border border-white/10 px-5 py-3 text-sm text-slate-300 hover:bg-white/5">
                Cancelar
            </a>
        </div>
    </div>
</form>
@endsection
