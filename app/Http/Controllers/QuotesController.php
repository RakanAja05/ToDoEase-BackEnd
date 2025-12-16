<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class QuotesController extends Controller
{
    public function random()
    {
        try {
            // Try fetching from external API
            $response = Http::timeout(5)->withoutVerifying()->get('https://api.quotable.io/random');

            if ($response->ok()) {
                $data = $response->json();
                return response()->json([
                    'success' => true,
                    'data' => [
                        'text' => $data['content'] ?? null,
                        'author' => $data['author'] ?? null,
                    ],
                ]);
            }
        } catch (\Exception $e) {
            // Fallback to local quotes if API fails
        }

        // Fallback quotes when API is unavailable
        $fallbackQuotes = [
            ['text' => 'The secret of getting ahead is getting started.', 'author' => 'Mark Twain'],
            ['text' => 'Success is not final, failure is not fatal: it is the courage to continue that counts.', 'author' => 'Winston Churchill'],
            ['text' => 'Believe you can and you\'re halfway there.', 'author' => 'Theodore Roosevelt'],
            ['text' => 'The only way to do great work is to love what you do.', 'author' => 'Steve Jobs'],
            ['text' => 'Don\'t watch the clock; do what it does. Keep going.', 'author' => 'Sam Levenson'],
            ['text' => 'You are never too old to set another goal or to dream a new dream.', 'author' => 'C.S. Lewis'],
        ];

        $quote = $fallbackQuotes[array_rand($fallbackQuotes)];

        return response()->json([
            'success' => true,
            'data' => $quote,
        ]);
    }
}
