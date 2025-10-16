<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class GoogleAIAPI
{
    public static function callAPI(string $prompt): mixed
    {
        if (empty($prompt) || strlen($prompt) > 2500) {
            throw new \InvalidArgumentException('Prompt is required and must be a string with a maximum length of 500.');
        }

        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            throw new \RuntimeException('Error: API key is missing.');
        }

        try {
            $response = Http::withHeaders([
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
                return $response->json();
            }

            throw new \RuntimeException('Error: ' . $response->body());
        } catch (ConnectionException $e) {
            throw new \RuntimeException('Connection error: Unable to reach the API.');
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
