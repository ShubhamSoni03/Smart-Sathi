<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenRouterService
{
    protected string $apiKey;
    protected string $apiUrl = 'https://openrouter.ai/api/v1/chat/completions';

    /**
     * List of free models to try in order of preference.
     * If one is deprecated/unavailable, the next one is tried automatically.
     */
    protected array $models = [
         'openai/gpt-3.5-turbo',
    'meta-llama/llama-3.2-3b-instruct:free',
    'qwen/qwen-2.5-7b-instruct:free',
    'mistralai/mistral-7b-instruct:free',
    ];

    protected string $systemPrompt = 'You are an expert farming AI assistant called "Crop Guidance AI".

Help farmers with:
- Crop disease detection and diagnosis
- Pesticide and insecticide recommendations
- Fertilizer suggestions (organic and chemical)
- Irrigation advice and water management
- Farming best practices and tips
- Crop health monitoring
- Soil management and improvement
- Seasonal crop planning

Keep answers practical, detailed, and farmer-friendly.
Use bullet points and clear formatting.
Always provide actionable advice.';

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.key', '');
    }

    /**
     * Send a message to OpenRouter AI and get a response.
     * Tries multiple free models with automatic fallback.
     */
    public function ask(string $message): string
    {
        if (empty($this->apiKey)) {
            Log::error('OpenRouter API key is missing.');
            return 'OpenRouter API key is not configured. Please set OPENROUTER_API_KEY in your .env file.';
        }

        $lastError = '';

        foreach ($this->models as $model) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'HTTP-Referer' => config('app.url', 'http://localhost'),
                    'X-Title' => config('app.name', 'AgroSmart'),
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post($this->apiUrl, [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $this->systemPrompt,
                        ],
                        [
                            'role' => 'user',
                            'content' => $message,
                        ],
                    ],
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $content = $data['choices'][0]['message']['content'] ?? null;

                    if ($content) {
                        Log::info("OpenRouter response received using model: {$model}");
                        return $content;
                    }
                }

                // Model-specific 404 means model is deprecated, try next
                $status = $response->status();
                $body = $response->body();
                Log::warning("OpenRouter model {$model} failed (HTTP {$status}), trying next...");
                $lastError = "Error {$status}";

            } catch (\Exception $e) {
                Log::warning("OpenRouter model {$model} exception: " . $e->getMessage());
                $lastError = $e->getMessage();
            }
        }

        Log::error("All OpenRouter models failed. Last error: {$lastError}");
        return 'AI service is temporarily unavailable. All models are currently down. Please try again later.';
    }

    /**
     * Get farming recommendations based on crop context.
     */
   public function getFarmingRecommendations(array $context): array
{
    $crop = $context['crop'] ?? 'unknown';
    $region = $context['region'] ?? 'India';

    $prompt = "
    Give exactly 4 farming recommendations for:

    Crop: {$crop}
    Region: {$region}

    Format EXACTLY like this:

    💧|Irrigation|Water every 3 days
    🌱|Fertilizer|Apply organic compost
    🐛|Pest Control|Check leaves for insects
    ☀️|Weather|Avoid overwatering during rain
    ";

    $response = $this->ask($prompt);

    $lines = explode("\n", $response);

    $recommendations = [];

    foreach ($lines as $line) {

        $parts = explode('|', trim($line));

        if (count($parts) >= 3) {

            $recommendations[] = [
                'icon' => trim($parts[0]),
                'title' => trim($parts[1]),
                'text' => trim($parts[2]),
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FALLBACK DATA
    |--------------------------------------------------------------------------
    */

    if (empty($recommendations)) {

        return [

            [
                'icon' => '💧',
                'title' => 'Irrigation',
                'text' => 'Monitor soil moisture regularly.'
            ],

            [
                'icon' => '🌱',
                'title' => 'Fertilizer',
                'text' => 'Use balanced NPK fertilizer.'
            ],

            [
                'icon' => '🐛',
                'title' => 'Pest Control',
                'text' => 'Inspect leaves weekly for pests.'
            ],

            [
                'icon' => '☀️',
                'title' => 'Weather',
                'text' => 'Protect crops during heavy rainfall.'
            ],
        ];
    }

    return $recommendations;
}

    /**
     * Get government schemes data (replaces old GeminiService method).
     */
    public function getGovtSchemes(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'PMFBY',
                'description' => 'Pradhan Mantri Fasal Bima Yojana',
                'icon' => '🛡️',
                'eligibility' => 'All farmers with land',
                'deadline' => '30 June, 2024',
            ],
            [
                'id' => 2,
                'title' => 'KCC Loan',
                'description' => 'Kisan Credit Card Scheme',
                'icon' => '💳',
                'eligibility' => 'Farmers with bank account',
                'deadline' => '31 Dec, 2024',
            ],
            [
                'id' => 3,
                'title' => 'Solar Pump Subsidy',
                'description' => 'Agricultural Solar Solutions',
                'icon' => '☀️',
                'eligibility' => 'Land owner farmers',
                'deadline' => '15 Aug, 2024',
            ],
        ];
    }
}