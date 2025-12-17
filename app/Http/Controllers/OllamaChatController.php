<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OllamaChatController extends Controller
{
    public function index()
    {
        // renders resources/views/ollama_chat.blade.php
        return view('ollama_chat');
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = $request->input('message');

        try {
            // Talk directly to Ollama's HTTP API
            $response = Http::post('http://127.0.0.1:11434/api/chat', [
                'model' => 'gemma3:4b', // change if you use another model
                'messages' => [
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'stream' => false,
            ]);

            if (!$response->ok()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ollama error: '.$response->body(),
                ], 500);
            }

            $data = $response->json();
            $assistantText = $data['message']['content'] ?? '(No response)';

            return response()->json([
                'success' => true,
                'reply'   => $assistantText,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error talking to Ollama: '.$e->getMessage(),
            ], 500);
        }
    }
}
