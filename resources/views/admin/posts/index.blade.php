@extends('layouts.admin')

@section('title', 'Publicaciones')

@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-3xl font-bold text-white">Publicaciones</h1>
        <p class="mt-1 text-sm text-slate-400">Crea, edita y publica tus artículos</p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-bold text-slate-950 hover:bg-amber-300">
        + Nueva publicación
    </a>
</div>

<form method="GET" class="mb-6 flex flex-wrap gap-3">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar..."
           class="rounded-xl border border-white/10 bg-slate-900 px-4 py-2 text-sm text-white outline-none focus:border-amber-400/40">
    <select name="status" class="rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm text-white">
        <option value="">Todos los estados</option>
        <option value="published" @selected(request('status') === 'published')>Publicados</option>
        <option value="draft" @selected(request('status') === 'draft')>Borradores</option>
    </select>
    <button class="rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-200 hover:bg-white/5">Filtrar</button>
</form>

<div class="overflow-hidden rounded-2xl border border-white/10">
    <table class="w-full text-left text-sm">
        <thead class="bg-white/5 text-xs uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3">Título</th>
                <th class="px-4 py-3">Categoría</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3">Fecha</th>
                <th class="px-4 py-3">Vistas</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($posts as $post)
                <tr class="hover:bg-white/[0.02]">
                    <td class="px-4 py-3">
                        <div class="font-medium text-white">{{ $post->title }}</div>
                        <div class="text-xs text-slate-500">/{{ $post->slug }}</div>
                        @if($post->featured)
                            <span class="mt-1 inline-block rounded bg-amber-400/15 px-1.5 py-0.5 text-[10px] font-semibold text-amber-300">DESTACADO</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-300">{{ $post->category?->name }}</td>
                    <td class="px-4 py-3">
                        @if($post->status === 'published')
                            <span class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs text-emerald-300">Publicado</span>
                        @else
                            <span class="rounded-full bg-slate-500/20 px-2 py-0.5 text-xs text-slate-300">Borrador</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-400">
                        {{ $post->published_at?->format('d/m/Y') ?? '—' }}
                    </td>
                    <td class="px-4 py-3 text-slate-400">{{ number_format($post->views) }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            @if($post->isPublished())
                                <a href="{{ route('posts.show', $post->slug) }}" target="_blank" class="text-slate-400 hover:text-white">Ver</a>
                            @endif
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-amber-400 hover:text-amber-300">Editar</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('¿Eliminar esta publicación?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300">Borrar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-slate-500">
                        No hay publicaciones. <a href="{{ route('admin.posts.create') }}" class="text-amber-400">Crear la primera</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $posts->links() }}
</div>
@endsection
