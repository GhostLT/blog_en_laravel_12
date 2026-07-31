@extends('layouts.blog')

@section('title', $brand->name . ' para electricistas')
@section('meta_description', $brand->summary)

@section('content')
<section class="relative overflow-hidden border-b border-white/10">
    <div class="absolute inset-0 opacity-30" style="background: radial-gradient(circle at 20% 20%, {{ $brand->color }}55, transparent 50%)"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <nav class="mb-6 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-amber-300">Inicio</a>
            <span class="mx-2">/</span>
            <span class="text-slate-300">{{ $brand->name }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-slate-300">
                    <span class="h-2 w-2 rounded-full" style="background: {{ $brand->color }}"></span>
                    Marca destacada
                </div>
                <h1 class="mt-4 font-display text-4xl font-bold text-white sm:text-5xl">{{ $brand->name }}</h1>
                <p class="mt-2 text-sm uppercase tracking-[0.2em]" style="color: {{ $brand->color }}">{{ $brand->tagline }}</p>
                <p class="mt-6 text-lg leading-relaxed text-slate-300">{{ $brand->summary }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <span class="rounded-full border border-white/10 px-3 py-1.5 text-sm text-slate-300">Nivel: {{ $brand->price_level }}</span>
                    <span class="rounded-full border border-white/10 px-3 py-1.5 text-sm text-slate-300">{{ $brand->best_for }}</span>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-8">
                <div class="flex items-center justify-between">
                    <div class="text-sm uppercase tracking-wider text-slate-500">Puntuación ToolWire</div>
                    <div class="font-display text-4xl font-bold" style="color: {{ $brand->color }}">{{ number_format($brand->score, 1) }}</div>
                </div>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                    <div class="h-full rounded-full" style="width: {{ min(100, $brand->score * 10) }}%; background: {{ $brand->color }}"></div>
                </div>
                <h2 class="mt-8 text-sm font-semibold uppercase tracking-wider text-slate-500">Puntos fuertes</h2>
                <ul class="mt-4 space-y-3">
                    @foreach($brand->strengths ?? [] as $item)
                        <li class="flex gap-3 text-sm text-slate-300">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full" style="background: {{ $brand->color }}"></span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-end justify-between">
        <div>
            <h2 class="font-display text-2xl font-bold text-white">Artículos sobre {{ $brand->name }}</h2>
            <p class="mt-2 text-sm text-slate-400">Guías y análisis de la plataforma</p>
        </div>
    </div>

    @if($posts->count())
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($posts as $post)
                @include('blog.partials.post-card', ['post' => $post])
            @endforeach
        </div>
    @else
        <p class="text-slate-400">Pronto publicaremos más contenido de esta marca.</p>
    @endif

    <div class="mt-14">
        <h2 class="font-display text-xl font-bold text-white">Otras marcas</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($brands as $other)
                @if($other->id !== $brand->id)
                    @include('blog.partials.brand-card', ['brand' => $other])
                @endif
            @endforeach
        </div>
    </div>
</section>
@endsection
