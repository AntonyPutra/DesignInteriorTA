<?php

namespace App\Services;

use App\Models\Portfolio;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PortfolioSearchService
{
    /**
     * Bobot Linear SAW (Simple Additive Weighting).
     * Sesuai spesifikasi: 70% Cosine Similarity (TF-IDF teks), 30% Intent Attribute Score.
     */
    protected const WEIGHT_COSINE = 0.70;
    protected const WEIGHT_ATTRIBUTE = 0.30;

    /**
     * Daftar stopword umum Bahasa Indonesia dan Bahasa Inggris untuk pra-pemrosesan teks.
     */
    protected array $stopwords = [
        // Stopwords Bahasa Indonesia
        'dan', 'di', 'ke', 'dari', 'yang', 'untuk', 'pada', 'dengan', 'adalah', 'ini', 'itu',
        'atau', 'juga', 'saya', 'kami', 'kita', 'dia', 'mereka', 'anda', 'kamu', 'ingin',
        'mau', 'cari', 'carikan', 'mencari', 'bisa', 'ada', 'tidak', 'bukan', 'akan', 'telah',
        'sudah', 'sedang', 'seperti', 'sebagai', 'oleh', 'tentang', 'dalam', 'luar', 'atas',
        'bawah', 'antara', 'karena', 'sehingga', 'namun', 'tetapi', 'jika', 'bila', 'kalau',
        'hanya', 'lebih', 'sangat', 'amat', 'paling', 'banyak', 'sedikit', 'semua', 'seluruh',
        'beberapa', 'suatu', 'sebuah', 'satu', 'dua', 'tiga', 'saja', 'pun', 'lah', 'kah',
        'bagaimana', 'kenapa', 'mengapa', 'kapan', 'dimana', 'siapa', 'mana', 'halo', 'tolong',
        'buatkan', 'buat', 'bikin', 'rekomendasi', 'desain', 'ruangan', 'ruang', 'konsep',

        // Stopwords Bahasa Inggris umum
        'the', 'and', 'or', 'in', 'on', 'at', 'to', 'for', 'with', 'by', 'from', 'about',
        'as', 'into', 'like', 'through', 'after', 'over', 'between', 'out', 'against',
        'during', 'without', 'before', 'under', 'around', 'among', 'is', 'am', 'are', 'was',
        'were', 'be', 'been', 'being', 'have', 'has', 'had', 'do', 'does', 'did', 'can',
        'could', 'should', 'would', 'will', 'a', 'an', 'this', 'that', 'these', 'those',
        'i', 'me', 'my', 'we', 'our', 'you', 'your', 'it', 'its', 'they', 'their', 'want',
        'need', 'find', 'looking', 'show', 'please', 'style', 'room'
    ];

    /**
     * Eksekusi alur pencarian hybrid:
     * 1. AI Query Expansion & Intent Extraction (via 9Router)
     * 2. Preprocessing & TF-IDF Cosine Similarity (Murni PHP)
     * 3. SAW Weighted Scoring & Ranking
     *
     * @param string $query Kueri teks bebas dari user
     * @param string|null $categorySlug Filter kategori opsional (misal: 'apartment')
     * @return array
     */
    public function search(string $query, ?string $categorySlug = null): array
    {
        $cleanQuery = trim($query);
        if ($cleanQuery === '') {
            return [
                'results' => collect(),
                'query_expansion' => [
                    'original_query' => '',
                    'expanded_keywords' => [],
                    'target_room_type' => null,
                    'target_design_style' => null,
                    'target_project_type' => null,
                ],
                'metrics' => [
                    'total_candidates' => 0,
                    'matched_count' => 0,
                    'weights' => [
                        'cosine_similarity' => self::WEIGHT_COSINE,
                        'attribute_matching' => self::WEIGHT_ATTRIBUTE,
                    ],
                ],
            ];
        }

        // =========================================================================
        // LANGKAH 1 — AI Query Expansion & Intent Extraction via 9Router
        // Hanya mengirim kueri user (TIDAK mengirim katalog database ke LLM)
        // =========================================================================
        $intent = $this->expandQueryAndExtractIntent($cleanQuery);

        // =========================================================================
        // LANGKAH 2 — Persiapan Data Korpus & Preprocessing
        // =========================================================================
        $queryBuilder = Portfolio::published()->with('category');
        if (!empty($categorySlug) && $categorySlug !== 'all') {
            $queryBuilder->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }
        $candidates = $queryBuilder->get();

        if ($candidates->isEmpty()) {
            return [
                'results' => collect(),
                'query_expansion' => array_merge(['original_query' => $cleanQuery], $intent),
                'metrics' => [
                    'total_candidates' => 0,
                    'matched_count' => 0,
                    'weights' => [
                        'cosine_similarity' => self::WEIGHT_COSINE,
                        'attribute_matching' => self::WEIGHT_ATTRIBUTE,
                    ],
                ],
            ];
        }

        // Gabungkan token query asli dengan kata kunci hasil ekspansi AI
        $queryTokens = $this->preprocess($cleanQuery);
        if (!empty($intent['expanded_keywords']) && is_array($intent['expanded_keywords'])) {
            foreach ($intent['expanded_keywords'] as $kw) {
                $kwTokens = $this->preprocess((string) $kw);
                $queryTokens = array_merge($queryTokens, $kwTokens);
            }
        }
        $queryTokens = array_values(array_unique(array_filter($queryTokens)));

        // Jika setelah preprocessing token kosong, kembalikan token asli
        if (empty($queryTokens)) {
            $queryTokens = $this->tokenizeRaw($cleanQuery);
        }

        // =========================================================================
        // LANGKAH 3 — TF-IDF & Cosine Similarity (Pure PHP Engine)
        // =========================================================================
        $cosineScores = $this->calculateTfIdfAndCosineSimilarity($queryTokens, $candidates);

        // =========================================================================
        // LANGKAH 4 — Simple Additive Weighting (SAW) & Attribute Matching
        // =========================================================================
        $rankedResults = $this->rankPortfolios($candidates, $cosineScores, $intent, $queryTokens);

        return [
            'results' => $rankedResults,
            'query_expansion' => array_merge(['original_query' => $cleanQuery], $intent),
            'metrics' => [
                'total_candidates' => $candidates->count(),
                'matched_count' => $rankedResults->count(),
                'weights' => [
                    'cosine_similarity' => self::WEIGHT_COSINE,
                    'attribute_matching' => self::WEIGHT_ATTRIBUTE,
                ],
            ],
        ];
    }

    /**
     * Memanggil 9Router untuk melakukan ekspansi sinonim dan ekstraksi intent terstruktur.
     */
    protected function expandQueryAndExtractIntent(string $query): array
    {
        $baseUrl = rtrim(config('services.ninerouter.base_url', config('services.ai.base_url', 'http://100.73.16.92:20128/v1')), '/');
        $apiKey = config('services.ninerouter.api_key', config('services.ai.api_key'));
        $model = config('services.ninerouter.model', config('services.ai.model', 'pratama_ai'));
        $temperature = (float) config('services.ninerouter.temperature', 0.2);

        $systemPrompt = "Kamu adalah AI Query Expansion & Intent Extractor spesialis desain interior dan arsitektur untuk sistem Information Retrieval (IR) Pratama Design Studio.
Tugasmu:
1. Menganalisis kueri user berbahasa Indonesia/Inggris.
2. Melakukan Query Expansion: berikan 3 sampai 6 kata kunci sinonim, istilah material, gaya desain, atau perabot interior yang berkaitan erat secara semantik.
3. Ekstraksi Intent Atribut: identifikasi apakah user menyebutkan jenis ruangan (target_room_type), gaya desain (target_design_style), atau tipe proyek (target_project_type).

WAJIB kembalikan format JSON murni TANPA markdown (tanpa ```json) dan TANPA teks tambahan apapun:
{
  \"expanded_keywords\": [\"kata1\", \"kata2\", \"kata3\"],
  \"target_room_type\": \"kitchen|bedroom|living room|office|bathroom|dining room|booth|cafe|null\",
  \"target_design_style\": \"japandi|modern minimalist|industrial|scandinavian|contemporary|classic|luxury|null\",
  \"target_project_type\": \"residential|commercial|office|f&b|booth|null\"
}";

        $fallback = $this->heuristicIntentExtraction($query);

        try {
            $req = Http::connectTimeout(3)->timeout(8);
            if (!empty($apiKey)) {
                $req = $req->withToken($apiKey);
            }

            $response = $req->post($baseUrl . '/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => "Kueri User: \"{$query}\""],
                ],
                'temperature' => $temperature,
                'max_tokens' => 350,
                'stream' => false,
                'reasoning_effort' => 'none',
            ]);

            if ($response->successful()) {
                $rawBody = $response->body();
                $cleanBody = preg_replace('/\s*data:\s*\[DONE\]\s*$/i', '', trim($rawBody));
                $data = json_decode($cleanBody, true) ?: $response->json();

                $rawText = $data['choices'][0]['message']['content'] ?? '';
                if (empty($rawText) && !empty($data['choices'][0]['message']['reasoning_content'])) {
                    $rawText = $data['choices'][0]['message']['reasoning_content'];
                }

                // 1. Bersihkan token reasoning deepseek/pratama_ai <think>...</think>
                $reply = preg_replace('/<think>.*?<\/think>/s', '', $rawText);
                $reply = trim($reply);

                // 2. Bersihkan blok markdown ```json ... ```
                if (preg_match('/```(?:json)?\s*(.*?)\s*```/s', $reply, $matches)) {
                    $reply = $matches[1];
                }

                // 3. Ekstraksi objek JSON
                if (preg_match('/\{[\s\S]*\}/', $reply, $jsonMatch)) {
                    $decoded = json_decode($jsonMatch[0], true);
                    if (is_array($decoded) && isset($decoded['expanded_keywords'])) {
                        return [
                            'expanded_keywords' => array_values(array_filter(array_map('trim', (array) $decoded['expanded_keywords']))),
                            'target_room_type' => !empty($decoded['target_room_type']) && strtolower((string)$decoded['target_room_type']) !== 'null' ? trim((string)$decoded['target_room_type']) : null,
                            'target_design_style' => !empty($decoded['target_design_style']) && strtolower((string)$decoded['target_design_style']) !== 'null' ? trim((string)$decoded['target_design_style']) : null,
                            'target_project_type' => !empty($decoded['target_project_type']) && strtolower((string)$decoded['target_project_type']) !== 'null' ? trim((string)$decoded['target_project_type']) : null,
                        ];
                    }
                }
            } else {
                Log::warning('9Router Query Expansion non-200: ' . $response->status());
            }
        } catch (\Throwable $e) {
            Log::warning('9Router Query Expansion Exception: ' . $e->getMessage());
        }

        return $fallback;
    }

    /**
     * Fallback cerdas berbasis heuristik interior jika 9Router offline/timeout.
     * Mengekstrak intent atribut dan memperluas kata kunci menggunakan taksonomi interior.
     */
    public function heuristicIntentExtraction(string $query): array
    {
        $clean = mb_strtolower($query, 'UTF-8');
        $expanded = [];
        $targetRoom = null;
        $targetStyle = null;
        $targetProject = null;

        // 1. Kamus Taksonomi Ruangan (Room Types) & Sinonim/Perabot
        $roomTaxonomy = [
            'kitchen' => [
                'matches' => ['kitchen', 'dapur', 'kitchen set', 'pantry', 'kabinet dapur', 'island', 'wastafel dapur', 'kompor', 'kitchen island', 'backsplash'],
                'synonyms' => ['kitchen set', 'dapur', 'kabinet', 'pantry', 'top table', 'island table', 'sink', 'backsplash', 'penyimpanan dapur'],
            ],
            'bedroom' => [
                'matches' => ['bedroom', 'kamar tidur', 'kamar utama', 'master bedroom', 'ranjang', 'kasur', 'wardrobe', 'lemari pakaian', 'meja rias', 'headboard', 'walk in closet'],
                'synonyms' => ['master bedroom', 'kamar tidur', 'wardrobe', 'headboard', 'ranjang tidur', 'meja rias', 'lemari pakaian', 'cozy bedroom'],
            ],
            'living room' => [
                'matches' => ['living room', 'ruang keluarga', 'ruang tamu', 'sofa', 'credenza', 'backdrop tv', 'coffee table', 'meja kopi', 'lounge', 'panel tv'],
                'synonyms' => ['living room', 'ruang keluarga', 'ruang tamu', 'backdrop tv', 'sofa santai', 'credenza', 'coffee table', 'wall panel'],
            ],
            'office' => [
                'matches' => ['office', 'ruang kerja', 'kantor', 'workstation', 'meja kerja', 'coworking', 'meeting room', 'ruang rapat', 'rak buku', 'working space'],
                'synonyms' => ['ruang kerja', 'kantor', 'workstation', 'meja kerja', 'rak buku', 'kursi ergonomis', 'meeting room', 'office interior'],
            ],
            'cafe' => [
                'matches' => ['cafe', 'kafe', 'coffee shop', 'kedai kopi', 'restoran', 'restaurant', 'bar', 'dining area', 'meja kasir', 'booth f&b'],
                'synonyms' => ['cafe', 'kafe', 'coffee shop', 'bar counter', 'tempat duduk komunal', 'kasir', 'f&b interior', 'dining table'],
            ],
            'bathroom' => [
                'matches' => ['bathroom', 'kamar mandi', 'vanity', 'shower', 'toilet', 'wastafel kamar mandi', 'cermin led', 'closet'],
                'synonyms' => ['kamar mandi', 'vanity', 'cermin led', 'shower screen', 'wastafel keramik', 'sanitary'],
            ],
            'dining room' => [
                'matches' => ['dining room', 'ruang makan', 'meja makan', 'kursi makan', 'dining chair', 'dining table'],
                'synonyms' => ['ruang makan', 'meja makan', 'dining table', 'kursi makan', 'lampu gantung makan'],
            ],
        ];

        // 2. Kamus Taksonomi Gaya Desain (Design Styles) & Ciri/Material
        $styleTaxonomy = [
            'japandi' => [
                'matches' => ['japandi', 'jepang', 'japanese', 'wabi sabi', 'kayu terang', 'oak', 'tatami', 'zen', 'natural wood', 'earth tone'],
                'synonyms' => ['japandi', 'kayu oak', 'earth tone', 'wabi sabi', 'terang natural', 'minimalis jepang', 'hangat'],
            ],
            'industrial' => [
                'matches' => ['industrial', 'industri', 'semen ekspos', 'besi hitam', 'raw concrete', 'bata ekspos', 'loft', 'pipa terbuka', 'dark steel'],
                'synonyms' => ['industrial', 'semen ekspos', 'besi hitam', 'raw concrete', 'unfinished', 'bata merah', 'pipa ekspos', 'lampu edison'],
            ],
            'modern minimalist' => [
                'matches' => ['modern minimalist', 'minimalis modern', 'minimalist', 'minimalis', 'simpel', 'clean line', 'tanpa profil', 'fungsional', 'monokrom'],
                'synonyms' => ['modern minimalist', 'clean line', 'simpel rapi', 'fungsional', 'monokrom', 'garis tegas', 'tanpa handle'],
            ],
            'scandinavian' => [
                'matches' => ['scandinavian', 'skandinavia', 'nordic', 'kayu pinus', 'warna cerah', 'pastel', 'cozy nordic'],
                'synonyms' => ['scandinavian', 'nordic', 'kayu pinus terang', 'nuansa terang', 'cozy', 'aksen pastel', 'pencahayaan alami'],
            ],
            'contemporary' => [
                'matches' => ['contemporary', 'kontemporer', 'fluted panel', 'lengkung', 'arch', 'cermin bronze', 'led strip ambient', 'modern terkini'],
                'synonyms' => ['contemporary', 'fluted panel', 'aksen lengkung', 'cermin bronze', 'led profile', 'estetika modern'],
            ],
            'luxury' => [
                'matches' => ['luxury', 'mewah', 'classic', 'klasik', 'marmer', 'calacatta', 'gold brass', 'chandelier', 'profil moulding', 'wall moulding'],
                'synonyms' => ['luxury', 'klasik modern', 'marmer calacatta', 'gold brass', 'wall moulding', 'elegan mewah', 'chandelier'],
            ],
        ];

        // 3. Kamus Taksonomi Tipe Proyek / Segmen (Project Types)
        $projectTaxonomy = [
            'residential' => ['residential', 'residensial', 'rumah', 'rumah tinggal', 'landed house', 'apartemen', 'apartment', 'villa', 'hunian'],
            'commercial' => ['commercial', 'komersial', 'ruko', 'toko', 'retail', 'showroom', 'butik'],
            'office' => ['office', 'kantor', 'korporat', 'perkantoran', 'ruang kerja'],
            'f&b' => ['f&b', 'food and beverage', 'cafe', 'kafe', 'resto', 'restoran', 'kedai kopi', 'warung'],
            'booth' => ['booth', 'pameran', 'exhibition', 'pop up store', 'stand'],
        ];

        // Deteksi Ruangan
        foreach ($roomTaxonomy as $room => $data) {
            foreach ($data['matches'] as $keyword) {
                if (str_contains($clean, $keyword)) {
                    $targetRoom = $room;
                    $expanded = array_merge($expanded, $data['synonyms']);
                    break 2;
                }
            }
        }

        // Deteksi Gaya
        foreach ($styleTaxonomy as $style => $data) {
            foreach ($data['matches'] as $keyword) {
                if (str_contains($clean, $keyword)) {
                    $targetStyle = $style;
                    $expanded = array_merge($expanded, $data['synonyms']);
                    break 2;
                }
            }
        }

        // Deteksi Tipe Proyek / Segmen
        foreach ($projectTaxonomy as $project => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($clean, $keyword)) {
                    $targetProject = $project;
                    break 2;
                }
            }
        }

        // Ekstraksi kata kunci tambahan dari kueri yang bukan stopword
        $tokens = $this->preprocess($query);
        $expanded = array_values(array_unique(array_filter(array_merge($expanded, $tokens))));

        // Pastikan ada token jika array kosong
        if (empty($expanded)) {
            $expanded = $this->tokenizeRaw($query);
        }

        return [
            'expanded_keywords' => array_slice($expanded, 0, 8),
            'target_room_type' => $targetRoom,
            'target_design_style' => $targetStyle,
            'target_project_type' => $targetProject,
        ];
    }

    /**
     * Pra-pemrosesan teks: case folding, pembersihan simbol, tokenisasi, & pemfilteran stopword.
     *
     * @param string $text
     * @return array<string>
     */
    public function preprocess(string $text): array
    {
        // 1. Case folding (lowercase)
        $clean = mb_strtolower($text, 'UTF-8');

        // 2. Hapus tag HTML & entitas
        $clean = strip_tags(html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        // 3. Ganti tanda baca & simbol dengan spasi (mendukung karakter unicode)
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $clean);

        // 4. Tokenisasi berdasarkan spasi whitespace
        $tokens = preg_split('/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY);

        // 5. Filter stopword dan token yang terlalu pendek (< 2 huruf)
        $filtered = [];
        $stopwordMap = array_flip($this->stopwords);

        foreach ($tokens as $token) {
            $token = trim($token);
            if (mb_strlen($token, 'UTF-8') >= 2 && !isset($stopwordMap[$token])) {
                $filtered[] = $token;
            }
        }

        return $filtered;
    }

    /**
     * Tokenisasi mentah darurat jika stopword membuang semua token.
     */
    protected function tokenizeRaw(string $text): array
    {
        $clean = mb_strtolower($text, 'UTF-8');
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $clean);
        $tokens = preg_split('/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_filter($tokens, fn($t) => mb_strlen($t, 'UTF-8') >= 2));
    }

    /**
     * Menghitung Term Frequency (TF), Inverse Document Frequency (IDF),
     * serta Cosine Similarity antara vektor kueri dan setiap portofolio.
     *
     * @param array<string> $queryTokens
     * @param Collection<Portfolio> $portfolios
     * @return array<int, float> [portfolio_id => cosine_similarity]
     */
    protected function calculateTfIdfAndCosineSimilarity(array $queryTokens, Collection $portfolios): array
    {
        $numDocs = $portfolios->count();
        if ($numDocs === 0 || empty($queryTokens)) {
            return [];
        }

        // 1. Ekstrak dokumen teks dan hitung token untuk setiap portofolio
        $docTokensMap = [];
        $documentFrequency = []; // DF(t)

        foreach ($portfolios as $portfolio) {
            $docText = implode(' ', [
                $portfolio->title ?? '',
                $portfolio->category->name ?? '',
                $portfolio->project_type ?? '',
                $portfolio->room_type ?? '',
                $portfolio->design_style ?? '',
                $portfolio->location ?? '',
                $portfolio->description ?? '',
            ]);

            $docTokens = $this->preprocess($docText);
            $docTokensMap[$portfolio->id] = $docTokens;

            // Catat Document Frequency (DF): berapa banyak dokumen yang mengandung term t
            $uniqueDocTerms = array_unique($docTokens);
            foreach ($uniqueDocTerms as $term) {
                $documentFrequency[$term] = ($documentFrequency[$term] ?? 0) + 1;
            }
        }

        // 2. Hitung IDF dengan standard smoothing formula: ln(1 + (N / (1 + DF))) + 1
        // Menghindari division by zero dan nilai negatif
        $idf = [];
        foreach ($documentFrequency as $term => $df) {
            $idf[$term] = log(1.0 + ($numDocs / (1.0 + $df))) + 1.0;
        }

        // Untuk term dalam kueri yang belum pernah muncul di korpus (DF = 0)
        $defaultIdf = log(1.0 + ($numDocs / 1.0)) + 1.0;

        // 3. Bangun Vektor TF-IDF untuk Kueri
        $queryTf = array_count_values($queryTokens);
        $totalQueryTerms = count($queryTokens);
        $queryVector = [];
        $queryMagnitudeSq = 0.0;

        foreach ($queryTf as $term => $count) {
            $tf = $count / $totalQueryTerms;
            $termIdf = $idf[$term] ?? $defaultIdf;
            $weight = $tf * $termIdf;
            $queryVector[$term] = $weight;
            $queryMagnitudeSq += ($weight * $weight);
        }
        $queryMagnitude = sqrt($queryMagnitudeSq);

        // Jika panjang vektor query 0 (safety guard), similarity = 0
        if ($queryMagnitude <= 1e-9) {
            $emptyScores = [];
            foreach ($portfolios as $p) {
                $emptyScores[$p->id] = 0.0;
            }
            return $emptyScores;
        }

        // 4. Hitung Vektor TF-IDF dan Cosine Similarity untuk setiap Dokumen
        $cosineScores = [];

        foreach ($portfolios as $portfolio) {
            $docTokens = $docTokensMap[$portfolio->id] ?? [];
            if (empty($docTokens)) {
                $cosineScores[$portfolio->id] = 0.0;
                continue;
            }

            $docTf = array_count_values($docTokens);
            $totalDocTerms = count($docTokens);

            $dotProduct = 0.0;
            $docMagnitudeSq = 0.0;

            foreach ($docTf as $term => $count) {
                $tf = $count / $totalDocTerms;
                $termIdf = $idf[$term] ?? $defaultIdf;
                $docWeight = $tf * $termIdf;

                $docMagnitudeSq += ($docWeight * $docWeight);

                // Hitung Dot Product terhadap kueri jika term cocok
                if (isset($queryVector[$term])) {
                    $dotProduct += ($queryVector[$term] * $docWeight);
                }
            }

            $docMagnitude = sqrt($docMagnitudeSq);

            // Perhitungan Cosine Similarity: DotProduct / (||Q|| * ||D||)
            // Aman dari Division by Zero
            if ($docMagnitude > 1e-9 && $dotProduct > 0.0) {
                $sim = $dotProduct / ($queryMagnitude * $docMagnitude);
                // Batasi rentang [0.0, 1.0]
                $cosineScores[$portfolio->id] = min(1.0, max(0.0, (float) $sim));
            } else {
                $cosineScores[$portfolio->id] = 0.0;
            }
        }

        return $cosineScores;
    }

    /**
     * Menghitung Attribute Match Score (0.0 - 1.0) berdasarkan kecocokan
     * atribut target (room_type, design_style, project_type) terhadap portofolio.
     */
    protected function calculateAttributeScore(Portfolio $portfolio, array $intent, array $queryTokens): float
    {
        $hasTargetRoom = !empty($intent['target_room_type']);
        $hasTargetStyle = !empty($intent['target_design_style']);
        $hasTargetProject = !empty($intent['target_project_type']);

        $portRoom = mb_strtolower((string) $portfolio->room_type, 'UTF-8');
        $portStyle = mb_strtolower((string) $portfolio->design_style, 'UTF-8');
        $portProject = mb_strtolower((string) $portfolio->project_type, 'UTF-8');
        $portTitle = mb_strtolower((string) $portfolio->title, 'UTF-8');
        $portCategory = mb_strtolower((string) ($portfolio->category?->name ?? ''), 'UTF-8');
        $portCatSlug = mb_strtolower((string) ($portfolio->category?->slug ?? ''), 'UTF-8');

        // Skenario A: LLM berhasil mengekstrak target spesifik
        if ($hasTargetRoom || $hasTargetStyle || $hasTargetProject) {
            $score = 0.0;
            $totalWeight = 0.0;

            // Kriteria 1: Room Type (Bobot: 35%)
            if ($hasTargetRoom) {
                $weight = 0.35;
                $totalWeight += $weight;
                $target = (string) $intent['target_room_type'];
                if ($this->matchAttribute($target, $portRoom)
                    || $this->matchAttribute($target, $portCategory)
                    || $this->matchAttribute($target, $portCatSlug)
                    || $this->matchAttribute($target, $portTitle)) {
                    $score += (1.0 * $weight);
                }
            }

            // Kriteria 2: Design Style (Bobot: 35%)
            if ($hasTargetStyle) {
                $weight = 0.35;
                $totalWeight += $weight;
                $target = (string) $intent['target_design_style'];
                if ($this->matchAttribute($target, $portStyle)
                    || $this->matchAttribute($target, $portTitle)) {
                    $score += (1.0 * $weight);
                }
            }

            // Kriteria 3: Project Type / Segment (Bobot: 30%)
            if ($hasTargetProject) {
                $weight = 0.30;
                $totalWeight += $weight;
                $target = (string) $intent['target_project_type'];
                if ($this->matchAttribute($target, $portProject)
                    || $this->matchAttribute($target, $portCategory)
                    || $this->matchAttribute($target, $portCatSlug)
                    || $this->matchAttribute($target, $portTitle)) {
                    $score += (1.0 * $weight);
                }
            }

            return $totalWeight > 0 ? ($score / $totalWeight) : 0.0;
        }

        // Skenario B: Fallback jika tidak ada intent terisolasi dari LLM
        // Periksa apakah query tokens secara langsung cocok dengan field atribut portofolio
        $matchedFields = 0;
        foreach ($queryTokens as $token) {
            if ($token === '') continue;
            if ($this->matchAttribute($token, $portRoom) || $this->matchAttribute($token, $portCategory)) {
                $matchedFields++;
                break;
            }
        }
        foreach ($queryTokens as $token) {
            if ($token === '') continue;
            if ($this->matchAttribute($token, $portStyle)) {
                $matchedFields++;
                break;
            }
        }
        foreach ($queryTokens as $token) {
            if ($token === '') continue;
            if ($this->matchAttribute($token, $portProject) || $this->matchAttribute($token, $portCatSlug)) {
                $matchedFields++;
                break;
            }
        }

        // Normalisasi 0.0 s.d 1.0 (maksimal 3 atribut)
        return min(1.0, $matchedFields / 2.0);
    }

    /**
     * Memeriksa kecocokan semantik atribut (ruangan, gaya, tipe proyek)
     * memperhitungkan sinonim dua bahasa (Indonesia & Inggris).
     */
    protected function matchAttribute(string $target, string $value): bool
    {
        $target = mb_strtolower(trim($target), 'UTF-8');
        $value = mb_strtolower(trim($value), 'UTF-8');

        if ($target === '' || $value === '') {
            return false;
        }

        if ($this->fuzzyContains($value, $target)) {
            return true;
        }

        // Sinonim ruangan
        $roomSynonyms = [
            'kitchen' => ['kitchen', 'dapur', 'kitchen set', 'pantry'],
            'bedroom' => ['bedroom', 'kamar', 'kamar tidur', 'master bedroom'],
            'living room' => ['living room', 'ruang keluarga', 'ruang tamu'],
            'office' => ['office', 'kantor', 'ruang kerja', 'workstation'],
            'cafe' => ['cafe', 'kafe', 'coffee shop', 'f&b', 'restoran'],
            'bathroom' => ['bathroom', 'kamar mandi'],
            'dining room' => ['dining room', 'ruang makan'],
        ];

        // Sinonim gaya
        $styleSynonyms = [
            'japandi' => ['japandi', 'jepang', 'japanese', 'wabi-sabi', 'wabi sabi'],
            'industrial' => ['industrial', 'industri', 'semen ekspos', 'raw concrete'],
            'modern minimalist' => ['modern minimalist', 'minimalis modern', 'minimalist', 'minimalis'],
            'scandinavian' => ['scandinavian', 'skandinavia', 'nordic'],
            'contemporary' => ['contemporary', 'kontemporer'],
            'luxury' => ['luxury', 'mewah', 'classic', 'klasik'],
        ];

        // Sinonim proyek
        $projectSynonyms = [
            'residential' => ['residential', 'residensial', 'rumah', 'apartemen', 'apartment', 'villa', 'landed house'],
            'commercial' => ['commercial', 'komersial', 'ruko', 'toko', 'retail', 'showroom'],
            'office' => ['office', 'kantor', 'ruang kerja'],
            'f&b' => ['f&b', 'cafe', 'kafe', 'resto', 'restoran', 'coffee shop'],
            'booth' => ['booth', 'pameran', 'exhibition'],
        ];

        foreach ([$roomSynonyms, $styleSynonyms, $projectSynonyms] as $synMap) {
            foreach ($synMap as $canon => $words) {
                $targetInCluster = in_array($target, $words, true) || str_contains($target, $canon);
                if ($targetInCluster) {
                    foreach ($words as $w) {
                        if (str_contains($value, $w)) {
                            return true;
                        }
                    }
                }
            }
        }

        return false;
    }

    /**
     * Helper pencocokan substring aman dua arah.
     */
    protected function fuzzyContains(string $haystack, string $needle): bool
    {
        $haystack = trim($haystack);
        $needle = trim($needle);
        if ($haystack === '' || $needle === '') {
            return false;
        }
        return str_contains($haystack, $needle) || str_contains($needle, $haystack);
    }

    /**
     * Menerapkan Simple Additive Weighting (SAW) untuk meranking portofolio.
     * Skor Akhir = (0.70 * CosineScore) + (0.30 * AttrScore)
     *
     * @param Collection<Portfolio> $portfolios
     * @param array<int, float> $cosineScores
     * @param array $intent
     * @param array $queryTokens
     * @return Collection<Portfolio>
     */
    protected function rankPortfolios(Collection $portfolios, array $cosineScores, array $intent, array $queryTokens): Collection
    {
        $ranked = $portfolios->map(function (Portfolio $portfolio) use ($cosineScores, $intent, $queryTokens) {
            $cosine = $cosineScores[$portfolio->id] ?? 0.0;
            $attrScore = $this->calculateAttributeScore($portfolio, $intent, $queryTokens);

            // Rumus SAW
            $finalScore = (self::WEIGHT_COSINE * $cosine) + (self::WEIGHT_ATTRIBUTE * $attrScore);

            // Lampirkan metadata skor ke model (sangat bermanfaat untuk transparansi sidang TA)
            $portfolio->cosine_score = round($cosine, 4);
            $portfolio->attr_score = round($attrScore, 4);
            $portfolio->final_score = round($finalScore, 4);

            return $portfolio;
        });

        // Filter kandidat yang memiliki relevansi (final_score > 0)
        // Dan urutkan secara Descending berdasarkan final_score
        return $ranked
            ->filter(fn(Portfolio $p) => $p->final_score > 0.0)
            ->sortByDesc('final_score')
            ->values();
    }
}
