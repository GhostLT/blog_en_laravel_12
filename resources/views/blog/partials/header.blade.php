<header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/80 backdrop-blur-xl">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="group flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-600 shadow-lg shadow-amber-500/20">
                <svg class="h-5 w-5 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                </svg>
            </span>
            <div>
                <div class="font-display text-lg font-bold tracking-tight text-white group-hover:text-amber-300 transition">ToolWire</div>
                <div class="text-[11px] uppercase tracking-[0.2em] text-slate-400">Electricistas & Tools</div>
            </div>
        </a>

        <nav class="hidden items-center gap-1 md:flex">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white transition {{ request()->routeIs('home') ? 'bg-white/10 text-white' : '' }}">Inicio</a>
            <a href="{{ route('posts.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white transition {{ request()->routeIs('posts.*') ? 'bg-white/10 text-white' : '' }}">Artículos</a>
            <div class="relative group">
                <button type="button" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white transition {{ request()->routeIs('brands.*') ? 'bg-white/10 text-white' : '' }}">
                    Marcas ▾
                </button>
                <div class="invisible absolute left-0 top-full z-50 mt-1 w-48 rounded-xl border border-white/10 bg-slate-900 p-2 opacity-0 shadow-xl transition group-hover:visible group-hover:opacity-100">
                    @foreach($brands ?? [] as $b)
                        <a href="{{ route('brands.show', $b->slug) }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-white/5 hover:text-white">
                            <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $b->color }}"></span>
                            {{ $b->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white transition {{ request()->routeIs('about') ? 'bg-white/10 text-white' : '' }}">Nosotros</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-amber-300 hover:bg-white/5">Admin</a>
            @endauth
        </nav>

        <a href="{{ route('posts.index') }}" class="hidden sm:inline-flex items-center rounded-xl bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/20 hover:bg-amber-300 transition">
            Ver guías
        </a>

        <button id="nav-toggle" type="button" class="inline-flex items-center justify-center rounded-lg border border-white/10 p-2 text-slate-200 md:hidden" aria-label="Menú">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div id="mobile-nav" class="hidden border-t border-white/10 px-4 py-3 md:hidden">
        <div class="flex flex-col gap-1">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-white/5">Inicio</a>
            <a href="{{ route('posts.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-white/5">Artículos</a>
            @foreach($brands ?? [] as $b)
                <a href="{{ route('brands.show', $b->slug) }}" class="rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-white/5">{{ $b->name }}</a>
            @endforeach
            <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-white/5">Nosotros</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-sm text-amber-300 hover:bg-white/5">Admin</a>
            @endauth
        </div>
    </div>
</header>
