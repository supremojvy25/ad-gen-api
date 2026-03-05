<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductNameController extends Controller
{
    private $apiKey;
    private $url;

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY');
        $this->url = "https://api.openai.com/v1/chat/completions";
    }

    public function generate(Request $request)
    {
        $request->validate([
            'product_description' => 'required',
            'vibe_words' => 'required'
        ]);

        $productDescription = $request->product_description;
        $vibeWords = $request->vibe_words;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$this->apiKey,
            'Content-Type' => 'application/json'
        ])->post($this->url, [
            "model" => "gpt-3.5-turbo",
            "messages" => [
                [
                    "role" => "system",
                    "content" => "Generate product names."
                ],
                [
                    "role" => "user",
                    "content" => "Product description: $productDescription\nvibe words: $vibeWords"
                ]
            ],
            "temperature" => 0.8,
            "max_tokens" => 64
        ]);

        $content = $response['choices'][0]['message']['content'] ?? '';

        $names = array_map('trim', preg_split('/[\n,]+/', $content));

        return response()->json([
            'product_names' => $names
        ]);
    }
}