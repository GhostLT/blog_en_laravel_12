<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Blog sobre las mejores herramientas para electricistas: Milwaukee, DeWalt, Makita y Ryobi.')">
    <title>@yield('title', 'ToolWire') — Blog de herramientas para electricistas</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|space-grotesk:500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-32 left-1/2 h-[28rem] w-[48rem] -translate-x-1/2 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="absolute top-1/3 left-0 h-64 w-64 rounded-full bg-emerald-500/5 blur-3xl"></div>
    </div>

    @include('blog.partials.header')

    <main class="relative">
        @yield('content')
    </main>

    @include('blog.partials.footer')

    <script>
        document.getElementById('nav-toggle')?.addEventListener('click', () => {
            document.getElementById('mobile-nav')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
