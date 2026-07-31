@extends('layouts.admin')

@section('title', 'Categorías')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl font-bold text-white">Categorías</h1>
    <p class="mt-1 text-sm text-slate-400">Organiza tus publicaciones por tema</p>
</div>

<div class="grid gap-8 lg:grid-cols-2">
    <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-5">
        <h2 class="font-display text-lg font-semibold text-white">Nueva categoría</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-4 space-y-3">
            @csrf
            <input type="text" name="name" placeholder="Nombre" required
                   class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-2.5 text-sm text-white">
            <input type="text" name="description" placeholder="Descripción (opcional)"
                   class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-2.5 text-sm text-white">
            <button class="rounded-xl bg-amber-400 px-4 py-2 text-sm font-bold text-slate-950">Crear</button>
        </form>
    </div>

    <div class="space-y-3">
        @foreach($categories as $category)
            <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-4">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-2">
                    @csrf
                    @method('PUT')
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 space-y-2">
                            <input type="text" name="name" value="{{ $category->name }}" required
                                   class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-sm font-medium text-white">
                            <input type="text" name="description" value="{{ $category->description }}"
                                   class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-xs text-slate-300">
                            <div class="text-xs text-slate-500">
                                {{ $category->posts_count }} posts · {{ $category->published_posts_count }} publicados · /{{ $category->slug }}
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <button class="rounded-lg bg-white/5 px-3 py-1.5 text-xs text-amber-300 hover:bg-white/10">Guardar</button>
                        </div>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="mt-2" onsubmit="return confirm('¿Eliminar categoría?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-xs text-red-400 hover:text-red-300">Eliminar</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
