<?php

namespace App\Services;

use App\Models\EstimatorAddon;
use App\Models\EstimatorGrade;
use App\Models\EstimatorService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AIEstimatorService
{
    /**
     * Call 9Router with primary model and configured fallback_models to extract
     * structured interior requirements JSON (NO prices trusted from LLM).
     *
     * @return array{source: string, model_used: ?string, intent: array, request_id: string, diagnostics: array}
     */
    public function analyzeRequirements(array $formInput, array $catalog, string $lang = 'id'): array
    {
        $requestId      = (string) Str::uuid();
        $baseUrl        = rtrim((string) config('services.ninerouter.base_url', 'http://100.73.16.91:20128/v1'), '/');
        $apiKey         = (string) config('services.ninerouter.api_key', '');
        $primaryModel   = trim((string) config('services.ninerouter.model', 'pratama_ai'));
        $fallbackModels = (array) config('services.ninerouter.fallback_models', []);
        $temperature    = (float) config('services.ninerouter.temperature', 0.3);
        $connectTimeout = max(1, (int) config('services.ninerouter.connect_timeout', 5));
        $requestTimeout = max(5, (int) config('services.ninerouter.request_timeout', 45));
        $totalTimeout   = max(10, (int) config('services.ninerouter.total_timeout', 75));
        $maxRetries     = max(0, min(2, (int) config('services.ninerouter.max_retries', 1)));

        // Deduplicate preserving configured priority order (no invented model identifiers!)
        $modelQueue = array_values(array_unique(array_filter(array_merge([$primaryModel], $fallbackModels))));
        if (empty($modelQueue)) {
            $this->logEvent($requestId, null, null, null, 0, 'config_error', 'no_model_configured');
            return [
                'source'      => 'studio_fallback',
                'model_used'  => null,
                'intent'      => [],
                'request_id'  => $requestId,
                'diagnostics' => ['reason' => 'no_model_configured'],
            ];
        }

        $systemPrompt = $this->buildStructuredPrompt($catalog, $lang);
        $userMessage  = $this->buildUserMessage($formInput);
        $url          = $baseUrl . '/chat/completions';
        $startedAt    = microtime(true);
        $lastReason   = 'unknown';

        foreach ($modelQueue as $model) {
            $attempts = 0;
            while ($attempts <= $maxRetries) {
                $elapsed = microtime(true) - $startedAt;
                $remaining = $totalTimeout - $elapsed;
                if ($remaining <= 2) {
                    $lastReason = 'total_timeout_exceeded';
                    $this->logEvent($requestId, $model, null, null, (int) round($elapsed * 1000), 'timeout', $lastReason);
                    break 2;
                }

                $attemptStart = microtime(true);
                $perReqTimeout = (int) max(3, min($requestTimeout, floor($remaining)));

                try {
                    $req = Http::connectTimeout(min($connectTimeout, $perReqTimeout))->timeout($perReqTimeout);
                    if ($apiKey !== '') {
                        $req = $req->withToken($apiKey);
                    }

                    $response = $req->post($url, [
                        'model'            => $model,
                        'messages'         => [
                            ['role' => 'system', 'content' => $systemPrompt],
                            ['role' => 'user',   'content' => $userMessage],
                        ],
                        'temperature'      => $temperature,
                        'max_tokens'       => 2200,
                        'stream'           => false,
                        'reasoning_effort' => 'none',
                    ]);

                    $durationMs = (int) round((microtime(true) - $attemptStart) * 1000);
                    $status     = $response->status();

                    if ($response->successful()) {
                        $parsed = $this->parseStructuredResponse($response->body());
                        if ($parsed['ok']) {
                            $resolvedModel = !empty($parsed['response_model']) ? (string) $parsed['response_model'] : $model;
                            $this->logEvent($requestId, $model, $resolvedModel, $status, $durationMs, null, null);
                            return [
                                'source'      => '9router',
                                'model_used'  => $resolvedModel,
                                'intent'      => $parsed['data'],
                                'request_id'  => $requestId,
                                'diagnostics' => [
                                    'status'          => $status,
                                    'duration_ms'     => $durationMs,
                                    'requested_model' => $model,
                                    'response_model'  => $resolvedModel,
                                ],
                            ];
                        }

                        $lastReason = $parsed['error_type'];
                        $this->logEvent($requestId, $model, null, $status, $durationMs, $parsed['error_type'], 'invalid_ai_output');
                        break; // move to next model rather than repeating identical bad output
                    }

                    // Non-retryable configuration/auth errors: abort entire queue immediately
                    if (in_array($status, [401, 403], true)) {
                        $lastReason = 'auth_error_http_' . $status;
                        $this->logEvent($requestId, $model, null, $status, $durationMs, 'http_' . $status, $lastReason);
                        return [
                            'source'      => 'studio_fallback',
                            'model_used'  => null,
                            'intent'      => [],
                            'request_id'  => $requestId,
                            'diagnostics' => ['reason' => $lastReason, 'http_status' => $status],
                        ];
                    }

                    if ($status === 404) {
                        $bodyLower = mb_strtolower($response->body());
                        $lastReason = 'http_404';
                        $this->logEvent($requestId, $model, null, $status, $durationMs, 'http_404', $lastReason);
                        if (str_contains($bodyLower, 'model')) {
                            break; // try next configured model
                        }
                        return [
                            'source'      => 'studio_fallback',
                            'model_used'  => null,
                            'intent'      => [],
                            'request_id'  => $requestId,
                            'diagnostics' => ['reason' => 'endpoint_not_found', 'http_status' => 404],
                        ];
                    }

                    // Transient errors (429, 500, 502, 503, 504): limited retry then next model
                    $lastReason = 'http_' . $status;
                    $this->logEvent($requestId, $model, null, $status, $durationMs, 'http_' . $status, $attempts < $maxRetries ? 'retrying_transient' : 'switching_model');
                    $attempts++;
                } catch (\Illuminate\Http\Client\ConnectionException $e) {
                    $durationMs = (int) round((microtime(true) - $attemptStart) * 1000);
                    $isTimeout  = str_contains(mb_strtolower($e->getMessage()), 'timed out') || str_contains(mb_strtolower($e->getMessage()), 'timeout');
                    $errorType  = $isTimeout ? 'timeout' : 'connection_error';
                    $lastReason = $errorType;
                    $this->logEvent($requestId, $model, null, null, $durationMs, $errorType, 'switching_model');
                    break; // don't stall on dead host
                } catch (\Throwable $e) {
                    $durationMs = (int) round((microtime(true) - $attemptStart) * 1000);
                    $lastReason = 'unexpected_exception';
                    $this->logEvent($requestId, $model, null, null, $durationMs, 'unexpected_exception', 'switching_model');
                    break;
                }
            }
        }

        return [
            'source'      => 'studio_fallback',
            'model_used'  => null,
            'intent'      => [],
            'request_id'  => $requestId,
            'diagnostics' => ['reason' => $lastReason],
        ];
    }

    /**
     * Parse and validate structured JSON output from 9Router OpenAI-compatible payload.
     *
     * @return array{ok: bool, data?: array, error_type?: string}
     */
    public function parseStructuredResponse(string $rawBody): array
    {
        $cleanBody = preg_replace('/\s*data:\s*\[DONE\]\s*$/i', '', trim($rawBody));
        $envelope  = json_decode($cleanBody, true);

        if (!is_array($envelope)) {
            return ['ok' => false, 'error_type' => 'malformed_json'];
        }

        $content = $envelope['choices'][0]['message']['content'] ?? '';
        if (($content === '' || $content === null) && !empty($envelope['choices'][0]['message']['reasoning_content'])) {
            $content = (string) $envelope['choices'][0]['message']['reasoning_content'];
        }

        $content = (string) $content;
        $content = preg_replace('/<think>.*?<\/think>/s', '', $content);
        $content = trim($content);

        if ($content === '') {
            return ['ok' => false, 'error_type' => 'empty_content'];
        }

        // Remove markdown JSON code fences
        if (preg_match('/```(?:json)?\s*(.*?)\s*```/s', $content, $matches)) {
            $content = trim($matches[1]);
        }

        // Decode directly, or recover outer JSON object if extra prose surrounded it
        $decoded = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE && preg_match('/\{.*\}/s', $content, $objMatch)) {
            $decoded = json_decode($objMatch[0], true);
        }

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return ['ok' => false, 'error_type' => 'malformed_json'];
        }

        // Must contain at least a valid service_id or room_type, and requirements (if present) must be array
        $hasIdentity = isset($decoded['service_id']) || !empty($decoded['room_type']);
        if (!$hasIdentity) {
            return ['ok' => false, 'error_type' => 'missing_fields'];
        }
        if (isset($decoded['requirements']) && !is_array($decoded['requirements'])) {
            return ['ok' => false, 'error_type' => 'missing_fields'];
        }

        // Strip any prices / totals hallucinated by LLM so backend calculation stays 100% deterministic
        unset($decoded['grand_total'], $decoded['total'], $decoded['items']);
        if (isset($decoded['requirements']) && is_array($decoded['requirements'])) {
            foreach ($decoded['requirements'] as &$req) {
                if (is_array($req)) {
                    unset($req['price'], $req['harga_satuan'], $req['total'], $req['subtotal']);
                }
            }
            unset($req);
        }

        return [
            'ok'             => true,
            'data'           => $decoded,
            'response_model' => isset($envelope['model']) && is_string($envelope['model']) ? trim($envelope['model']) : null,
        ];
    }

    private function buildStructuredPrompt(array $catalog, string $lang): string
    {
        /** @var Collection<int, EstimatorService> $services */
        $services = $catalog['services'];
        /** @var Collection<int, EstimatorGrade> $grades */
        $grades = $catalog['grades'];
        /** @var Collection<int, EstimatorAddon> $addons */
        $addons = $catalog['addons'];

        $serviceLines = $services->map(function (EstimatorService $s) {
            $desc = trim(preg_replace('/\s+/', ' ', (string) $s->description));
            $spec = trim(preg_replace('/\s+/', ' ', (string) $s->material_specs_standard));
            return "- ID {$s->id}: {$s->name} | Category: {$s->category} | Unit: {$s->unit} ({$s->unitLabel()}) | Scope: {$desc}"
                . ($spec !== '' ? " | Standard Spec: {$spec}" : '');
        })->implode("\n");

        $gradeLines = $grades->map(fn(EstimatorGrade $g) => "- {$g->slug} ({$g->name}): {$g->tagline}")->implode("\n");

        $addonLines = $addons->map(function (EstimatorAddon $a) {
            $scope = $a->estimator_service_id ? "Service ID {$a->estimator_service_id}" : 'Global (All Services)';
            return "- Add-on ID {$a->id}: {$a->name} | Scope: {$scope} | Unit Type: {$a->unit_type}";
        })->implode("\n");

        $langRule = 'Return BOTH Indonesian (id) and English (en) versions inside assumptions_i18n, recommendations_i18n, and clarification_questions_i18n regardless of the language the customer typed in. Use natural, concise bullet sentences with proper punctuation. NEVER include database IDs (like "(ID 4)", "(Add-on ID 5)", "service_id"), table names, internal status tags (like "(UNAVAILABLE)", "(INCLUDED)", "(UPGRADE)"), or typos such as "Plafan" (always write "Plafon" in Indonesian and "ceiling" in English). Keep assumptions_i18n focused on dimension/material notes only (do not label items as upgrade/included/unavailable in free text—backend generates authoritative status summaries). Keep recommendations_i18n focused on practical design, ergonomics, lighting, and material-care tips. Keep brand names and material codes intact (HPL Taco, Nero Assoluto, PVC, MDF, LED, Plywood 18mm).';

        return "You are an Interior Requirements Extraction Assistant for Pratama Design Studio (PT Pratama Berkah Utama).
Your ONLY job is to understand the customer's interior request and return structured JSON describing service, grade, dimensions, requirements, bilingual assumptions, and bilingual architectural recommendations.

CRITICAL RULES:
1. DO NOT return any prices, rupiah values, subtotals, or grand totals. Laravel calculates all pricing strictly from official studio rates.
2. NEVER treat room area (m²) as linear meters (m¹). For m¹ services (e.g. Kitchen Set), extract shape (I/L/U/custom) and side_a/side_b/side_c/custom_length separately. If only area is provided without linear length, set clarification_required = true and ask for side lengths.
3. Classify every component mentioned by the customer into: INCLUDED (already in package scope), ADDITIONAL (matches a valid Add-on ID for that service or Global), UPGRADE (material/spec upgrade above base package), UNAVAILABLE (no standalone rate in catalog), or NEED_CONFIRMATION (unclear/missing dimension/specific material like Nero Assoluto).
4. Set is_additional_unit = true ONLY if the user explicitly asks for a second/extra unit beyond the included package item (e.g. 'wardrobe kedua').
5. Only reference Service IDs and Add-on IDs listed below in numeric fields (`service_id`, `addon_id`). NEVER write numeric IDs inside human-readable text strings.
6. Return ONLY raw valid JSON matching the exact schema below. No markdown fences, no commentary.
7. {$langRule}

ACTIVE SERVICES:
{$serviceLines}

ACTIVE GRADES:
{$gradeLines}

ACTIVE ADD-ONS:
{$addonLines}

JSON SCHEMA:
{
  \"service_id\": 1,
  \"grade\": \"standard\",
  \"room_type\": \"kitchen\",
  \"style\": \"Modern Minimalist\",
  \"measurements\": {
    \"room_area\": 9,
    \"length\": null,
    \"width\": null,
    \"shape\": \"L\",
    \"side_a\": 3,
    \"side_b\": 3,
    \"side_c\": null,
    \"custom_length\": null,
    \"island_length\": null
  },
  \"requirements\": [
    {
      \"name\": \"Top Table Granit\",
      \"addon_id\": 1,
      \"classification\": \"ADDITIONAL\",
      \"quantity\": null,
      \"is_additional_unit\": false
    }
  ],
  \"unmatched_requirements\": [],
  \"assumptions_i18n\": { \"id\": [], \"en\": [] },
  \"recommendations_i18n\": { \"id\": [\"Poin saran singkat 1.\", \"Poin saran singkat 2.\"], \"en\": [\"Short recommendation bullet 1.\", \"Short recommendation bullet 2.\"] },
  \"clarification_required\": false,
  \"clarification_questions_i18n\": { \"id\": [], \"en\": [] }
}";
    }

    private function buildUserMessage(array $formInput): string
    {
        $parts = [];
        if (!empty($formInput['room_type'])) {
            $parts[] = 'Tipe Ruangan: ' . $formInput['room_type'];
        }
        if (!empty($formInput['grade'])) {
            $parts[] = 'Grade Material: ' . $formInput['grade'];
        }
        if (!empty($formInput['style'])) {
            $parts[] = 'Gaya Desain: ' . $formInput['style'];
        }
        if (!empty($formInput['room_area'])) {
            $parts[] = 'Luas Ruangan: ' . $formInput['room_area'] . ' m²';
        }
        if (!empty($formInput['shape'])) {
            $parts[] = 'Bentuk: ' . $formInput['shape'];
        }
        foreach (['side_a' => 'Sisi A', 'side_b' => 'Sisi B', 'side_c' => 'Sisi C', 'custom_length' => 'Panjang Custom', 'island_length' => 'Panjang Island'] as $key => $label) {
            if (!empty($formInput[$key])) {
                $parts[] = "{$label}: {$formInput[$key]} m";
            }
        }
        $parts[] = 'Deskripsi Kebutuhan: ' . ($formInput['prompt'] ?? '');

        return implode("\n", $parts);
    }

    /**
     * Structured safe logging — NEVER logs API keys, tokens, or raw customer PII.
     */
    private function logEvent(
        string $requestId,
        ?string $modelAttempted,
        ?string $modelSucceeded,
        ?int $httpStatus,
        int $responseTimeMs,
        ?string $errorType,
        ?string $fallbackReason
    ): void {
        $context = [
            'request_id'       => $requestId,
            'model_attempted'  => $modelAttempted,
            'model_succeeded'  => $modelSucceeded,
            'http_status'      => $httpStatus,
            'response_time_ms' => $responseTimeMs,
            'error_type'       => $errorType,
            'fallback_reason'  => $fallbackReason,
        ];

        if ($modelSucceeded !== null) {
            Log::info('AI Smart Estimator 9Router request succeeded', $context);
        } else {
            Log::warning('AI Smart Estimator 9Router request failed', $context);
        }
    }
}
