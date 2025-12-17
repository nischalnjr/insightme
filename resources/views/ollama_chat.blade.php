<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>InsightMe – Local AI Assistant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * { box-sizing: border-box; font-family: system-ui, sans-serif; }
        body {
            margin: 0;
            background: linear-gradient(to bottom, #e0f2fe, #f8fafc);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 18px;
        }

        .chat-shell {
            width: 100%;
            max-width: 1100px;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(0,0,0,0.12);
            border: 1px solid #dbeafe;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: linear-gradient(to right, #0ea5e9, #38bdf8);
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            color: #f8fafc;
        }

        .title-area {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .title-icon {
            width: 38px;
            height: 38px;
            background: #0ea5e9;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .title-text { font-weight: 700; font-size: 1.1rem; }
        .subtitle { font-size: 0.8rem; opacity: 0.85; }

        .status-pill {
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.35);
            font-size: 0.78rem;
        }

        .chat-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px 22px;
        }

        .msg-row {
            margin-bottom: 14px;
            display: flex;
        }
        .msg-row.user { justify-content: flex-end; }
        .msg-row.bot { justify-content: flex-start; }

        .chat-bubble {
            max-width: 75%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 0.92rem;
            line-height: 1.45;
        }

        .bot .chat-bubble {
            background: #e0f2fe;
            color: #0f172a;
            border-bottom-left-radius: 4px;
        }

        .user .chat-bubble {
            background: #0ea5e9;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }

        .msg-label {
            font-size: 0.75rem;
            opacity: 0.7;
            margin-bottom: 3px;
        }

        .chat-input-area {
            border-top: 1px solid #dbeafe;
            padding: 10px 18px;
            background: #f8fafc;
        }

        .chat-input-box {
            display: flex;
            gap: 8px;
            align-items: flex-end;
            max-width: 900px;
            margin: 0 auto;
        }

        .plus-btn {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 1px solid #cbd5f5;
            background: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            font-size: 20px;
            line-height: 1;
        }
        .plus-btn:hover { background: #bae6fd; }

        .chat-textarea {
            flex: 1;
            min-height: 44px;
            border-radius: 14px;
            border: 1px solid #cbd5f5;
            padding: 8px 10px;
            resize: none;
            font-size: 0.92rem;
            outline: none;
            background: #ffffff;
        }
        .chat-textarea:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 1px rgba(56,189,248,0.35);
        }

        .send-btn {
            background: linear-gradient(to right, #0ea5e9, #38bdf8);
            border: none;
            padding: 8px 16px;
            color: #ffffff;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(56,189,248,0.4);
            flex-shrink: 0;
        }
        .send-btn:hover { opacity: 0.95; }

        .send-loading {
            width: 14px; height: 14px;
            border-radius: 999px;
            border: 2px solid rgba(255,255,255,0.5);
            border-top-color: #fff;
            animation: spin .7s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        input[type="file"] { display: none; }

        .helper-row {
            max-width: 900px;
            margin: 4px auto 0;
            display: flex;
            justify-content: space-between;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .small-pill {
            padding: 2px 8px;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 0.75rem;
        }

        @media (max-width: 640px) {
            .chat-input-box { flex-wrap: wrap; }
        }
    </style>
</head>
<body>

<div class="chat-shell">

    <div class="header">
        <div class="title-area">
            <div class="title-icon">🤖</div>
            <div>
                <div class="title-text">InsightMe Local Assistant</div>
                <div class="subtitle">Chat with your marks & study plan (Ollama)</div>
            </div>
        </div>
        <div class="status-pill">🟢 Local model active</div>
    </div>

    <div id="chat-body" class="chat-body">
        <div class="msg-row bot">
            <div>
                <div class="msg-label">Assistant</div>
                <div class="chat-bubble">
                    Hello! I’m your local study assistant.<br>
                    • Type your questions, or<br>
                    • Click the <strong>+</strong> button to upload a marksheet image.<br><br>
                    I’ll extract the marks, analyze your performance, and then ask for your curriculum so I can build a detailed study roadmap.
                </div>
            </div>
        </div>
    </div>

    <div class="chat-input-area">
        <form id="chat-form" class="chat-input-box">
            @csrf

            <button type="button" class="plus-btn" id="plus-btn" title="Upload marksheet image">
                +
            </button>

            <textarea id="chat-input" class="chat-textarea" placeholder="Write your message or use + to upload a marksheet..."></textarea>

            <button type="submit" class="send-btn" id="send-btn">
                <span id="send-text">Send</span>
                <span id="send-loading" class="send-loading" style="display:none;"></span>
            </button>

            <input type="file" id="marksheet-input" accept="image/*">
        </form>

        <div class="helper-row">
            <span><span class="small-pill">Marks OCR</span> Use the + button to scan a marksheet and auto-analyze it.</span>
            <span>Powered by Tesseract + Ollama (gemma3:4b)</span>
        </div>
    </div>
</div>

<script>
    const chatBody        = document.getElementById('chat-body');
    const chatForm        = document.getElementById('chat-form');
    const chatInput       = document.getElementById('chat-input');
    const sendBtn         = document.getElementById('send-btn');
    const sendText        = document.getElementById('send-text');
    const sendLoading     = document.getElementById('send-loading');
    const plusBtn         = document.getElementById('plus-btn');
    const marksheetInput  = document.getElementById('marksheet-input');
    const csrfToken       = '{{ csrf_token() }}';

    function appendMessage(role, text) {
        const row = document.createElement('div');
        row.className = 'msg-row ' + (role === 'user' ? 'user' : 'bot');

        const container = document.createElement('div');

        const label = document.createElement('div');
        label.className = 'msg-label';
        label.textContent = role === 'user' ? 'You' : 'Assistant';

        const bubble = document.createElement('div');
        bubble.className = 'chat-bubble';
        bubble.innerText = text;

        container.appendChild(label);
        container.appendChild(bubble);
        row.appendChild(container);

        chatBody.appendChild(row);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    async function sendMessageToOllama(message) {
        if (!message.trim()) return;

        appendMessage('user', message);

        sendBtn.disabled = true;
        sendText.style.display = 'none';
        sendLoading.style.display = 'inline-block';

        try {
            const response = await fetch('{{ route("ollama.chat.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();

            if (data.success) {
                appendMessage('bot', data.reply);
            } else {
                appendMessage('bot', "⚠️ Error: " + (data.message || "Unknown error"));
            }
        } catch (err) {
            console.error(err);
            appendMessage('bot', "⚠️ Failed to reach the local AI server.");
        } finally {
            sendBtn.disabled = false;
            sendText.style.display = 'inline';
            sendLoading.style.display = 'none';
        }
    }

    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = chatInput.value.trim();
        chatInput.value = '';
        if (!message) return;
        sendMessageToOllama(message);
    });

    // + button → open file picker
    plusBtn.addEventListener('click', () => {
        marksheetInput.click();
    });

    // When user selects marksheet image
    marksheetInput.addEventListener('change', () => {
        const file = marksheetInput.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('document', file);
        formData.append('_token', csrfToken);

        appendMessage('bot', "📄 Got your marksheet image. Extracting text with OCR...");

        fetch('{{ route("ocr.extract.chat") }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: formData
        })
            .then(async res => {
                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    const text = await res.text();
                    console.error('Non-JSON response from server:', text);
                    appendMessage('bot', "⚠️ Server returned an invalid response (not JSON).");
                    return;
                }

                if (!data.success) {
                    appendMessage('bot', "⚠️ OCR error: " + (data.message || "Unknown error."));
                    return;
                }

                const ocrText = data.text || '';
                if (!ocrText.trim()) {
                    appendMessage('bot', "I couldn't detect any readable text in that image. Try a clearer photo or scan.");
                    return;
                }

                chatInput.value = ocrText;

                const analysisPrompt =
                    "The following text is OCR output from a student's marksheet or academic report:\n\n" +
                    ocrText +
                    "\n\nPlease:\n" +
                    "1) Clean up and interpret the marks.\n" +
                    "2) Provide insights about the student's performance: strengths, weaknesses, and subjects that need attention.\n" +
                    "3) Suggest what additional information you need (for example: curriculum/syllabus, exam pattern, target exams, available study materials) so that you can build a detailed, step-by-step study roadmap for the student.\n" +
                    "4) After your analysis, clearly ask me to share the curriculum and other required materials.";

                appendMessage('bot', "✅ Text extracted. Analyzing the marks and preparing insights...");
                sendMessageToOllama(analysisPrompt);
            })
            .catch(err => {
                console.error(err);
                appendMessage('bot', "⚠️ Something went wrong while processing the image (network or server error).");
            });
    });
</script>

</body>
</html>
