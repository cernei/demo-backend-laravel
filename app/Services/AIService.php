<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIService
{
    public function embedding(string $input): array
    {
        $openAiResponse = Http::withToken(config('services.openai.api_key'))
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.openai.com/v1/embeddings', [
                'model' => config('services.openai.embedding_model', config('services.openai.embedding_model')),
                'input' => $input,
            ])
            ->throw();

        return $openAiResponse->json('data.0.embedding');
    }

    public function run($query, $products)
    {
        $openAiResponse = Http::withToken(config('services.openai.api_key'))
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', config('services.openai.model')),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Recommend the most relevant products for the customer query using only the supplied product data. Be concise.',
                    ],
                    [
                        'role' => 'user',
                        'content' => json_encode([
                            'query' => $query,
                            'products' => $products,
                        ], JSON_THROW_ON_ERROR),
                    ],
                ],
            ]);

        if ($openAiResponse->failed()) {
            return response()->json([
                'message' => 'OpenAI product suggestions are unavailable.',
                'results' => $products,
            ], 502);
        }

        return $openAiResponse->json('choices.0.message.content');
    }
}
