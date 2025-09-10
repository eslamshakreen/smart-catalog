<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AiClientService
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey  = (string) (config('services.ai.key') ?? env('AI_API_KEY', ''));
        $this->baseUrl = rtrim((string) (config('services.ai.base_url', env('AI_BASE_URL', 'https://api.openai.com/v1'))), '/');
    }

    /**
     * Send a chat completion request and return generated text.
     *
     * @param string $prompt Arabic-friendly prompt
     * @param string $model  OpenAI-style model name (e.g., gpt-4o-mini)
     */
    public function generateText(string $prompt, string $model = 'gpt-4o-mini'): string
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException('AI API key is not configured (AI_API_KEY).');
        }

        $payload = [
            'model'    => $model,
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful assistant. Always answer in Arabic concisely unless asked otherwise.'],
                ['role' => 'user',   'content' => $prompt],
            ],
            'temperature' => 0.7,
        ];

        $response = Http::timeout(20)
            ->withToken($this->apiKey)
            ->acceptJson()
            ->post($this->baseUrl.'/chat/completions', $payload);

        if (!$response->successful()) {
            logger()->error('AI request failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            throw new \RuntimeException('AI request failed: '.$response->status());
        }

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }
}
