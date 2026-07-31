@php
    $brandModel = $post->brand ?? null;
    $gradients = [
        'compare' => 'from-amber-500/30 via-slate-800 to-slate-900',
        'milwaukee' => 'from-red-600/40 via-slate-800 to-slate-900',
        'dewalt' => 'from-amber-400/40 via-slate-800 to-slate-900',
        'makita' => 'from-emerald-500/40 via-slate-800 to-slate-900',
        'ryobi' => 'from-lime-400/40 via-slate-800 to-slate-900',
        'kit' => 'from-orange-500/30 via-slate-800 to-slate-900',
        'impact' => 'from-sky-500/30 via-slate-800 to-slate-900',
        'battery' => 'from-violet-500/30 via-slate-800 to-slate-900',
    ];
    $gradient = $gradients[$post->image ?? 'compare'] ?? $gradients['compare'];
    $categoryName = $post->category?->name ?? $post->category_name ?? '';
    $postDate = $post->published_at ?? ($post->date ? \Illuminate\Support\Carbon::parse($post->date) : null);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60 shadow-xl shadow-black/20 transition hover:-translate-y-1 hover:border-amber-400/30 hover:shadow-amber-500/10">
    <a href="{{ route('posts.show', $post->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-gradient-to-br {{ $gradient }}">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,255,255,0.12),transparent_50%)]"></div>
        <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-3">
            <span class="rounded-full bg-black/40 px-3 py-1 text-xs font-medium text-white backdrop-blur">{{ $categoryName }}</span>
            @if($brandModel)
                <span class="rounded-full px-3 py-1 text-xs font-semibold text-slate-950" style="background: {{ $brandModel->color }}">{{ $brandModel->name }}</span>
            @endif
        </div>
        <div class="absolute right-4 top-4 opacity-20 transition group-hover:opacity-40">
            <svg class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" />
            </svg>
        </div>
    </a>
    <div class="flex flex-1 flex-col p-5">
        <div class="mb-3 flex items-center gap-3 text-xs text-slate-400">
            @if($postDate)
                <time datetime="{{ $postDate->toDateString() }}">{{ $postDate->translatedFormat('d M Y') }}</time>
                <span>·</span>
            @endif
            <span>{{ $post->read_time }} min lectura</span>
        </div>
        <h3 class="font-display text-lg font-semibold leading-snug text-white transition group-hover:text-amber-300">
            <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-400">{{ $post->excerpt }}</p>
        <a href="{{ route('posts.show', $post->slug) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-amber-400 hover:text-amber-300">
            Leer artículo
            <span aria-hidden="true">→</span>
        </a>
    </div>
</article>
