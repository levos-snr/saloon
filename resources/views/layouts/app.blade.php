<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Salon Management System')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col">

    @include('components.navbar')

    @if ($message = Session::get('success'))
        <div class="max-w-7xl mx-auto w-full px-4 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg px-4 py-3 flex items-center justify-between">
                <span>{{ $message }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 ml-4 text-lg leading-none">&times;</button>
            </div>
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="max-w-7xl mx-auto w-full px-4 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 flex items-center justify-between">
                <span>{{ $message }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 ml-4 text-lg leading-none">&times;</button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3">
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="flex-1 max-w-7xl mx-auto w-full px-4 py-8">
        @yield('content')
    </main>

    @include('components.footer')

    @yield('extra_js')
</body>
</html>
