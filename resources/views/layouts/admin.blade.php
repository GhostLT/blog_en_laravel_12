<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — ToolWire</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|space-grotesk:500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 border-r border-white/10 bg-slate-900/80 lg:block">
            <div class="px-5 py-6">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-xl font-bold text-white">ToolWire Admin</a>
                <p class="mt-1 text-xs uppercase tracking-wider text-slate-500">Gestión del blog</p>
            </div>
            <nav class="space-y-1 px-3">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-white/5' }}">Dashboard</a>
                <a href="{{ route('admin.posts.index') }}" class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.posts.*') ? 'bg-amber-400 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-white/5' }}">Publicaciones</a>
                <a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.categories.*') ? 'bg-amber-400 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-white/5' }}">Categorías</a>
                <a href="{{ route('admin.brands.index') }}" class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.brands.*') ? 'bg-amber-400 text-slate-950 font-semibold' : 'text-slate-300 hover:bg-white/5' }}">Marcas</a>
                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-400 hover:bg-white/5 hover:text-white" target="_blank">Ver blog ↗</a>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-4 border-b border-white/10 bg-slate-900/50 px-4 py-4 sm:px-6">
                <div class="lg:hidden">
                    <a href="{{ route('admin.dashboard') }}" class="font-display font-bold text-white">Admin</a>
                </div>
                <div class="flex flex-1 items-center justify-end gap-3 text-sm">
                    <span class="text-slate-400">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-white/10 px-3 py-1.5 text-slate-300 hover:bg-white/5">Salir</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                        <ul class="list-disc pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
