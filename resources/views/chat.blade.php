<!DOCTYPE html>
<html lang="en" class="transition-colors duration-500">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat – Insight Me (EDU)</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* Smooth message animation */
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(15px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .message-bubble {
            animation: fadeInUp 0.35s ease-in-out;
        }

        /* Rolling football animation */
        @keyframes roll {
            0%   { transform: translateX(0) rotate(0deg); }
            100% { transform: translateX(150px) rotate(720deg); }
        }

        .football {
            width: 30px;
            height: 30px;
            background-image: url("{{ asset('images/football.png') }}");
            background-size: cover;
            background-position: center;
            animation: roll 1.2s linear infinite alternate;
        }

        /* Scrollbar */
        #chat-messages::-webkit-scrollbar { width: 8px; }
        #chat-messages::-webkit-scrollbar-thumb {
            background: rgba(56, 189, 248, 0.4);
            border-radius: 6px;
        }
        #chat-messages::-webkit-scrollbar-thumb:hover {
            background: rgba(56, 189, 248, 0.7);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-sky-50 via-white to-sky-100 text-slate-800
             dark:from-gray-900 dark:via-gray-950 dark:to-gray-900 dark:text-gray-200
             min-h-screen flex flex-col transition-all duration-500">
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

        
             <!-- 🌙 / ☀️ Dark mode toggle -->
                <button id="theme-toggle"
                        class="p-2 rounded-full border border-sky-200 dark:border-gray-600
                               hover:bg-sky-100 dark:hover:bg-gray-800 transition">
                    🌙
                </button>
        </div>
    </header>
        
    {{-- MAIN CHAT --}}
    <main class="flex-1 flex justify-center items-center p-4 md:p-8">
        <div class="w-full max-w-3xl flex flex-col
                    bg-white/85 dark:bg-gray-800/85 backdrop-blur
                    rounded-3xl border border-sky-100 dark:border-gray-700
                    shadow-xl h-[80vh] overflow-hidden">

            {{-- Chat header bar --}}
            <div class="px-6 py-4 bg-sky-600 dark:bg-sky-700 text-white flex justify-between items-center rounded-t-3xl">
                <div>
                    <h1 class="font-semibold text-lg">Insight AI Assistant</h1>
                    <p class="text-xs opacity-80">Study helper • Gemini powered</p>
                </div>
                <span class="text-xs bg-white/10 px-2 py-1 rounded-full">Beta</span>
            </div>

            {{-- Messages --}}
            <div id="chat-messages"
                 class="flex-1 overflow-y-auto px-4 md:px-6 py-4 space-y-4
                        bg-gradient-to-b from-sky-50/60 to-white
                        dark:from-gray-900 dark:to-gray-800">

                {{-- Initial bot bubble --}}
                <div class="flex items-start gap-3">
                    <img src="{{ asset('images/chatai.png') }}"
                         class="h-8 w-8 rounded-full shadow" alt="AI Avatar">
                    <div class="message-bubble max-w-[80%]
                                bg-white dark:bg-gray-700
                                text-slate-700 dark:text-gray-200
                                p-3 rounded-2xl shadow-sm text-sm md:text-base">
                        👋 Hi there! I’m <b>Insight Me</b> — your study assistant.
                        Ask me anything about your subjects, exams, or study plan.
                    </div>
                </div>
            </div>

            {{-- Input area --}}
            <form id="chat-form"
                  class="border-t border-sky-100 dark:border-gray-700
                         bg-white dark:bg-gray-900 px-4 md:px-6 py-3
                         flex items-center gap-3">
                <input
                    id="chat-input"
                    type="text"
                    name="message"
                    placeholder="Type your question…"
                    autocomplete="off"
                    class="flex-1 border border-sky-200 dark:border-gray-700
                           rounded-2xl px-4 py-2 text-sm md:text-base
                           focus:outline-none focus:ring-2 focus:ring-sky-400 dark:focus:ring-sky-600
                           shadow-sm bg-white dark:bg-gray-800 dark:text-gray-100"
                >
                <button
                    type="submit"
                    class="px-5 py-2 rounded-2xl bg-sky-600 text-white hover:bg-sky-700
                           dark:bg-sky-700 dark:hover:bg-sky-600
                           transition-all shadow-md hover:shadow-lg
                           disabled:opacity-60"
                >
                    ➤
                </button>
            </form>
        </div>
    </main>

    <footer class="py-4 text-center text-slate-500 dark:text-gray-400 text-xs
                   border-t border-sky-100 dark:border-gray-700
                   bg-white/80 dark:bg-gray-900/80 backdrop-blur">
        © {{ date('Y') }} Insight Me (EDU)
    </footer>

    {{-- CHAT + DARK MODE JS --}}
    <script>
        const chatForm     = document.getElementById('chat-form');
        const chatInput    = document.getElementById('chat-input');
        const chatMessages = document.getElementById('chat-messages');
        const csrfToken    = document.querySelector('meta[name="csrf-token"]').content;
        const sendUrl      = "{{ route('chat.send') }}";
        const themeToggle  = document.getElementById('theme-toggle');

        // 🔊 Sounds (place files in public/sounds)
        const sendSound    = new Audio("{{ asset('sounds/send.mp3') }}");
        const receiveSound = new Audio("{{ asset('sounds/receive.mp3') }}");

        // 🌙 Dark mode from localStorage
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
        }

        function updateThemeIcon() {
            const isDark = document.documentElement.classList.contains('dark');
            themeToggle.textContent = isDark ? '☀️' : '🌙';
        }
        updateThemeIcon();

        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.theme = isDark ? 'dark' : 'light';
            updateThemeIcon();
        });

        // 💬 Append message bubble with avatars
        function appendMessage(text, sender = 'user') {
            const wrapper = document.createElement('div');
            wrapper.className = 'flex items-start gap-3 ' +
                (sender === 'user'
                    ? 'justify-end flex-row-reverse'
                    : 'justify-start');

            const avatar = document.createElement('img');
            avatar.src = sender === 'user'
                ? "{{ asset('images/user-avatar.png') }}"
                : "{{ asset('images/chatai.png') }}";
            avatar.alt = sender === 'user' ? 'You' : 'AI';
            avatar.className = 'h-8 w-8 rounded-full shadow';

            const bubble = document.createElement('div');
            bubble.className =
                'message-bubble max-w-[80%] p-3 rounded-2xl whitespace-pre-wrap text-sm md:text-base ' +
                (sender === 'user'
                    ? 'bg-sky-600 text-white shadow-md'
                    : 'bg-white dark:bg-gray-700 text-slate-700 dark:text-gray-200 shadow-sm');

            bubble.textContent = text;

            wrapper.appendChild(avatar);
            wrapper.appendChild(bubble);
            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // play sound (ignore errors if file missing)
            try {
                (sender === 'user' ? sendSound : receiveSound).play().catch(() => {});
            } catch (e) {}
        }

        // ⚽ Typing indicator with football
        function appendTypingBubble() {
            const wrapper = document.createElement('div');
            wrapper.id = 'typing-bubble';
            wrapper.className = 'flex justify-start items-center gap-3';

            wrapper.innerHTML = `
                <img src="{{ asset('images/chatai.png') }}"
                     class="h-8 w-8 rounded-full shadow" alt="AI Avatar">
                <div class="football"></div>
            `;

            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function removeTypingBubble() {
            const el = document.getElementById('typing-bubble');
            if (el) el.remove();
        }

        // 🚀 Chat submit
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = chatInput.value.trim();
            if (!message) return;

            appendMessage(message, 'user');
            chatInput.value = '';
            chatInput.focus();

            appendTypingBubble();
            chatForm.querySelector('button').disabled = true;

            try {
                const response = await fetch(sendUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message }),
                });

                const data = await response.json();
                removeTypingBubble();
                chatForm.querySelector('button').disabled = false;

                if (response.ok && data.reply) {
                    appendMessage(data.reply, 'bot');
                } else {
                    appendMessage('⚠️ Oops, something went wrong.', 'bot');
                }
            } catch (err) {
                removeTypingBubble();
                chatForm.querySelector('button').disabled = false;
                appendMessage('🚫 Server connection error.', 'bot');
            }
        });
    </script>
</body>
</html>
