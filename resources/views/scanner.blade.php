<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>InsightMe – Document Scanner</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            justify-content: center;
            background: linear-gradient(to bottom, #e0f2fe, #f9fafb);
            padding: 24px;
        }

        .shell {
            width: 100%;
            max-width: 1120px;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid #e0f2fe;
        }

        .shell-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px 14px;
            border-bottom: 1px solid #e2e8f0;
            background: linear-gradient(to right, #0ea5e9, #38bdf8);
            color: #f9fafb;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            background: radial-gradient(circle at 20% 0, #bae6fd, #0ea5e9);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-text-title {
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .brand-text-sub {
            font-size: 0.78rem;
            color: #e0f2fe;
        }

        .shell-header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.8rem;
            color: #e0f2fe;
        }

        .pill {
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid rgba(191, 219, 254, 0.9);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            background: rgba(15, 23, 42, 0.08);
        }

        .pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #bbf7d0;
        }

        .content {
            padding: 22px 24px 24px;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1.35fr);
            gap: 24px;
        }

        @media (max-width: 900px) {
            .shell {
                border-radius: 18px;
            }
            .content {
                grid-template-columns: 1fr;
            }
            body {
                padding: 12px;
            }
        }

        h1 {
            margin: 0 0 6px;
            font-size: 1.7rem;
            color: #0f172a;
        }

        .subtitle {
            margin: 0 0 18px;
            color: #64748b;
            font-size: 0.95rem;
        }

        .step-row {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
        }

        .step {
            flex: 1;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f0f9ff;
            border: 1px solid #dbeafe;
            color: #0f172a;
        }

        .step span.icon {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            background: #e0f2fe;
            color: #0369a1;
        }

        .errors,
        .success {
            border-radius: 12px;
            padding: 9px 11px;
            font-size: 0.83rem;
            margin-bottom: 12px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .errors {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .success {
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .panel {
            border-radius: 18px;
            border: 1px solid #dbeafe;
            padding: 14px 14px 16px;
            background: #ffffff;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.86rem;
            color: #0f172a;
            font-weight: 600;
        }

        .panel-tag {
            font-size: 0.75rem;
            padding: 3px 9px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .upload-area {
            border: 1.5px dashed #bfdbfe;
            border-radius: 16px;
            padding: 22px 18px;
            background: #f9fbff;
            text-align: center;
            cursor: pointer;
            transition: 0.18s;
        }

        .upload-area:hover {
            background: #e0f2ff;
            border-color: #60a5fa;
        }

        .upload-area input[type=file] {
            display: none;
        }

        .upload-main-text {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .upload-secondary-text {
            font-size: 0.82rem;
            color: #64748b;
        }

        .upload-badge {
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 4px 10px;
            background: #dbeafe;
            font-size: 0.78rem;
            color: #1d4ed8;
        }

        .file-meta {
            margin-top: 10px;
            font-size: 0.8rem;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .file-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            background: #e0f2fe;
            font-size: 0.78rem;
            color: #0369a1;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .hint {
            display: block;
            margin-top: 8px;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        .preview {
            margin-top: 12px;
            border-radius: 14px;
            background: #eff6ff;
            padding: 10px;
            display: none;
            justify-content: center;
            align-items: center;
            max-height: 230px;
            border: 1px solid #dbeafe;
        }

        .preview img {
            max-width: 100%;
            max-height: 210px;
            border-radius: 10px;
        }

        .actions {
            margin-top: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            padding: 9px 18px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(to right, #0ea5e9, #38bdf8);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.45);
            transition: transform 0.08s ease, box-shadow 0.08s ease, opacity 0.08s ease;
        }

        .btn-primary:hover {
            opacity: 0.96;
        }

        .btn-primary:active {
            transform: translateY(1px);
            box-shadow: 0 6px 16px rgba(56, 189, 248, 0.5);
        }

        .btn-secondary {
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid #cbd5f5;
            background: #f8fafc;
            color: #475569;
            font-size: 0.8rem;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .right-column {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .output-title {
            font-size: 0.84rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
        }

        .output-panel {
            border-radius: 18px;
            background: #f0f9ff;
            border: 1px solid #bfdbfe;
            padding: 12px;
        }

        .output-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            font-size: 0.78rem;
            color: #64748b;
        }

        .badge-soft {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 0.7rem;
        }

        .copy-btn {
            border-radius: 999px;
            padding: 4px 10px;
            border: 1px solid #bfdbfe;
            background: #e0f2fe;
            color: #0369a1;
            cursor: pointer;
            font-size: 0.76rem;
        }

        .copy-btn:hover {
            background: #bae6fd;
        }

        .output-box {
            border-radius: 12px;
            background: #ffffff;
            color: #0f172a;
            padding: 12px;
            min-height: 260px;
            max-height: 380px;
            overflow-y: auto;
            white-space: pre-wrap;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.9rem;
        }

        .footer-note {
            padding: 8px 24px 14px;
            border-top: 1px solid #e2e8f0;
            font-size: 0.8rem;
            color: #64748b;
            display: flex;
            justify-content: space-between;
            gap: 8px;
            background: #f8fafc;
        }

        @media (max-width: 600px) {
            .footer-note {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="shell">
    <div class="shell-header">
        <div class="brand">
            <div class="brand-icon">📄</div>
            <div>
                <div class="brand-text-title">InsightMe OCR</div>
                <div class="brand-text-sub">Turn document images into clean, editable text</div>
            </div>
        </div>
        <div class="shell-header-right">
            <span class="pill">
                <span class="pill-dot"></span>
                Tesseract OCR active
            </span>
        </div>
    </div>

    <div class="content">
        <div>
            <div class="step-row">
                <div class="step">
                    <span class="icon">1</span>
                    Upload your document image
                </div>
                <div class="step">
                    <span class="icon">2</span>
                    Click <strong>Extract Text</strong>
                </div>
            </div>

            <h1>Upload document</h1>
            <p class="subtitle">
                Drop a clean scan or photo of your document. InsightMe will extract the text for you using OCR.
            </p>

            @if ($errors->any())
                <div class="errors">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('extractedText'))
                <div class="success">
                    ✅ Text extracted successfully. You can copy or refine it on the right.
                </div>
            @endif

            <div class="panel">
                <div class="panel-header">
                    <span>Document upload</span>
                    <span class="panel-tag">Images only</span>
                </div>

                <form id="ocr-form" method="POST" action="{{ route('scanner.extract') }}" enctype="multipart/form-data">
                    @csrf

                    <label class="upload-area" id="upload-area">
                        <div class="upload-main-text">Click to choose a file or drag & drop</div>
                        <div class="upload-secondary-text">
                            Recommended formats: JPG, PNG, BMP, TIFF
                        </div>
                        <div class="upload-badge">
                            <span>⬆</span>
                            Max ~10 MB · higher resolution works best
                        </div>
                        <input type="file" name="document" id="document" accept="image/*">
                    </label>

                    <div class="file-meta" id="file-meta" style="display:none;">
                        <div class="file-pill">
                            <span>📎</span>
                            <span id="file-name"></span>
                        </div>
                    </div>

                    <small class="hint">
                        Tip: Place your document on a flat surface with good lighting for more accurate OCR.
                    </small>

                    <div class="preview" id="preview">
                        <img id="preview-image" alt="Document preview">
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn-primary">
                            <span>⚡</span>
                            <span>Extract Text</span>
                        </button>
                        <button type="button" class="btn-secondary" id="clear-file">
                            Clear selection
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="right-column">
            <div class="output-title">Extracted Text</div>
            <div class="output-panel">
                <div class="output-toolbar">
                    <div class="badge-soft">
                        <span>🧠</span> OCR result
                    </div>
                    <button class="copy-btn" type="button" id="copy-text">
                        Copy text
                    </button>
                </div>
                <div class="output-box" id="output-box">
@if (session('extractedText'))
{{ session('extractedText') }}
@else
The extracted text will appear here after you upload a document and click “Extract Text”.
@endif
                </div>
            </div>
        </div>
    </div>

    <div class="footer-note">
        <span>Need better accuracy? Try a higher-resolution image or a straight-on scan of your document.</span>
        <span>Powered by Tesseract OCR · Processed securely on your server</span>
    </div>
</div>

<script>
    const uploadArea   = document.getElementById('upload-area');
    const fileInput    = document.getElementById('document');
    const preview      = document.getElementById('preview');
    const previewImage = document.getElementById('preview-image');
    const fileMeta     = document.getElementById('file-meta');
    const fileNameSpan = document.getElementById('file-name');
    const clearBtn     = document.getElementById('clear-file');
    const copyBtn      = document.getElementById('copy-text');
    const outputBox    = document.getElementById('output-box');

    uploadArea.addEventListener('click', () => fileInput.click());

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.style.background = '#e0f2ff';
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.style.background = '#f9fbff';
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.style.background = '#f9fbff';
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            updatePreview();
        }
    });

    fileInput.addEventListener('change', updatePreview);

    function updatePreview() {
        const file = fileInput.files[0];
        if (!file) {
            preview.style.display   = 'none';
            fileMeta.style.display  = 'none';
            previewImage.src        = '';
            fileNameSpan.textContent = '';
            return;
        }

        fileNameSpan.textContent = file.name;
        fileMeta.style.display   = 'flex';

        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src  = e.target.result;
            preview.style.display = 'flex';
        };
        reader.readAsDataURL(file);
    }

    clearBtn.addEventListener('click', () => {
        fileInput.value        = '';
        previewImage.src       = '';
        preview.style.display  = 'none';
        fileMeta.style.display = 'none';
        fileNameSpan.textContent = '';
    });

    copyBtn.addEventListener('click', () => {
        const text = outputBox.innerText || outputBox.textContent;
        if (!text.trim()) return;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.textContent = 'Copied!';
            setTimeout(() => copyBtn.textContent = 'Copy text', 1200);
        }).catch(() => {});
    });
</script>
</body>
</html>
