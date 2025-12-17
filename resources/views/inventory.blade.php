<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory – Insight Me (EDU)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-sky-50 text-slate-800 antialiased min-h-screen flex flex-col">

    {{-- Header (same style as welcome) --}}
    <header class="border-b border-sky-100/70 bg-white/80 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/imlogo.png') }}" alt="Insight Me Logo"
                     class="h-10 w-auto object-contain transform transition-all duration-300 hover:scale-110"
                     style="scale: 2.7;">
            </a>

            <nav class="hidden md:flex items-center gap-6 text-slate-600">
                <a class="hover:text-sky-600" href="{{ route('inventory') }}">Inventory</a>
                <a class="hover:text-sky-600" href="{{ route('analyzeme') }}">Analyze Me</a>
                <a class="hover:text-sky-600" href="{{ route('chat.index') }}">Chat</a>
            </nav>

            <div class="flex items-center gap-3">
                <span class="text-sm text-slate-600">Hi, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-3 py-1.5 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50 text-sm">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Main --}}
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 md:px-6 lg:px-8 py-8 space-y-8">

        {{-- Status / errors --}}
        @if(session('status'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Storage meter --}}
        <section class="bg-white rounded-2xl shadow-sm border border-sky-100 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-sky-800">Your reading storage</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Used <span class="font-semibold">{{ $usedMb }} MB</span> of <span class="font-semibold">{{ $limitMb }} MB</span>
                </p>
                @if($isFull)
                    <p class="mt-2 text-sm text-red-600 font-medium">
                        You’ve hit the free 200 MB limit. Subscribe to unlock more space.
                    </p>
                @endif
            </div>
            <div class="w-full md:w-1/2">
                <div class="w-full h-3 rounded-full bg-sky-100 overflow-hidden">
                    <div class="h-full bg-sky-500 rounded-full" style="width: {{ $percent }}%;"></div>
                </div>
                <p class="mt-2 text-xs text-slate-500 text-right">
                    {{ $percent }}% used
                </p>
            </div>
        </section>

        {{-- Actions: Create folder + Upload file --}}
        <section class="grid md:grid-cols-2 gap-6">
            {{-- Create folder --}}
            <div class="bg-white rounded-2xl shadow-sm border border-sky-100 p-5">
                <h3 class="font-semibold text-sky-800">Create a folder</h3>
                <p class="text-xs text-slate-500 mb-3">Group your reading materials by subject, unit, or topic.</p>

                <form method="POST" action="{{ route('inventory.folders.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm text-slate-600 mb-1">Folder name</label>
                        <input
                            type="text"
                            name="name"
                            required
                            class="w-full border border-sky-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400"
                            placeholder="e.g. Algebra, Biology Notes"
                        >
                    </div>
                    <button class="px-4 py-2 rounded-xl bg-sky-600 text-white text-sm hover:bg-sky-700">
                        + Create folder
                    </button>
                </form>
            </div>

            {{-- Upload file --}}
            <div class="bg-white rounded-2xl shadow-sm border border-sky-100 p-5">
                <h3 class="font-semibold text-sky-800">Upload reading material</h3>
                <p class="text-xs text-slate-500 mb-3">
                    Only text formats like <strong>PDF, DOC, DOCX, TXT, RTF</strong> are allowed.
                </p>

                <form method="POST" action="{{ route('inventory.files.store') }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf

                    <div>
                        <label class="block text-sm text-slate-600 mb-1">Choose file</label>
                        <input
                            type="file"
                            name="file"
                            accept=".pdf,.doc,.docx,.txt,.rtf"
                            class="w-full text-sm"
                            {{ $isFull ? 'disabled' : '' }}
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-sm text-slate-600 mb-1">Folder (optional)</label>
                        <select
                            name="folder_id"
                            class="w-full border border-sky-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400"
                        >
                            <option value="">No folder</option>
                            @foreach($folders as $folder)
                                <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button
                        class="px-4 py-2 rounded-xl bg-sky-600 text-white text-sm hover:bg-sky-700 disabled:opacity-60"
                        {{ $isFull ? 'disabled' : '' }}
                    >
                        ⬆ Upload file
                    </button>

                    @if($isFull)
                        <p class="text-xs text-red-600 mt-1">
                            Storage limit reached. Subscribe for more space.
                        </p>
                    @endif
                </form>
            </div>
        </section>

        {{-- Folders + Files lists --}}
        <section class="grid md:grid-cols-2 gap-6">
            {{-- Folders list --}}
            <div class="bg-white rounded-2xl shadow-sm border border-sky-100 p-5">
                <h3 class="font-semibold text-sky-800 mb-3">Your folders</h3>
                @if($folders->isEmpty())
                    <p class="text-sm text-slate-500">No folders yet.</p>
                @else
                    <ul class="space-y-3 text-sm">
                        @foreach($folders as $folder)
                            <li class="flex items-center justify-between gap-2">
                                <div>
                                    <div class="font-medium text-slate-800">
                                        📁 {{ $folder->name }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $folder->materials_count }} file(s)
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('inventory.folders.rename', $folder) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ $folder->name }}"
                                        class="border border-sky-200 rounded-lg px-2 py-1 text-xs w-28"
                                    >
                                    <button class="text-xs px-2 py-1 rounded-lg bg-sky-100 text-sky-700 hover:bg-sky-200">
                                        Rename
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Files list --}}
            <div class="bg-white rounded-2xl shadow-sm border border-sky-100 p-5">
                <h3 class="font-semibold text-sky-800 mb-3">Your materials</h3>
                @if($materials->isEmpty())
                    <p class="text-sm text-slate-500">No files uploaded yet.</p>
                @else
                    <ul class="space-y-3 text-sm max-h-80 overflow-y-auto">
    @foreach($materials as $material)
        <li class="flex items-start justify-between gap-2 border-b border-slate-100 pb-2 last:border-b-0">
            <div>
                <div class="font-medium text-slate-800">
                    📄 {{ $material->original_name }}
                </div>
                <div class="text-xs text-slate-500">
                    Folder: {{ $material->folder?->name ?? 'None' }} •
                    Size: {{ round($material->size_bytes / (1024 * 1024), 2) }} MB
                </div>
            </div>

            <div class="flex flex-col items-end gap-1">
                {{-- Rename form --}}
                <form method="POST" action="{{ route('inventory.files.rename', $material) }}" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input
                        type="text"
                        name="original_name"
                        value="{{ $material->original_name }}"
                        class="border border-sky-200 rounded-lg px-2 py-1 text-xs w-32"
                    >
                    <button class="text-xs px-2 py-1 rounded-lg bg-sky-100 text-sky-700 hover:bg-sky-200">
                        Rename
                    </button>
                </form>

              {{-- Delete form --}}
