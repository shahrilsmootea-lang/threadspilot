<?php

namespace App\Services\AI;

use App\Contracts\CopywritingServiceInterface;
use Illuminate\Support\Facades\Log;
use OpenAI;
use OpenAI\Client;

class OpenAiCopywritingService implements CopywritingServiceInterface
{
    protected Client $client;

    public function __construct()
    {
        $this->client = OpenAI::client(config('services.openai.api_key'));
    }

    public function generate(array $params): array
    {
        $prompt = $this->buildPrompt($params);

        $response = $this->client->chat()->create([
            'model' => config('services.openai.model'),
            'messages' => [
                ['role' => 'system', 'content' => 'Anda adalah pembantu copywriting untuk peniaga Malaysia di platform Threads. Balas HANYA dalam format JSON: {"caption": "...", "hooks": ["...", "..."], "hashtags": ["#...", "#..."]}.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.8,
        ]);

        $content = $response->choices[0]->message->content ?? '{}';
        $decoded = json_decode($content, true);

        if (! is_array($decoded) || ! isset($decoded['caption'])) {
            Log::warning('OpenAiCopywritingService: unexpected response shape', ['content' => $content]);

            return ['caption' => '', 'hooks' => [], 'hashtags' => []];
        }

        return [
            'caption' => $decoded['caption'] ?? '',
            'hooks' => $decoded['hooks'] ?? [],
            'hashtags' => $decoded['hashtags'] ?? [],
        ];
    }

    protected function buildPrompt(array $params): string
    {
        $niche = $params['niche'] ?? 'bisnes';
        $length = $params['length'] ?? 'sederhana';
        $tone = $params['tone'] ?? 'santai';
        $language = $params['language'] ?? 'rojak';
        $link = $params['product_link'] ?? null;

        $lengthMap = ['pendek' => '1-2 ayat pendek', 'sederhana' => '3-4 ayat', 'panjang' => '5-7 ayat'];
        $toneMap = ['santai' => 'santai dan mesra', 'hardsell' => 'hard-sell dan mendesak', 'lucu' => 'lucu dan santai', 'formal' => 'formal dan profesional'];
        $langMap = ['bm' => 'Bahasa Melayu penuh', 'en' => 'Bahasa Inggeris', 'rojak' => 'campuran BM dan English (rojak) macam bahasa media sosial Malaysia'];

        $prompt = "Jana caption Threads untuk niche {$niche}, panjang: {$lengthMap[$length]}, tone: {$toneMap[$tone]}, bahasa: {$langMap[$language]}.";
        $prompt .= ' Sertakan juga 3-5 cadangan hook ayat pembuka yang viral, dan 5-6 cadangan hashtag berkaitan niche tersebut.';

        if ($link) {
            $prompt .= " Produk ada link: {$link} — sebut secara semula jadi dalam caption bahawa link ada di bio/komen.";
        }

        return $prompt;
    }
}
