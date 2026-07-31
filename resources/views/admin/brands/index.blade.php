@extends('layouts.admin')

@section('title', 'Marcas')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl font-bold text-white">Marcas</h1>
    <p class="mt-1 text-sm text-slate-400">Fichas de Milwaukee, DeWalt, Makita, Ryobi…</p>
</div>

<div class="mb-10 rounded-2xl border border-white/10 bg-slate-900/50 p-5">
    <h2 class="font-display text-lg font-semibold text-white">Nueva marca</h2>
    <form method="POST" action="{{ route('admin.brands.store') }}" class="mt-4 grid gap-3 md:grid-cols-2">
        @csrf
        <input type="text" name="name" placeholder="Nombre *" required class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
        <input type="text" name="tagline" placeholder="Eslogan" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
        <input type="color" name="color" value="#F59E0B" class="h-10 w-full rounded-xl border border-white/10 bg-slate-950">
        <input type="number" step="0.1" min="0" max="10" name="score" placeholder="Puntuación" value="8.0" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
        <input type="text" name="price_level" placeholder="Nivel de precio" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
        <input type="text" name="best_for" placeholder="Ideal para…" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
        <textarea name="summary" rows="2" placeholder="Resumen" class="md:col-span-2 rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white"></textarea>
        <textarea name="strengths_text" rows="3" placeholder="Puntos fuertes (uno por línea)" class="md:col-span-2 rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white"></textarea>
        <label class="flex items-center gap-2 text-sm text-slate-300">
            <input type="checkbox" name="is_active" value="1" checked> Activa
        </label>
        <button class="rounded-xl bg-amber-400 px-4 py-2 text-sm font-bold text-slate-950 md:justify-self-end">Crear marca</button>
    </form>
</div>

<div class="space-y-4">
    @foreach($brands as $brand)
        <div class="rounded-2xl border border-white/10 bg-slate-900/50 p-5">
            <form method="POST" action="{{ route('admin.brands.update', $brand) }}" class="grid gap-3 md:grid-cols-2">
                @csrf
                @method('PUT')
                <div class="md:col-span-2 flex items-center gap-3">
                    <span class="h-4 w-4 rounded-full" style="background: {{ $brand->color }}"></span>
                    <span class="font-display text-lg font-bold text-white">{{ $brand->name }}</span>
                    <span class="text-xs text-slate-500">{{ $brand->posts_count }} posts</span>
                </div>
                <input type="text" name="name" value="{{ $brand->name }}" required class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
                <input type="text" name="tagline" value="{{ $brand->tagline }}" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
                <input type="color" name="color" value="{{ $brand->color }}" class="h-10 w-full rounded-xl border border-white/10 bg-slate-950">
                <input type="number" step="0.1" min="0" max="10" name="score" value="{{ $brand->score }}" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
                <input type="text" name="price_level" value="{{ $brand->price_level }}" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
                <input type="text" name="best_for" value="{{ $brand->best_for }}" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
                <input type="number" name="sort_order" value="{{ $brand->sort_order }}" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white" placeholder="Orden">
                <textarea name="summary" rows="2" class="md:col-span-2 rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">{{ $brand->summary }}</textarea>
                <textarea name="strengths_text" rows="3" class="md:col-span-2 rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">{{ implode("\n", $brand->strengths ?? []) }}</textarea>
                <label class="flex items-center gap-2 text-sm text-slate-300">
                    <input type="checkbox" name="is_active" value="1" @checked($brand->is_active)> Activa
                </label>
                <div class="flex justify-end gap-3">
                    <button class="rounded-xl bg-amber-400 px-4 py-2 text-sm font-bold text-slate-950">Guardar</button>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="mt-2" onsubmit="return confirm('¿Eliminar marca?')">
                @csrf
                @method('DELETE')
                <button class="text-xs text-red-400">Eliminar</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
