<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        // show the chat UI
        return view('chat');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $data['message'];
        $apiKey      = config('services.gemini.key');

        if (empty($apiKey)) {
            return response()->json([
                'reply' => 'Gemini API key is missing. Please set GEMINI_API_KEY in .env.',
            ]);
        }

        try {
            $model = 'gemini-2.0-flash'; // works with the v1 API
            $url   = 'https://generativelanguage.googleapis.com/v1/models/' .
                     $model . ':generateContent?key=' . $apiKey;

            $response = Http::post($url, [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' =>
                                    "You are a friendly educational assistant for students. " .
                                    "Keep answers short, practical, and focused on studying.\n\n" .
                                    "User: " . $userMessage,
                            ],
                        ],
                    ],
                ],
            ]);

            if (! $response->successful()) {
                return response()->json([
                    'reply' => 'Gemini error: ' . $response->body(),
                ]);
            }

            $json  = $response->json();
            $reply = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (! $reply) {
                return response()->json([
                    'reply' => 'Unexpected Gemini response: ' . json_encode($json),
                ]);
            }

            return response()->json(['reply' => $reply]);
        } catch (\Throwable $e) {
            return response()->json([
                'reply' => 'Exception: ' . $e->getMessage(),
            ]);
        }
    }
}
