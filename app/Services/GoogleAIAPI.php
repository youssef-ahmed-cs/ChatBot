<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class GoogleAIAPI
{
    public static function callAPI(string $prompt): mixed
    {
        $apiKey = config('Gemini.gemini_api_key');
        if (!$apiKey) {
            throw new \RuntimeException('Error: Gemini API key is not configured.');
        }

        try {
            $response = Http::timeout(30)
                ->retry(3, 100)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    return $data['candidates'][0]['content']['parts'][0]['text'];
                }

                throw new \RuntimeException('Error: Unexpected API response structure.');
            }

            $errorMessage = $response->json('error.message') ?? $response->body();
            throw new \RuntimeException("API Error ({$response->status()}): {$errorMessage}");

        } catch (ConnectionException $e) {
            throw new \RuntimeException('Connection error: Unable to reach the Gemini API.');
        } catch (\Exception $e) {
            if ($e instanceof \RuntimeException) {
                throw $e;
            }
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
