<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'conversation' => 'required|array',
            'conversation.*.role' => 'required|string',
            'conversation.*.text' => 'required|string',
        ]);

        $contents = collect($validated['conversation'])->map(function ($msg) {
            return [
                'role'  => $msg['role'],
                'parts' => [['text' => $msg['text']]],
            ];
        })->values()->all();

        $model = config('services.gemini.model');
        $key   = config('services.gemini.key');

        $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
            'contents' => $contents,
            'systemInstruction' => [
                'parts' => [['text' => 'jawab hanya dengan menggunakan bahasa indonesia, tanpa menggunakan markdown, jangan ada tanda (*) dan tanda yg mengganggu']],
            ],
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }

        $output = $response->json('candidates.0.content.parts.0.text') ?? '';

        return response()->json(['output' => $output]);
    }
}