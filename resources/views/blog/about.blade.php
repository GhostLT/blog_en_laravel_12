@extends('layouts.blog')

@section('title', 'Sobre ToolWire')
@section('meta_description', 'ToolWire es un blog para electricistas sobre Milwaukee, DeWalt, Makita y Ryobi.')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="font-display text-3xl font-bold text-white sm:text-4xl">Sobre ToolWire</h1>
    <p class="mt-6 text-lg leading-relaxed text-slate-300">
        ToolWire nace para responder una pregunta que se hace todo electricista al montar o renovar el maletín:
        <strong class="text-white">¿Milwaukee, DeWalt, Makita o Ryobi?</strong>
    </p>
    <div class="mt-8 space-y-4 text-slate-400 leading-relaxed">
        <p>
            No vendemos herramientas ni recibimos encargos de marca. Publicamos comparativas, guías de kit y análisis
            de plataformas de batería con criterio de obra: autonomía, ergonomía, catálogo trade-specific y coste a largo plazo.
        </p>
        <p>
            Este blog está pensado para profesionales, aprendices y autónomos que quieren decidir con información clara,
            sin humo de marketing.
        </p>
    </div>

    <div class="mt-12 grid gap-4 sm:grid-cols-2">
        @foreach($brands as $brand)
            <a href="{{ route('brands.show', $brand->slug) }}" class="rounded-2xl border border-white/10 bg-slate-900/60 p-5 hover:border-white/20 transition">
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full" style="background: {{ $brand->color }}"></span>
                    <span class="font-display font-bold text-white">{{ $brand->name }}</span>
                </div>
                <p class="mt-2 text-sm text-slate-400">{{ $brand->tagline }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-12">
        <a href="{{ route('posts.index') }}" class="inline-flex rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-amber-300 transition">
            Explorar artículos
        </a>
    </div>
</section>
@endsection
