<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Insight Me (EDU)')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased dark:bg-gray-900 dark:text-gray-200 transition-colors duration-500">

    {{-- 🌐 Header --}}
    <header class="border-b border-sky-100/70 bg-white/80 dark:bg-gray-900/80 backdrop-blur sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-4 flex items-center justify-between">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/imlogo.png') }}" alt="Insight Me Logo"
                     class="h-10 w-auto object-contain transform hover:scale-110 transition-all duration-300"
                     style="scale: 2.7;">
            </a>

            <!-- Navigation -->
            <nav class="hidden md:flex items-center gap-6 text-slate-600 dark:text-gray-300">
                <a class="hover:text-sky-600" href="{{ route('notes.index') }}">Notes</a>
                <a class="hover:text-sky-600" href="{{ route('artifacts.index') }}">Analyze Me</a>
                <a class="hover:text-sky-600" href="{{ route('dashboard') }}">Dashboard</a>
            </nav>

            <!-- Auth buttons -->
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-xl bg-sky-500 text-white hover:bg-sky-600 transition">My Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50">Log in</a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-xl bg-sky-500 text-white hover:bg-sky-600 transition">Sign up</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Page content --}}
    <main class="min-h-[80vh]">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="py-6 text-center text-sm text-slate-500 dark:text-gray-400 border-t border-sky-100 dark:border-gray-700">
        © {{ date('Y') }} Insight Me (EDU)
    </footer>

</body>
</html>
