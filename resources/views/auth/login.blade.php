<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso admin — ToolWire</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|space-grotesk:500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased">
    <div class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-md rounded-3xl border border-white/10 bg-slate-900/80 p-8 shadow-2xl">
            <div class="mb-8 text-center">
                <div class="font-display text-2xl font-bold text-white">ToolWire</div>
                <p class="mt-2 text-sm text-slate-400">Panel de publicaciones</p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-sm text-slate-300" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@toolwire.test') }}" required autofocus
                           class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400/50">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm text-slate-300" for="password">Contraseña</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none focus:border-amber-400/50">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-400">
                    <input type="checkbox" name="remember" value="1" class="rounded border-white/20 bg-slate-950">
                    Recordarme
                </label>
                <button type="submit" class="w-full rounded-xl bg-amber-400 px-4 py-3 text-sm font-bold text-slate-950 hover:bg-amber-300 transition">
                    Entrar
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-amber-300">← Volver al blog</a>
            </p>
        </div>
    </div>
</body>
</html>
