@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-3xl font-bold text-white">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-400">Resumen de tu blog y publicaciones</p>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-bold text-slate-950 hover:bg-amber-300">
        + Nueva publicación
    </a>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Publicaciones', $stats['posts'], 'total'],
        ['Publicadas', $stats['published'], 'live'],
        ['Borradores', $stats['drafts'], 'draft'],
        ['Vistas totales', number_format($stats['views']), 'views'],
    ] as [$label, $value])
        <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
            <div class="text-xs uppercase tracking-wider text-slate-500">{{ $label }}</div>
            <div class="mt-2 font-display text-3xl font-bold text-white">{{ $value }}</div>
        </div>
    @endforeach
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
        <div class="text-xs uppercase tracking-wider text-slate-500">Categorías</div>
        <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['categories'] }}</div>
    </div>
    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
        <div class="text-xs uppercase tracking-wider text-slate-500">Marcas</div>
        <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['brands'] }}</div>
    </div>
    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
        <div class="text-xs uppercase tracking-wider text-slate-500">Tags</div>
        <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['tags'] }}</div>
    </div>
</div>

<div class="mt-10 grid gap-8 xl:grid-cols-2">
    <section>
        <h2 class="font-display text-xl font-bold text-white">Últimas publicaciones</h2>
        <div class="mt-4 overflow-hidden rounded-2xl border border-white/10">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($recent as $post)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-4 py-3">
                                <div class="font-medium text-white">{{ Str::limit($post->title, 40) }}</div>
                                <div class="text-xs text-slate-500">{{ $post->category?->name }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if($post->status === 'published')
                                    <span class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs text-emerald-300">Publicado</span>
                                @else
                                    <span class="rounded-full bg-slate-500/20 px-2 py-0.5 text-xs text-slate-300">Borrador</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="text-amber-400 hover:text-amber-300">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-8 text-center text-slate-500">Sin publicaciones aún.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2 class="font-display text-xl font-bold text-white">Más leídas</h2>
        <div class="mt-4 space-y-3">
            @forelse($top as $post)
                <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-slate-900/50 px-4 py-3">
                    <div class="min-w-0">
                        <div class="truncate font-medium text-white">{{ $post->title }}</div>
                        <div class="text-xs text-slate-500">{{ number_format($post->views) }} vistas</div>
                    </div>
                    <a href="{{ route('posts.show', $post->slug) }}" target="_blank" class="shrink-0 text-xs text-amber-400">Ver</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aún no hay lecturas registradas.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
