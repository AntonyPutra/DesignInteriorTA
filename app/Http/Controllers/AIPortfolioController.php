<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIPortfolioController extends Controller
{
    public function index(Request $request)
    {
        $categories = PortfolioCategory::active()->get();

        $query = Portfolio::published()->with('category')->latest();

        $activeCategory = $request->get('category', 'all');
        $aiPrompt = trim((string) $request->get('ai_search', ''));

        if ($aiPrompt !== '') {
            set_time_limit(120);

            $matchedIds = $this->searchWithAI($aiPrompt);

            // Fallback lokal kontekstual jika AI service tidak tersedia / timeout / gagal parse
            if ($matchedIds === null) {
                $matchedIds = $this->localContextualFallback($aiPrompt);
            }

            if (!empty($matchedIds)) {
                $caseParts = [];
                foreach (array_values($matchedIds) as $index => $id) {
                    $caseParts[] = "WHEN {$id} THEN {$index}";
                }
                $caseSql = 'CASE id ' . implode(' ', $caseParts) . ' END';
                $query->whereIn('id', $matchedIds)->orderByRaw($caseSql);
            } else {
                $query->where('id', -1);
            }
        }

        if ($activeCategory !== 'all') {
            $query->whereHas('category', function ($q) use ($activeCategory) {
                $q->where('slug', $activeCategory);
            });
        }

        $portfolios = $query->paginate(9)->withQueryString();

        return view('ai-portfolio', compact('categories', 'portfolios', 'activeCategory', 'aiPrompt'));
    }

    /**
     * Panggil LLM (9Router) untuk pencocokan semantik katalog portofolio.
     * Mengembalikan array ID jika sukses (bisa kosong), atau null jika request/parse gagal.
     */
    private function searchWithAI(string $aiPrompt): ?array
    {
        $baseUrl = rtrim(config('services.ninerouter.base_url', config('services.ai.base_url', 'http://192.168.1.3:20128/v1')), '/');
        $apiKey = config('services.ninerouter.api_key', config('services.ai.api_key'));
        $model = config('services.ninerouter.model', config('services.ai.model', 'pratama_ai'));
        $temperature = (float) config('services.ninerouter.temperature', config('services.ai.temperature', 0.3));

        // Database Grounding: wajib sertakan portfolio_category_id agar relasi category ter-load
        $portfoliosData = Portfolio::published()
            ->with('category')
            ->get(['id', 'portfolio_category_id', 'title', 'project_type', 'room_type', 'design_style', 'location', 'description'])
            ->map(function ($p) {
                $categoryName = $p->category->name ?? 'Interior';
                $cleanDesc = substr(strip_tags((string) $p->description), 0, 180);
                return "ID: {$p->id} | Judul: {$p->title} | Kategori: {$categoryName} | Tipe: {$p->project_type} | Ruang: {$p->room_type} | Gaya: {$p->design_style} | Lokasi: {$p->location} | Deskripsi: {$cleanDesc}";
            })
            ->implode("\n");

        if ($portfoliosData === '') {
            return [];
        }

        $systemPrompt = "Kamu adalah Senior Interior Designer dan AI Portfolio Matcher di Pratama Design Studio (Jakarta, Indonesia).
Tugasmu: Diberikan katalog portofolio nyata dari database resmi studio kami, carikan portofolio yang paling relevan secara semantik dengan deskripsi naratif, cerita kebutuhan, gaya, konsep, atau fungsi yang dicari klien.

KATALOG PORTOFOLIO RESMI PRATAMA DESIGN STUDIO:
{$portfoliosData}

PERATURAN MUTLAK:
1. Pahami konteks dan sinonim (misal: 'dapur kayu hangat' cocok dengan Kitchen / Japandi / Warm Minimalist; 'kantor nyaman' cocok dengan Office / Commercial).
2. HANYA rekomendasikan ID proyek yang BENAR-BENAR ada dalam katalog resmi di atas. DILARANG mengarang ID atau proyek.
3. HANYA kembalikan array JSON berisi ID integer yang cocok, diurutkan dari yang paling relevan (maksimal 6 ID).
4. Dilarang memberikan teks, penjelasan, atau formatting apapun selain array JSON murni.
Contoh valid: [1, 5, 2] atau [] jika tidak ada portofolio yang cocok sama sekali.";

        $url = $baseUrl . '/chat/completions';

        try {
            $req = Http::timeout(45);
            if (!empty($apiKey)) {
                $req = $req->withToken($apiKey);
            }

            $response = $req->post($url, [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => 'Pencarian Klien: ' . $aiPrompt],
                ],
                'temperature'      => $temperature,
                'max_tokens'       => 600,
                'stream'           => false,
                'reasoning_effort' => 'none',
            ]);

            if (!$response->successful()) {
                Log::warning('9Router API Error (AIPortfolio): status ' . $response->status());
                return null;
            }

            $rawBody = $response->body();
            $cleanBody = preg_replace('/\s*data:\s*\[DONE\]\s*$/i', '', trim($rawBody));
            $data = json_decode($cleanBody, true) ?: $response->json();

            $rawText = $data['choices'][0]['message']['content'] ?? '';
            if (empty($rawText) && !empty($data['choices'][0]['message']['reasoning_content'])) {
                $rawText = $data['choices'][0]['message']['reasoning_content'];
            }

            $reply = trim((string) preg_replace('/<think>.*?<\/think>/s', '', $rawText));

            if (preg_match('/\[[\d\s,]*\]/', $reply, $matches)) {
                $ids = json_decode($matches[0], true);
                if (is_array($ids)) {
                    return array_values(array_unique(array_filter(array_map('intval', $ids))));
                }
            }

            return null;
        } catch (\Throwable $e) {
            Log::warning('9Router AI Search Fallback Triggered: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Fallback pencarian kontekstual lokal dengan ekspansi sinonim desain interior (ID & EN).
     */
    private function localContextualFallback(string $prompt): array
    {
        $normalized = mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $prompt));
        $rawTokens = preg_split('/\s+/', trim($normalized), -1, PREG_SPLIT_NO_EMPTY);

        $stopwords = [
            'saya', 'aku', 'kami', 'ingin', 'mau', 'cari', 'carikan', 'butuh', 'yang', 'dengan',
            'untuk', 'ala', 'seperti', 'gaya', 'konsep', 'desain', 'design', 'interior', 'eksterior',
            'ruangan', 'ruang', 'tema', 'di', 'ke', 'dari', 'dan', 'atau', 'yang', 'the', 'a', 'an',
            'for', 'with', 'style', 'looking', 'want', 'need', 'please', 'tolong', 'buat', 'bikin',
        ];

        $synonyms = [
            'dapur'      => ['kitchen', 'pantry', 'kitchen set', 'masak'],
            'kitchen'    => ['dapur', 'pantry', 'kitchen set'],
            'kamar'      => ['bedroom', 'tidur', 'master bedroom', 'suite'],
            'tidur'      => ['bedroom', 'kamar', 'master bedroom'],
            'bedroom'    => ['kamar', 'tidur'],
            'tamu'       => ['living', 'living room', 'keluarga'],
            'keluarga'   => ['living', 'living room', 'family'],
            'living'     => ['tamu', 'keluarga'],
            'kantor'     => ['office', 'workspace', 'kerja', 'meeting'],
            'kerja'      => ['office', 'workspace', 'kantor'],
            'office'     => ['kantor', 'workspace', 'commercial'],
            'kafe'       => ['cafe', 'coffee', 'kopi', 'f&b', 'restaurant', 'resto'],
            'kopi'       => ['coffee', 'cafe', 'kafe', 'f&b'],
            'cafe'       => ['kafe', 'kopi', 'f&b', 'coffee'],
            'resto'      => ['restaurant', 'f&b', 'cafe', 'dining'],
            'rumah'      => ['house', 'landed house', 'residential', 'hunian'],
            'hunian'     => ['residential', 'house', 'apartment'],
            'apartemen'  => ['apartment', 'studio', 'unit'],
            'toko'       => ['retail', 'booth', 'store', 'commercial'],
            'booth'      => ['pameran', 'exhibition', 'kiosk', 'retail'],
            'minimalis'  => ['minimalist', 'modern', 'bersih', 'clean', 'simpel'],
            'minimalist' => ['minimalis', 'modern'],
            'kayu'       => ['wood', 'wooden', 'japandi', 'warm', 'natural', 'hangat', 'teak', 'jati'],
            'hangat'     => ['warm', 'japandi', 'wood', 'kayu', 'cozy'],
            'mewah'      => ['luxury', 'elegant', 'marmer', 'marble', 'klasik', 'classic'],
            'luxury'     => ['mewah', 'elegant', 'premium'],
            'nyaman'     => ['cozy', 'warm', 'homie'],
            'industrial' => ['ekspos', 'besi', 'beton', 'urban'],
            'jepang'     => ['japandi', 'zen', 'kayu'],
        ];

        $tokens = [];
        foreach ($rawTokens as $t) {
            if (mb_strlen($t) < 2 || in_array($t, $stopwords, true)) {
                continue;
            }
            $tokens[$t] = 1.0;
            if (isset($synonyms[$t])) {
                foreach ($synonyms[$t] as $syn) {
                    $tokens[$syn] = max($tokens[$syn] ?? 0, 0.75);
                }
            }
        }

        if (empty($tokens)) {
            return [];
        }

        $portfolios = Portfolio::published()
            ->with('category')
            ->get(['id', 'portfolio_category_id', 'title', 'project_type', 'room_type', 'design_style', 'location', 'description']);

        $scored = [];
        foreach ($portfolios as $p) {
            $category = mb_strtolower((string) ($p->category->name ?? ''));
            $title = mb_strtolower((string) $p->title);
            $room = mb_strtolower((string) $p->room_type);
            $style = mb_strtolower((string) $p->design_style);
            $type = mb_strtolower((string) $p->project_type);
            $loc = mb_strtolower((string) $p->location);
            $desc = mb_strtolower(strip_tags((string) $p->description));

            $score = 0.0;
            foreach ($tokens as $term => $weight) {
                if (str_contains($title, $term))    $score += 3.0 * $weight;
                if (str_contains($category, $term)) $score += 3.0 * $weight;
                if (str_contains($room, $term))     $score += 2.5 * $weight;
                if (str_contains($style, $term))    $score += 2.5 * $weight;
                if (str_contains($type, $term))     $score += 1.5 * $weight;
                if (str_contains($loc, $term))      $score += 1.0 * $weight;
                if (str_contains($desc, $term))     $score += 1.0 * $weight;
            }

            if ($score > 0) {
                $scored[$p->id] = $score;
            }
        }

        arsort($scored);
        return array_slice(array_keys($scored), 0, 6);
    }
}
