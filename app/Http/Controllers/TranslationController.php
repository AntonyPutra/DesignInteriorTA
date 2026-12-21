<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TranslationController extends Controller
{
    public function translate(Request $request)
    {
        $validated = $request->validate([
            'target'  => 'required|in:en,id',
            'texts'   => 'required|array|max:40',
            'texts.*' => 'nullable|string|max:2500',
        ]);

        $target = $validated['target'];
        $inputTexts = $validated['texts'];

        $results = [];
        $missing = [];
        $missingKeys = [];

        foreach ($inputTexts as $idx => $raw) {
            $text = trim((string) ($raw ?? ''));
            if ($text === '' || mb_strlen($text) < 2) {
                $results[$idx] = $raw ?? '';
                continue;
            }

            $cacheKey = 'i18n_auto_' . $target . '_' . md5($text);
            $cached = Cache::get($cacheKey);
            if (is_string($cached) && $cached !== '') {
                $results[$idx] = $cached;
            } else {
                $results[$idx] = $text; // fallback default
                if (!isset($missing[$text])) {
                    $missing[$text] = $cacheKey;
                    $missingKeys[] = $text;
                }
            }
        }

        if (!empty($missingKeys)) {
            $translatedMap = $this->callNineRouterBatch($missingKeys, $target);
            if (is_array($translatedMap)) {
                foreach ($missingKeys as $orig) {
                    $tr = trim((string) ($translatedMap[$orig] ?? ''));
                    if ($tr !== '') {
                        Cache::forever($missing[$orig], $tr);
                    }
                }
                foreach ($inputTexts as $idx => $raw) {
                    $text = trim((string) ($raw ?? ''));
                    if ($text !== '' && isset($translatedMap[$text]) && trim((string) $translatedMap[$text]) !== '') {
                        $results[$idx] = trim((string) $translatedMap[$text]);
                    }
                }
            }
        }

        return response()->json([
            'target'       => $target,
            'translations' => array_values($results),
        ]);
    }

    private function callNineRouterBatch(array $texts, string $target): ?array
    {
        $baseUrl     = rtrim(config('services.ninerouter.base_url', config('services.ai.base_url', 'http://192.168.1.3:20128/v1')), '/');
        $apiKey      = config('services.ninerouter.api_key', config('services.ai.api_key'));
        $model       = config('services.ninerouter.model', config('services.ai.model', 'pratama_ai'));
        $temperature = 0.1;

        $targetLabel = $target === 'en' ? 'natural, professional English' : 'natural, professional Indonesian (Bahasa Indonesia)';

        // Indexed array payload so model returns exact same count and order
        $payload = array_values($texts);
        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE);

        $systemPrompt = "You are a professional website translator for PT Pratama Berkah Utama (Pratama Design Studio), an interior design & build firm in Jakarta, Indonesia.
Translate each string in the provided JSON array into {$targetLabel}.

STRICT RULES:
1. Preserve brand names, proper nouns, project/location names (e.g. 'Pratama Design Studio', 'PT Pratama Berkah Utama', 'KATA Kopi PIK', 'Jakarta', 'Cengkareng', 'Jelambar', 'PIK', 'Taco', 'Aica'), numbers, units (m², m1, 18mm), and technical codes (HPL, SPC, BoQ, RAB, DED, MEP).
2. Return ONLY a valid JSON array of translated strings with the EXACT same length and order as the input array.
3. No markdown code fences, no commentary, no extra text.";

        try {
            $req = Http::connectTimeout(4)->timeout(30);
            if (!empty($apiKey)) {
                $req = $req->withToken($apiKey);
            }

            $response = $req->post($baseUrl . '/chat/completions', [
                'model'            => $model,
                'messages'         => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $jsonPayload],
                ],
                'temperature'      => $temperature,
                'max_tokens'       => 2500,
                'stream'           => false,
                'reasoning_effort' => 'none',
            ]);

            if (!$response->successful()) {
                Log::warning('Auto-translate 9Router error: HTTP ' . $response->status());
                return null;
            }

            $rawBody = preg_replace('/\s*data:\s*\[DONE\]\s*$/i', '', trim($response->body()));
            $data    = json_decode($rawBody, true) ?: $response->json();
            $content = (string) ($data['choices'][0]['message']['content'] ?? '');
            $content = preg_replace('/<think>.*?<\/think>/s', '', $content);
            $content = preg_replace('/^```json\s*|\s*```$/m', '', trim($content));

            $arr = json_decode($content, true);
            if (!is_array($arr) || count($arr) !== count($payload)) {
                Log::warning('Auto-translate 9Router invalid JSON length.');
                return null;
            }

            $map = [];
            foreach ($payload as $i => $orig) {
                $map[$orig] = is_string($arr[$i]) ? $arr[$i] : $orig;
            }
            return $map;
        } catch (\Throwable $e) {
            Log::warning('Auto-translate exception: ' . $e->getMessage());
            return null;
        }
    }
}
