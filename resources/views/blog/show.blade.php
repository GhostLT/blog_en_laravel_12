@extends('layouts.blog')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->excerpt)

@section('content')
<article class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-3xl">
        <nav class="mb-6 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-amber-300">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('posts.index') }}" class="hover:text-amber-300">Artículos</a>
            <span class="mx-2">/</span>
            <span class="text-slate-300">{{ $post->category?->name }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-400">
            <span class="rounded-full bg-white/5 px-3 py-1 font-medium text-amber-300">{{ $post->category?->name }}</span>
            @if($brand)
                <a href="{{ route('brands.show', $brand->slug) }}" class="rounded-full px-3 py-1 font-semibold text-slate-950" style="background: {{ $brand->color }}">{{ $brand->name }}</a>
            @endif
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d \d\e F \d\e Y') }}</time>
                <span>·</span>
            @endif
            <span>{{ $post->read_time }} min de lectura</span>
            <span>·</span>
            <span>{{ number_format($post->views) }} vistas</span>
        </div>

        <h1 class="mt-5 font-display text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-5xl">
            {{ $post->title }}
        </h1>
        <p class="mt-5 text-lg leading-relaxed text-slate-400">{{ $post->excerpt }}</p>

        @if($post->author)
            <p class="mt-4 text-sm text-slate-500">Por <span class="text-slate-300">{{ $post->author->name }}</span></p>
        @endif

        @if($post->tags->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach($post->tags as $tag)
                    <span class="rounded-full border border-white/10 px-2.5 py-1 text-[11px] text-slate-400">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif
    </div>

    @php
        $gradients = [
            'compare' => 'from-amber-500/40 via-slate-800 to-slate-900',
            'milwaukee' => 'from-red-600/50 via-slate-800 to-slate-900',
            'dewalt' => 'from-amber-400/50 via-slate-800 to-slate-900',
            'makita' => 'from-emerald-500/50 via-slate-800 to-slate-900',
            'ryobi' => 'from-lime-400/50 via-slate-800 to-slate-900',
            'kit' => 'from-orange-500/40 via-slate-800 to-slate-900',
            'impact' => 'from-sky-500/40 via-slate-800 to-slate-900',
            'battery' => 'from-violet-500/40 via-slate-800 to-slate-900',
        ];
        $gradient = $gradients[$post->image ?? 'compare'] ?? $gradients['compare'];
    @endphp

    <div class="mx-auto mt-10 max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br {{ $gradient }}">
        <div class="flex aspect-[21/9] items-center justify-center">
            <div class="text-center">
                <div class="font-display text-2xl font-bold text-white/90 sm:text-3xl">ToolWire</div>
                <div class="mt-2 text-sm uppercase tracking-[0.25em] text-white/50">Guía para electricistas</div>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-12 max-w-3xl">
        <div class="prose-blog space-y-4 text-base leading-relaxed text-slate-300">
            {!! $post->content !!}
        </div>

        @if($brand)
            <div class="mt-12 rounded-2xl border border-white/10 bg-slate-900/70 p-6">
                <div class="flex items-center gap-3">
                    <span class="h-4 w-4 rounded-full" style="background: {{ $brand->color }}"></span>
                    <h2 class="font-display text-xl font-bold text-white">Más sobre {{ $brand->name }}</h2>
                </div>
                <p class="mt-3 text-sm text-slate-400">{{ $brand->summary }}</p>
                <a href="{{ route('brands.show', $brand->slug) }}" class="mt-4 inline-flex text-sm font-semibold text-amber-400 hover:text-amber-300">
                    Ver ficha de {{ $brand->name }} →
                </a>
            </div>
        @endif
    </div>

    @if($related->count())
        <div class="mx-auto mt-16 max-w-7xl">
            <h2 class="font-display text-2xl font-bold text-white">Artículos relacionados</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach($related as $item)
                    @include('blog.partials.post-card', ['post' => $item])
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
