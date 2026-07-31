<footer class="relative mt-20 border-t border-white/10 bg-slate-950">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-4">
            <div class="md:col-span-2">
                <div class="font-display text-xl font-bold text-white">ToolWire</div>
                <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-400">
                    Comparativas y guías reales sobre Milwaukee, DeWalt, Makita y Ryobi para electricistas profesionales y aprendices.
                </p>
            </div>
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Marcas</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-300">
                    @foreach($brands ?? [] as $b)
                        <li><a href="{{ route('brands.show', $b->slug) }}" class="hover:text-amber-300 transition">{{ $b->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Blog</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-300">
                    <li><a href="{{ route('posts.index') }}" class="hover:text-amber-300 transition">Todos los artículos</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-amber-300 transition">Sobre el blog</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-amber-300 transition">Acceso admin</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-10 flex flex-col gap-2 border-t border-white/10 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} ToolWire. Contenido orientativo para electricistas.</p>
            <p>Hecho con Laravel 12</p>
        </div>
    </div>
</footer>
