<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Analyze Marksheet – Insight Me</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sky-50 text-slate-800 min-h-screen flex flex-col">

    {{-- Header (reuse your existing header layout if you like) --}}
    <header class="border-b border-sky-100/70 bg-white/80 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/imlogo.png') }}" class="h-10 w-auto object-contain" alt="Logo">
                <span class="font-semibold text-lg text-sky-700">Insight Me (EDU)</span>
            </a>
            <a href="{{ route('chat.index') }}" class="text-sky-600 hover:text-sky-700 text-sm">
                Go to Chat →
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-xl bg-white rounded-3xl shadow-xl border border-sky-100 p-6 space-y-4">
            <h1 class="text-xl font-semibold text-sky-800">Scan your marksheet</h1>
            <p class="text-sm text-slate-600">
                Upload a photo or PDF of your marksheet/report card. We’ll read the text and open a chat to analyze it.
            </p>

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('analyze.upload') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Marksheet / Report card (PDF or image)
                    </label>
                    <input type="file" name="marksheet" accept=".pdf,image/*"
                           class="block w-full text-sm border border-sky-200 rounded-xl px-3 py-2 bg-sky-50/40">
                </div>

                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-sky-600 text-white text-sm font-medium
                               hover:bg-sky-700 transition shadow-md hover:shadow-lg">
                    Scan & Analyze
                </button>
            </form>
        </div>
    </main>

</body>
</html>
