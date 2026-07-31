<a href="{{ route('brands.show', $brand->slug) }}"
   class="group relative overflow-hidden rounded-2xl border border-white/10 bg-slate-900/70 p-6 transition hover:-translate-y-1 hover:border-white/20">
    <div class="absolute -right-6 -top-6 h-28 w-28 rounded-full opacity-20 blur-2xl transition group-hover:opacity-40" style="background: {{ $brand->color }}"></div>
    <div class="relative">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="inline-flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full" style="background: {{ $brand->color }}"></span>
                    <h3 class="font-display text-xl font-bold text-white">{{ $brand->name }}</h3>
                </div>
                <p class="mt-1 text-xs uppercase tracking-wider text-slate-500">{{ $brand->tagline }}</p>
            </div>
            <div class="rounded-xl bg-white/5 px-2.5 py-1 text-sm font-bold text-amber-300">{{ number_format($brand->score, 1) }}</div>
        </div>
        <p class="mt-4 text-sm leading-relaxed text-slate-400">{{ $brand->summary }}</p>
        <div class="mt-5 flex flex-wrap gap-2">
            <span class="rounded-full border border-white/10 px-2.5 py-1 text-[11px] text-slate-300">{{ $brand->price_level }}</span>
            <span class="rounded-full border border-white/10 px-2.5 py-1 text-[11px] text-slate-300">{{ $brand->best_for }}</span>
        </div>
        <div class="mt-5 text-sm font-semibold transition" style="color: {{ $brand->color }}">
            Ver marca →
        </div>
    </div>
</a>
