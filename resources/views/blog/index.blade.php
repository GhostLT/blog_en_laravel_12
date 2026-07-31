@extends('layouts.blog')

@section('title', 'Artículos')
@section('meta_description', 'Todos los artículos del blog: comparativas, guías y reseñas de herramientas para electricistas.')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-2xl">
            <h1 class="font-display text-3xl font-bold text-white sm:text-4xl">Artículos</h1>
            <p class="mt-3 text-slate-400">Guías prácticas sobre Milwaukee, DeWalt, Makita y Ryobi para el día a día del electricista.</p>
        </div>
        <form method="GET" action="{{ route('posts.index') }}" class="flex w-full max-w-md gap-2">
            @if($activeCategory)
                <input type="hidden" name="categoria" value="{{ $activeCategory }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Buscar artículos…"
                   class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-2.5 text-sm text-white outline-none focus:border-amber-400/40">
            <button class="rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-bold text-slate-950 hover:bg-amber-300">Buscar</button>
        </form>
    </div>

    <div class="mt-8 flex flex-wrap gap-2">
        <a href="{{ route('posts.index', array_filter(['q' => $search])) }}"
           class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ ! $activeCategory ? 'bg-amber-400 text-slate-950' : 'border border-white/10 text-slate-300 hover:bg-white/5' }}">
            Todos
        </a>
        @foreach($categories as $category)
            <a href="{{ route('posts.index', array_filter(['categoria' => $category->name, 'q' => $search])) }}"
               class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ $activeCategory === $category->name || $activeCategory === $category->slug ? 'bg-amber-400 text-slate-950' : 'border border-white/10 text-slate-300 hover:bg-white/5' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if($posts->count())
        <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($posts as $post)
                @include('blog.partials.post-card', ['post' => $post])
            @endforeach
        </div>
        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    @else
        <div class="mt-12 rounded-2xl border border-white/10 bg-slate-900/50 p-10 text-center text-slate-400">
            No hay artículos con estos filtros.
        </div>
    @endif
</section>
@endsection
