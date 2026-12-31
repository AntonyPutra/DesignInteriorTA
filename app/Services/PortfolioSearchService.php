<?php

namespace App\Services;

use App\Models\Portfolio;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PortfolioSearchService
{
    /**
     * Daftar stopwords dasar Bahasa Indonesia & Inggris.
     *
     * @var array<int, string>
     */
    private const STOPWORDS = [
        'yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'dengan', 'pada', 'adalah', 'itu', 'ini',
        'atau', 'juga', 'dalam', 'akan', 'ada', 'bisa', 'dapat', 'saya', 'kami', 'kita', 'anda',
        'mereka', 'sebuah', 'suatu', 'secara', 'seperti', 'agar', 'oleh', 'karena', 'jika',
        'ala', 'berkonsep', 'nuansa', 'gaya', 'desain', 'interior', 'ruang', 'ruangan', 'proyek',
        'the', 'and', 'for', 'with', 'that', 'this', 'from', 'into', 'are', 'was', 'were',
        'have', 'has', 'had', 'not', 'but', 'you', 'your', 'our', 'their', 'about', 'can',
        'design', 'room', 'space', 'style', 'project', 'interior',
    ];

    /**
     * Kamus sinonim istilah interior (Indonesia <-> Inggris & variasi konsep)
     * untuk mendukung mekanisme Local Fallback.
     *
     * @var array<string, array<int, string>>
     */
    private const INTERIOR_SYNONYMS = [
        'dapur'         => ['kitchen', 'pantry', 'kitchenset', 'kuliner', 'masak'],
        'kitchen'       => ['dapur', 'pantry', 'kitchenset', 'island'],
        'kamar'         => ['bedroom', 'room', 'tidur', 'master', 'suite'],
        'tidur'         => ['bedroom', 'master', 'kasur', 'bed', 'istirahat'],
        'bedroom'       => ['kamar', 'tidur', 'master', 'suite'],
        'tamu'          => ['living', 'lounge', 'keluarga', 'sofa', 'foyer'],
        'keluarga'      => ['living', 'family', 'lounge', 'sofa', 'tamu'],
        'living'        => ['tamu', 'keluarga', 'lounge', 'sofa'],
        'mandi'         => ['bathroom', 'toilet', 'restroom', 'shower', 'vanity'],
        'bathroom'      => ['mandi', 'toilet', 'shower', 'vanity'],
        'kantor'        => ['office', 'workspace', 'kerja', 'meeting', 'corporate'],
        'kerja'         => ['office', 'workspace', 'kantor', 'desk', 'study'],
        'office'        => ['kantor', 'workspace', 'kerja', 'corporate', 'meeting'],
        'kafe'          => ['cafe', 'coffee', 'kopi', 'fnb', 'bistro', 'resto', 'commercial'],
        'cafe'          => ['kafe', 'coffee', 'kopi', 'fnb', 'bistro', 'resto'],
        'kopi'          => ['coffee', 'cafe', 'kafe', 'bar', 'espresso'],
        'restoran'      => ['restaurant', 'resto', 'dining', 'fnb', 'cafe', 'makan'],
        'booth'         => ['pameran', 'exhibition', 'kiosk', 'tenant', 'pop', 'display'],
        'pameran'       => ['booth', 'exhibition', 'kiosk', 'display'],
        'rumah'         => ['house', 'residential', 'landed', 'home', 'hunian', 'villa'],
        'hunian'        => ['residential', 'house', 'apartment', 'home', 'rumah'],
        'apartemen'     => ['apartment', 'condo', 'studio', 'hunian'],
        'apartment'     => ['apartemen', 'condo', 'studio', 'hunian'],
        'kayu'          => ['wood', 'wooden', 'oak', 'teak', 'jati', 'timber', 'plywood', 'veneer', 'natural'],
        'wood'          => ['kayu', 'oak', 'teak', 'jati', 'timber', 'natural'],
        'oak'           => ['kayu', 'wood', 'japandi', 'scandinavian', 'warm'],
        'hangat'        => ['warm', 'cozy', 'ambient', 'nyaman', 'earthy', 'kayu'],
        'warm'          => ['hangat', 'cozy', 'ambient', 'earthy', 'kayu', 'wood'],
        'terang'        => ['bright', 'natural', 'light', 'daylight', 'airy', 'sunlight', 'putih'],
        'minimalis'     => ['minimalist', 'japandi', 'simpel', 'simple'],
        'minimalist'    => ['minimalis', 'japandi', 'simple', 'simpel'],
        'japandi'       => ['minimalis', 'minimalist', 'japanese', 'scandinavian', 'kayu', 'wood', 'oak', 'warm'],
        'skandinavia'   => ['scandinavian', 'nordic', 'minimalis', 'kayu', 'bright'],
        'scandinavian'  => ['skandinavia', 'nordic', 'minimalist', 'oak', 'bright'],
        'industrial'    => ['industri', 'beton', 'concrete', 'semen', 'ekspos', 'besi', 'steel', 'loft', 'exposed'],
        'beton'         => ['concrete', 'semen', 'ekspos', 'industrial', 'raw'],
        'semen'         => ['concrete', 'beton', 'ekspos', 'industrial'],
        'mewah'         => ['luxury', 'elegan', 'elegant', 'marmer', 'marble', 'gold', 'premium', 'contemporary'],
        'luxury'        => ['mewah', 'elegan', 'marble', 'marmer', 'premium', 'contemporary'],
        'marmer'        => ['marble', 'luxury', 'mewah', 'stone', 'elegan'],
        'modern'        => ['kontemporer', 'contemporary', 'minimalis', 'minimalist', 'sleek'],
        'kontemporer'   => ['contemporary', 'modern', 'sleek', 'elegan'],
        'kompak'        => ['compact', 'kecil', 'mungil', 'hemat', 'small', 'studio', 'efisien'],
        'compact'       => ['kompak', 'small', 'mungil', 'hemat', 'efisien', 'studio'],
        'kecil'         => ['small', 'compact', 'kompak', 'mungil', 'studio'],
    ];

    /**
     * Pencarian semantik portofolio berbasis Text Embedding (9Router) + Cosine Similarity
     * dengan mekanisme Local Fallback otomatis jika API gagal/timeout atau vektor kosong.
     *
     * @return array{
     *     results: Collection<int, Portfolio>,
     *     vector_source: string,
     *     preprocessed_query: string,
     *     tokens: array<int, string>,
     *     expanded_tokens: array<int, string>,
     *     total_candidates: int,
     *     matched_count: int,
     *     elapsed_ms: float
     * }
     */
    public function search(string $query, ?string $categorySlug = null): array
    {
        $startedAt = microtime(true);
        $cleanQuery = trim($query);

        $baseQuery = Portfolio::with('category')
            ->where('status', 'published');

        if ($categorySlug && $categorySlug !== 'all') {
            $baseQuery->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $candidates = $baseQuery->latest()->get();
        $totalCandidates = $candidates->count();

        if ($cleanQuery === '') {
            return [
                'results' => $candidates,
                'vector_source' => 'None',
                'preprocessed_query' => '',
                'tokens' => [],
                'expanded_tokens' => [],
                'total_candidates' => $totalCandidates,
                'matched_count' => $totalCandidates,
                'elapsed_ms' => round((microtime(true) - $startedAt) * 1000, 2),
            ];
        }

        $preprocessedQuery = $this->preprocess($cleanQuery);
        $tokens = $this->tokenize($preprocessedQuery);
        $expandedTokens = $this->expandTokens($tokens);

        // Coba ekstraksi embedding kueri via 9Router API
        $queryVector = $this->generateEmbedding($preprocessedQuery);
        $vectorSource = 'Local Fallback';

        $canUseDenseVectors = false;
        if (is_array($queryVector) && count($queryVector) > 0) {
            $queryDim = count($queryVector);
            $withMatchingVectors = $candidates->filter(
                fn (Portfolio $p) => is_array($p->embedding_vector) && count($p->embedding_vector) === $queryDim
            );

            if ($withMatchingVectors->isNotEmpty()) {
                $canUseDenseVectors = true;
                $vectorSource = '9Router Embedding API';
            }
        }

        $threshold = (!$canUseDenseVectors && count($tokens) >= 2) ? 0.35 : 0.25;

        $scored = $candidates->map(function (Portfolio $portfolio) use (
            $canUseDenseVectors,
            $queryVector,
            $tokens,
            $expandedTokens
        ) {
            $score = 0.0;

            if ($canUseDenseVectors && is_array($portfolio->embedding_vector) && count($portfolio->embedding_vector) === count($queryVector)) {
                $score = $this->cosineSimilarity($queryVector, $portfolio->embedding_vector);
            } else {
                $score = $this->computeLocalFallbackScore($portfolio, $tokens, $expandedTokens);
            }

            $portfolio->similarity_score = round(max(0.0, min(1.0, $score)), 4);

            return $portfolio;
        })
        ->filter(fn (Portfolio $portfolio) => $portfolio->similarity_score >= $threshold)
        ->sortByDesc('similarity_score')
        ->values();

        return [
            'results' => $scored,
            'vector_source' => $vectorSource,
            'preprocessed_query' => $preprocessedQuery,
            'tokens' => $tokens,
            'expanded_tokens' => $expandedTokens,
            'total_candidates' => $totalCandidates,
            'matched_count' => $scored->count(),
            'elapsed_ms' => round((microtime(true) - $startedAt) * 1000, 2),
        ];
    }

    /**
     * Cari maksimal $limit proyek serupa dalam kategori yang sama persis
     * menggunakan Cosine Similarity (embedding_vector) atau Local Fallback.
     *
     * @return Collection<int, Portfolio>
     */
    public function findRelated(Portfolio $portfolio, int $limit = 3): Collection
    {
        if (!$portfolio->portfolio_category_id) {
            return collect();
        }

        $portfolio->loadMissing('category');

        $candidates = Portfolio::published()
            ->with('category')
            ->where('portfolio_category_id', $portfolio->portfolio_category_id)
            ->where('id', '!=', $portfolio->id)
            ->latest()
            ->get();

        if ($candidates->isEmpty()) {
            return collect();
        }

        $searchableText = $portfolio->buildSearchableText();
        $preprocessed = $this->preprocess($searchableText);
        $tokens = $this->tokenize($preprocessed);
        $expandedTokens = $this->expandTokens($tokens);

        $queryVector = is_array($portfolio->embedding_vector) && !empty($portfolio->embedding_vector)
            ? $portfolio->embedding_vector
            : $this->generateEmbedding($preprocessed);

        $canUseDenseVectors = false;
        if (is_array($queryVector) && count($queryVector) > 0) {
            $queryDim = count($queryVector);
            $canUseDenseVectors = $candidates->contains(
                fn (Portfolio $c) => is_array($c->embedding_vector) && count($c->embedding_vector) === $queryDim
            );
        }

        return $candidates->map(function (Portfolio $candidate) use (
            $canUseDenseVectors,
            $queryVector,
            $tokens,
            $expandedTokens
        ) {
            if ($canUseDenseVectors && is_array($candidate->embedding_vector) && count($candidate->embedding_vector) === count($queryVector)) {
                $score = $this->cosineSimilarity($queryVector, $candidate->embedding_vector);
            } else {
                $score = $this->computeLocalFallbackScore($candidate, $tokens, $expandedTokens);
            }

            $candidate->similarity_score = round(max(0.0, min(1.0, $score)), 4);

            return $candidate;
        })
        ->sortByDesc('similarity_score')
        ->take($limit)
        ->values();
    }

    /**
     * Tahap 1: Text Preprocessing (case folding, hapus simbol, normalisasi spasi).
     */
    public function preprocess(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    /**
     * Tokenisasi teks hasil preprocessing dan buang stopwords dasar.
     *
     * @return array<int, string>
     */
    public function tokenize(string $preprocessedText): array
    {
        if ($preprocessedText === '') {
            return [];
        }

        $rawTokens = preg_split('/\s+/u', $preprocessedText, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $filtered = [];

        foreach ($rawTokens as $token) {
            if (mb_strlen($token, 'UTF-8') < 2) {
                continue;
            }
            if (in_array($token, self::STOPWORDS, true)) {
                continue;
            }
            $filtered[] = $token;
        }

        return array_values(array_unique($filtered));
    }

    /**
     * Tahap 2: Ekstraksi Text Embedding (Dense Vector) melalui 9Router OpenAI-Compatible API.
     * Mengembalikan null secara aman jika API offline, error, atau timeout.
     *
     * @return array<int, float>|null
     */
    public function generateEmbedding(string $text): ?array
    {
        $clean = $this->preprocess($text);
        if ($clean === '') {
            return null;
        }

        $baseUrl = rtrim((string) config('services.ninerouter.base_url', config('services.ai.base_url', '')), '/');
        $apiKey = (string) config('services.ninerouter.api_key', config('services.ai.api_key', ''));
        $model = (string) config('services.ninerouter.embedding_model', config('services.ai.embedding_model', 'text-embedding-3-small'));

        if ($baseUrl === '' || $apiKey === '' || $model === '') {
            return null;
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->asJson()
                ->connectTimeout(3)
                ->timeout(6)
                ->post($baseUrl . '/embeddings', [
                    'model' => $model,
                    'input' => $clean,
                ]);

            if (!$response->successful()) {
                Log::info('PortfolioSearchService: 9Router embedding unavailable, using local fallback.', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            $vector = $response->json('data.0.embedding');
            if (!is_array($vector) || empty($vector)) {
                return null;
            }

            return array_map(static fn ($val) => (float) $val, $vector);
        } catch (\Throwable $e) {
            Log::info('PortfolioSearchService: 9Router embedding request failed, using local fallback.', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Generate & simpan embedding_vector untuk sebuah portofolio saat disimpan/diedit admin.
     */
    public function updatePortfolioEmbedding(Portfolio $portfolio): bool
    {
        $portfolio->loadMissing('category');
        $searchableText = $portfolio->buildSearchableText();

        if ($searchableText === '') {
            return false;
        }

        $vector = $this->generateEmbedding($searchableText);
        if ($vector === null) {
            return false;
        }

        $portfolio->embedding_vector = $vector;
        $portfolio->saveQuietly();

        return true;
    }

    /**
     * Tahap 3: Perhitungan Cosine Similarity: sim(A, B) = (A · B) / (||A|| * ||B||).
     * Aman dari pembagian nol dan mismatch dimensi.
     *
     * @param  array<int, float|int>  $vecA
     * @param  array<int, float|int>  $vecB
     */
    public function cosineSimilarity(array $vecA, array $vecB): float
    {
        $count = count($vecA);
        if ($count === 0 || $count !== count($vecB)) {
            return 0.0;
        }

        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < $count; $i++) {
            $a = (float) $vecA[$i];
            $b = (float) $vecB[$i];
            $dotProduct += $a * $b;
            $normA += $a * $a;
            $normB += $b * $b;
        }

        if ($normA <= 0.0 || $normB <= 0.0) {
            return 0.0;
        }

        $similarity = $dotProduct / (sqrt($normA) * sqrt($normB));

        return max(0.0, min(1.0, (float) $similarity));
    }

    /**
     * Ekspansi token lokal menggunakan kamus sinonim interior bilingual.
     *
     * @param  array<int, string>  $tokens
     * @return array<int, string>
     */
    private function expandTokens(array $tokens): array
    {
        $expanded = $tokens;

        foreach ($tokens as $token) {
            if (isset(self::INTERIOR_SYNONYMS[$token])) {
                foreach (self::INTERIOR_SYNONYMS[$token] as $synonym) {
                    $expanded[] = $synonym;
                }
            }
        }

        return array_values(array_unique($expanded));
    }

    /**
     * Tahap 4: Mekanisme Local Fallback berbasis pembobotan kata + sinonim interior.
     * Menghasilkan skor ternormalisasi 0.0000 - 1.0000.
     *
     * @param  array<int, string>  $tokens
     * @param  array<int, string>  $expandedTokens
     */
    private function computeLocalFallbackScore(Portfolio $portfolio, array $tokens, array $expandedTokens): float
    {
        if (empty($tokens)) {
            return 0.0;
        }

        $titleText = $this->preprocess(trim((string) $portfolio->title . ' ' . (string) $portfolio->title_en));
        $metaText = $this->preprocess(implode(' ', array_filter([
            optional($portfolio->category)->name,
            $portfolio->design_style,
            $portfolio->room_type,
            $portfolio->project_type,
            $portfolio->location,
        ])));
        $descText = $this->preprocess(trim((string) $portfolio->description . ' ' . (string) $portfolio->description_en));
        $fullText = trim($titleText . ' ' . $metaText . ' ' . $descText);

        if ($fullText === '') {
            return 0.0;
        }

        $docTokens = $this->tokenize($fullText);
        if (empty($docTokens)) {
            return 0.0;
        }

        // Hitung kecocokan token asli (bobot penuh) dan token sinonim (bobot parsial)
        $exactMatches = 0.0;
        $synonymMatches = 0.0;
        $fieldBonus = 0.0;

        foreach ($tokens as $token) {
            $variants = array_unique(array_merge([$token], self::INTERIOR_SYNONYMS[$token] ?? []));
            $matchedOriginal = false;
            $matchedSynonym = false;

            $hasWord = static fn (string $haystack, string $needle): bool => $needle !== ''
                && preg_match('/(?:^|\s)' . preg_quote($needle, '/') . '(?:\s|$)/u', $haystack) === 1;

            if ($hasWord($fullText, $token)) {
                $matchedOriginal = true;
                $exactMatches += 1.0;

                if ($hasWord($titleText, $token)) {
                    $fieldBonus += 0.35;
                }
                if ($hasWord($metaText, $token)) {
                    $fieldBonus += 0.30;
                }
                if ($hasWord($descText, $token)) {
                    $fieldBonus += 0.15;
                }
            } else {
                foreach ($variants as $variant) {
                    if ($variant !== $token && $hasWord($fullText, $variant)) {
                        $matchedSynonym = true;
                        break;
                    }
                }
                if ($matchedSynonym) {
                    $synonymMatches += 0.72;
                    if (collect($variants)->contains(fn ($v) => $hasWord($metaText . ' ' . $titleText, $v))) {
                        $fieldBonus += 0.22;
                    }
                }
            }
        }

        if ($exactMatches === 0.0 && $synonymMatches === 0.0) {
            return 0.0;
        }

        $tokenCount = count($tokens);
        $coverageScore = ($exactMatches + $synonymMatches) / $tokenCount;
        $normalizedFieldBonus = min(1.0, $fieldBonus / ($tokenCount * 0.65));

        // Cosine similarity berbasis vektor biner/terbobot lokal atas expandedTokens vs docTokens
        $vocab = array_values(array_unique(array_merge($expandedTokens, $docTokens)));
        $queryVec = [];
        $docVec = [];

        foreach ($vocab as $term) {
            $isOriginal = in_array($term, $tokens, true);
            $isExpanded = in_array($term, $expandedTokens, true);
            $queryVec[] = $isOriginal ? 1.5 : ($isExpanded ? 0.8 : 0.0);

            $tf = 0.0;
            if (in_array($term, $docTokens, true)) {
                $tf = 1.0;
                if (str_contains($titleText, $term)) {
                    $tf += 0.4;
                }
                if (str_contains($metaText, $term)) {
                    $tf += 0.3;
                }
            }
            $docVec[] = $tf;
        }

        $localCosine = $this->cosineSimilarity($queryVec, $docVec);

        $combined = (0.55 * min(1.0, $coverageScore)) + (0.25 * $normalizedFieldBonus) + (0.20 * $localCosine);

        return max(0.0, min(0.9999, $combined));
    }
}
