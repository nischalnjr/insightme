<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use thiagoalessio\TesseractOCR\TesseractOCR;

class DocumentScannerController extends Controller
{
    /**
     * Show the scan page (/scan-document)
     */
    public function index()
    {
        // Make sure you have resources/views/scanner.blade.php
        return view('scanner');
    }

    /**
     * Handle form POST from /scan-document (page version)
     * Uses the temporary uploaded file directly (no storage).
     */
    public function extract(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:jpeg,jpg,png,bmp',
        ]);

        $file = $request->file('document');

        if (!$file->isValid()) {
            return back()->withErrors([
                'document' => 'Upload error: invalid file.',
            ]);
        }

        // Use the temporary path PHP creates for the upload
        $absolutePath = $file->getRealPath();

        if (!file_exists($absolutePath)) {
            return back()->withErrors([
                'document' => 'OCR error: temporary upload file not found.',
            ]);
        }

        // Optional: custom temp dir for Tesseract (still only temp)
        $tempDir = sys_get_temp_dir(); // OS temp directory

        try {
            $text = (new TesseractOCR($absolutePath))
                ->executable('C:\Program Files\Tesseract-OCR\tesseract.exe') // adjust if needed
                ->tempDir($tempDir)
                ->lang('eng')
                ->run();
        } catch (\Throwable $e) {
            return back()->withErrors([
                'document' => 'OCR error: ' . $e->getMessage(),
            ]);
        }

        return back()->with('extractedText', $text);
    }

    /**
     * JSON OCR endpoint for chat (+ button in Ollama chat)
     * Route: POST /ocr-extract-chat  (name: ocr.extract.chat)
     * Also uses the temporary uploaded file directly.
     */
    public function extractForChat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'document' => 'required|file|mimes:jpeg,jpg,png,bmp',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $file = $request->file('document');

        if (!$file->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Upload error: invalid file.',
            ], 400);
        }

        $absolutePath = $file->getRealPath();

        if (!file_exists($absolutePath)) {
            return response()->json([
                'success' => false,
                'message' => 'OCR error: temporary upload file not found.',
            ], 500);
        }

        $tempDir = sys_get_temp_dir(); // OS temp directory

        try {
            $text = (new TesseractOCR($absolutePath))
                ->executable('C:\Program Files\Tesseract-OCR\tesseract.exe')
                ->tempDir($tempDir)
                ->lang('eng')
                ->run();
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'OCR error: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'text'    => $text,
        ]);
    }
}
