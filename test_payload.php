<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$apiKey = env('GEMINI_API_KEY');

$contents = [
    [
        'role' => 'model',
        'parts' => [['text' => 'Hi there! I am your AI assistant. How can I help you manage your hotel today?']]
    ],
    [
        'role' => 'user',
        'parts' => [['text' => 'what is this']]
    ],
    [
        'role' => 'model',
        'parts' => [['text' => 'I am an AI assistant.']]
    ],
    [
        'role' => 'user',
        'parts' => [['text' => 'what is this project']]
    ]
];

try {
    $response = Illuminate\Support\Facades\Http::withoutVerifying()
        ->withOptions([
            'curl' => [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            ]
        ])
        ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent?key=" . $apiKey, [
            'contents' => $contents
        ]);
    echo "Status: " . $response->status() . "\n";
    echo "Body: " . $response->body() . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
