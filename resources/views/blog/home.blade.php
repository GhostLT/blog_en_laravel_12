@extends('layouts.blog')

@section('title', 'Inicio')
@section('meta_description', 'Guías y comparativas de Milwaukee, DeWalt, Makita y Ryobi para electricistas profesionales.')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 lg:px-8 lg:pt-20">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/30 bg-amber-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-amber-300">
                    Blog para electricistas
                </div>
                <h1 class="mt-5 font-display text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Las mejores marcas de
                    <span class="bg-gradient-to-r from-amber-300 via-orange-400 to-red-500 bg-clip-text text-transparent">herramientas</span>
                    para el oficio
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-400">
                    Comparativas honestas de <strong class="text-slate-200">Milwaukee</strong>,
                    <strong class="text-slate-200">DeWalt</strong>,
                    <strong class="text-slate-200">Makita</strong> y
                    <strong class="text-slate-200">Ryobi</strong>.
                    Elige la plataforma de batería que realmente te hace más productivo en obra.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('posts.show', 'comparativa-milwaukee-dewalt-makita-ryobi') }}"
                       class="inline-flex items-center rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-amber-500/25 hover:bg-amber-300 transition">
                        Ver comparativa 2026
                    </a>
                    <a href="{{ route('posts.index') }}"
                       class="inline-flex items-center rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
                        Todos los artículos
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    @foreach($brands as $brand)
                        <a href="{{ route('brands.show', $brand->slug) }}"
                           class="rounded-2xl border border-white/10 bg-slate-900/80 p-5 backdrop-blur transition hover:border-white/25 hover:bg-slate-900">
                            <div class="flex items-center justify-between">
                                <span class="h-3 w-3 rounded-full" style="background: {{ $brand->color }}"></span>
                                <span class="text-xs font-bold text-slate-400">{{ number_format($brand->score, 1) }}/10</span>
                            </div>
                            <div class="mt-4 font-display text-xl font-bold text-white">{{ $brand->name }}</div>
                            <div class="mt-1 text-xs text-slate-500">{{ $brand->price_level }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Brands strip --}}
<section class="border-y border-white/10 bg-slate-900/40">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Las 4 grandes</h2>
                <p class="mt-2 text-sm text-slate-400">Plataformas que más se ven en furgones de electricistas</p>
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($brands as $brand)
                @include('blog.partials.brand-card', ['brand' => $brand])
            @endforeach
        </div>
    </div>
</section>

{{-- Featured --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Destacados</h2>
            <p class="mt-2 text-sm text-slate-400">Lo más leído para armar o mejorar tu kit</p>
        </div>
        <a href="{{ route('posts.index') }}" class="hidden text-sm font-semibold text-amber-400 hover:text-amber-300 sm:inline">Ver todos →</a>
    </div>
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse($featured as $post)
            @include('blog.partials.post-card', ['post' => $post])
        @empty
            <p class="text-slate-400 col-span-full">Aún no hay artículos destacados.</p>
        @endforelse
    </div>
</section>

{{-- Latest + CTA --}}
<section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Últimos artículos</h2>
    </div>
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($latest as $post)
            @include('blog.partials.post-card', ['post' => $post])
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden rounded-3xl border border-amber-400/20 bg-gradient-to-br from-amber-500/15 via-slate-900 to-slate-950 p-8 sm:p-12">
        <div class="relative max-w-2xl">
            <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">¿No sabes por dónde empezar?</h2>
            <p class="mt-3 text-slate-300">Lee la comparativa completa y el kit esencial 2026. En 15 minutos tendrás claro si vas a Milwaukee, DeWalt, Makita o Ryobi.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('posts.show', 'comparativa-milwaukee-dewalt-makita-ryobi') }}" class="rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-amber-300 transition">Comparativa</a>
                <a href="{{ route('posts.show', 'kit-esencial-electricista-2026') }}" class="rounded-xl border border-white/15 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">Kit esencial</a>
            </div>
        </div>
    </div>
</section>
@endsection
