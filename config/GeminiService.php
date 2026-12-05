<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiService
{
    public function generateText(string $prompt): string
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new RuntimeException('Gemini API Key belum diatur.');
        }

        $response = Http::timeout(90)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
                'Api-Revision' => '2026-05-20',
            ])
            ->post(
                'https://generativelanguage.googleapis.com/v1beta/interactions',
                [
                    'model' => $model,
                    'input' => $prompt,
                    'store' => false,
                ]
            );

        if ($response->failed()) {
            throw new RuntimeException(
                'Gemini API Error: ' .
                $response->json('error.message', $response->body())
            );
        }

        $steps = $response->json('steps', []);

        $texts = [];

        foreach ($steps as $step) {
            if (($step['type'] ?? '') === 'model_output') {
                foreach ($step['content'] ?? [] as $content) {
                    if (($content['type'] ?? '') === 'text') {
                        $texts[] = $content['text'] ?? '';
                    }
                }
            }
        }

        $result = trim(implode("\n", $texts));

        if ($result === '') {
            throw new RuntimeException('Gemini tidak memberikan jawaban.');
        }

        return $result;
    }
}