<form method="POST"
      action="{{ route('inventory.files.destroy', $material) }}"
      onsubmit="return confirm('Delete this file?')">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="px-2 py-1 text-xs text-red-600 border border-red-200 rounded hover:bg-red-50">
        Delete
    </button>
</form>

            </div>
        </li>
    @endforeach
</ul>

                    </ul>
                @endif
            </div>
        </section>
    </main>

    {{-- Floating Chat Button (bottom right) --}}
    <a href="{{ route('chat.index') }}"
       class="fixed bottom-6 right-6 z-[9999] group">
        <div class="relative">
            <img src="{{ asset('images/chat-logo.png') }}"
                 alt="Chat"
                 class="h-16 w-16 rounded-full border-4 border-sky-500 shadow-lg
                        bg-white p-1 hover:scale-110 transition-transform duration-300">
            <span class="absolute inset-0 rounded-full border-4 border-sky-500
                         opacity-70 animate-pulse group-hover:opacity-100"></span>
        </div>
    </a>

    {{-- Floating Analyze Me Button (bottom left) --}}
    <a href="{{ route('analyzeme') }}"
       class="fixed bottom-6 left-6 z-[9999] group">
        <div class="relative flex items-center gap-2 bg-white rounded-full shadow-lg
                    border border-sky-300 px-3 py-2 hover:bg-sky-50 transition">
            <img src="{{ asset('images/analyze-logo.png') }}"
                 alt="Analyze Me"
                 class="h-10 w-10 rounded-full object-contain">
            <span class="text-xs font-medium text-sky-700 hidden sm:inline-block">
                Get Insight
            </span>
        </div>
    </a>

</body>
</html>
