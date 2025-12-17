<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Insight Me (EDU)</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-white text-slate-800 antialiased">

    <!-- 🌐 Header -->
    <header class="border-b border-sky-100/70 bg-white/80 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-4 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
               <img src="{{ asset('images/imlogo.png') }}" alt="Insight Me Logo"
     class="h-10 w-auto object-contain transform transition-all duration-300 hover:scale-110"
     style="scale: 2.7;">

            <nav class="hidden md:flex items-center gap-6 text-slate-600">
                <a class="hover:text-sky-600" href="#">Notes</a>
                <a class="hover:text-sky-600" href="#">Analyze Me</a>
                <a class="hover:text-sky-600" href="#">Dashboard</a>
            </nav>

            <!-- Login / Register -->
            <div class="flex items-center gap-3">
               <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50">Log in</a>
<a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-sky-500 text-white hover:bg-sky-600 transition">Sign up</a>

            </div>
        </div>
    </header>

    <!-- ✨ Hero Section -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-sky-50 via-white to-white pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-16 md:py-24 relative grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                    Study smarter with
                    <span class="text-sky-600">Insights</span>, not just notes.
                </h1>
                <p class="mt-4 text-slate-600 text-lg">
                    Organize your notes, scan report cards & answer sheets, and get personalized feedback.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#" class="px-6 py-3 rounded-xl bg-sky-600 text-white hover:bg-sky-700 transition">Start Taking Notes</a>
                    <a href="#" class="px-6 py-3 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50">Analyze My Report</a>
                </div>

                <div class="mt-6 flex items-center gap-6 text-slate-500 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                        Client-side friendly OCR
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                        Privacy-first
                    </div>
                </div>
            </div>

<!-- Illustration with aligned multiple images -->
<div class="relative">
  <div class="rounded-3xl border border-sky-100 shadow-xl p-4 bg-white flex flex-col items-center">
    
    <!-- Top row: two images side-by-side -->
    <div class="grid grid-cols-2 gap-4 w-full">
      <img src="{{ asset('images/undraw_large-language-models_m4no.svg') }}"
           alt="Insights graph"
           class="w-full h-52 object-contain rounded-2xl border border-sky-100 bg-sky-50">
      <img src="{{ asset('images/undraw_app-benchmarks_ls0m.svg') }}"
           alt="Checklist illustration"
           class="w-full h-52 object-contain rounded-2xl border border-sky-100 bg-sky-50">
           
    </div>

    <!-- Bottom image centered -->
    <div class="mt-4 w-3/4">
      <img src="{{ asset('images/undraw_environmental-study_c69w.svg') }}"
           alt="AI tools collaboration"
           class="w-full h-40 object-contain rounded-2xl border border-sky-100 bg-sky-50 mx-auto">
    </div>

    <p class="text-center text-slate-500 mt-4 text-sm">
      Clean, distraction-free workspace
    </p>
  </div>
</div>
        </div>
    </section>

    <!-- 💡 Features -->
    <section class="py-12 md:py-16 bg-sky-50/40 border-y border-sky-100">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">
            <h2 class="text-2xl md:text-3xl font-bold text-sky-800 text-center">Why you’ll love it</h2>

            <div class="mt-10 grid md:grid-cols-3 gap-6">
                <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm hover:shadow-md transition">
                    <h3 class="font-semibold text-sky-700">Notes like an inventory</h3>
                    <p class="mt-2 text-slate-600">Tag notes by subject/unit, search instantly, and keep everything tidy.</p>
                </div>

                <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm hover:shadow-md transition">
                    <h3 class="font-semibold text-sky-700">Analyze Me</h3>
                    <p class="mt-2 text-slate-600">Upload report cards and get strengths, weaknesses, and next steps.</p>
                </div>

                <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm hover:shadow-md transition">
                    <h3 class="font-semibold text-sky-700">Motivation built-in</h3>
                    <p class="mt-2 text-slate-600">XP for progress, streaks for consistency, and smart reminders.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 🚀 Call to Action -->
    <section class="py-12 md:py-16">
        <div class="max-w-5xl mx-auto px-4 md:px-6 lg:px-8 text-center">
            <div class="rounded-3xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-8 md:p-12">
                <h3 class="text-2xl md:text-3xl font-bold text-sky-800">Ready to get insightful?</h3>
                <p class="mt-3 text-slate-600">Create your first note or scan a report to see strengths & next steps.</p>
                <div class="mt-6 flex flex-wrap gap-4 justify-center">
                    <a href="#" class="px-6 py-3 rounded-xl bg-sky-600 text-white hover:bg-sky-700">Create a Note</a>
                    <a href="#" class="px-6 py-3 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50">Analyze a Report</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 🧠 Footer -->
    <footer class="py-8 border-t border-sky-100 text-center text-slate-500">
        © {{ date('Y') }} Insight Me (EDU)
    </footer>

    <!-- 💬 Floating Chat Button -->
<a href="{{ route('chat.index') }}" class="fixed bottom-6 right-6 z-[9999] group">
            <div class="relative">
            <img src="{{ asset('images/chat-logo.png') }}" alt="Chat Logo"
                 class="h-16 w-16 rounded-full border-4 border-sky-500 shadow-lg hover:scale-110 transition-transform duration-300 bg-white p-1">
            <span class="absolute inset-0 rounded-full border-4 border-red-500 opacity-100 animate-pulse group-hover:opacity-100"></span>
        </div>
    </a>

</body>
</html>
