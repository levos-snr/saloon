<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Salon Management System')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme || (prefersDark ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', theme === 'dark');
            document.documentElement.dataset.theme = theme;
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        h1, h2, h3, h4, h5 { font-family: 'Cormorant Garamond', serif; }
    </style>
    @yield('extra_css')
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-stone-800 transition-colors dark:bg-slate-950 dark:text-slate-100">

    @include('components.navbar')

    @if ($message = Session::get('success'))
        <div class="shell-container mt-4">
            <div class="glass-panel border-emerald-200/60 bg-emerald-50/80 px-4 py-3 text-emerald-900 flex items-center justify-between">
                <span>{{ $message }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 ml-4 text-lg leading-none">&times;</button>
            </div>
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="shell-container mt-4">
            <div class="glass-panel border-red-200/60 bg-red-50/80 px-4 py-3 text-red-900 flex items-center justify-between">
                <span>{{ $message }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 ml-4 text-lg leading-none">&times;</button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="shell-container mt-4">
            <div class="glass-panel border-red-200/60 bg-red-50/80 px-4 py-3 text-red-900">
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="shell-container flex-1 py-8 sm:py-10">
        @yield('content')
    </main>

    @include('components.footer')

    @yield('extra_js')
</body>
</html>
