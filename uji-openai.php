<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Menghubungkan ke ChatGPT...\n";

$response = Illuminate\Support\Facades\Http::withToken(
    config('services.openai.api_key')
)->timeout(60)->post(
    'https://api.openai.com/v1/responses',
    [
        'model' => config('services.openai.model'),
        'input' => 'Balas hanya: Koneksi ChatGPT berhasil.'
    ]
);

echo "Status HTTP: " . $response->status() . "\n";

echo $response->json('output.0.content.0.text')
    ?? $response->body();

echo "\n";
