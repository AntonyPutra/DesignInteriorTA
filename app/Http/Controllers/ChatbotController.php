<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\EstimatorAddon;
use App\Models\EstimatorService;
use App\Models\EstimatorSetting;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public const MAX_HISTORY_TURNS = 6;

    public function chat(Request $request)
    {
        set_time_limit(120);

        $validated = $request->validate([
            'message'        => 'required|string|max:1500',
            'lang'           => 'nullable|in:id,en',
            'history'        => 'nullable|array|max:10',
            'history.*.role' => 'required_with:history|in:user,ai,assistant',
            'history.*.text' => 'required_with:history|string|max:4000',
        ]);

        $userMessage = trim($validated['message']);
        $lang        = $validated['lang'] ?? 'id';
        $history     = $validated['history'] ?? [];
        $requestId   = (string) Str::uuid();

        if ($userMessage === '') {
            return response()->json([
                'error' => $lang === 'en' ? 'Message cannot be empty.' : 'Pesan tidak boleh kosong.',
            ], 422);
        }

        // Konfigurasi 9Router dari config/services.php (tanpa mengubah Combo pratama_ai)
        $baseUrl        = rtrim((string) config('services.ninerouter.base_url', config('services.ai.base_url', 'http://100.73.16.91:20128/v1')), '/');
        $apiKey         = (string) config('services.ninerouter.api_key', config('services.ai.api_key', ''));
        $modelAlias     = trim((string) config('services.ninerouter.model', config('services.ai.model', 'pratama_ai')));
        $temperature    = (float) config('services.ninerouter.temperature', config('services.ai.temperature', 0.3));
        $connectTimeout = max(1, (int) config('services.ninerouter.connect_timeout', 5));
        $requestTimeout = max(5, (int) config('services.ninerouter.request_timeout', 45));
        $totalTimeout   = max(10, (int) config('services.ninerouter.total_timeout', 65));
        $maxRetries     = max(0, min(1, (int) config('services.ninerouter.max_retries', 1)));

        // Grounding dinamis dari database aktif (abaikan nonaktif & soft-deleted)
        $catalog = $this->loadActiveCatalog();

        $company     = $catalog['company'];
        $companyName = $company?->company_name ?: 'PT Pratama Berkah Utama';
        $brandName   = $company?->brand_name ?: 'Pratama Design Studio';
        $address     = $company?->address ?: 'Jakarta Barat, DKI Jakarta';
        $wa          = $company?->whatsapp ?: '+62 822 1364 1995';
        $email       = $company?->email ?: 'pratamadsb@gmail.com';
        $website     = $company?->website ?: 'https://pratamadesign.com';

        $systemPrompt = $this->buildSystemPrompt($catalog, $companyName, $brandName, $address, $wa, $email, $website, $lang);

        // Multi-turn history window: maks 6 pesan terakhir (tidak termasuk pesan baru saat ini)
        $recentHistory = array_slice($history, -self::MAX_HISTORY_TURNS);
        $messages      = [['role' => 'system', 'content' => $systemPrompt]];
        foreach ($recentHistory as $turn) {
            $role = ($turn['role'] === 'user') ? 'user' : 'assistant';
            $text = trim((string) ($turn['text'] ?? ''));
            if ($text !== '') {
                $messages[] = ['role' => $role, 'content' => $text];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $isNegatedAdmin  = $this->hasExplicitAdminNegation($userMessage);
        $keywordHandover = $isNegatedAdmin ? null : $this->detectHandoverReason($userMessage, $lang);

        $reply         = null;
        $aiHandover    = false;
        $source        = '9router';
        $modelUsed     = null;
        $errorCategory = null;
        $httpStatus    = null;
        $startedAt     = microtime(true);
        $attempt       = 0;

        while ($attempt <= $maxRetries) {
            $elapsed   = microtime(true) - $startedAt;
            $remaining = $totalTimeout - $elapsed;
            if ($remaining <= 2) {
                $errorCategory = 'total_timeout';
                break;
            }

            $attemptStart  = microtime(true);
            $perReqTimeout = (int) max(3, min($requestTimeout, floor($remaining)));

            try {
                $req = Http::connectTimeout(min($connectTimeout, $perReqTimeout))->timeout($perReqTimeout);
                if ($apiKey !== '') {
                    $req = $req->withToken($apiKey);
                }

                $response = $req->post($baseUrl . '/chat/completions', [
                    'model'            => $modelAlias,
                    'messages'         => $messages,
                    'temperature'      => $temperature,
                    'max_tokens'       => 1800,
                    'stream'           => false,
                    'reasoning_effort' => 'none',
                ]);

                $durationMs = (int) round((microtime(true) - $attemptStart) * 1000);
                $httpStatus = $response->status();

                if ($response->successful()) {
                    $parsed = $this->parseAiResponse($response->body());
                    if ($parsed['ok']) {
                        $reply         = $parsed['reply'];
                        $aiHandover    = $parsed['handover'] && !$isNegatedAdmin;
                        $modelUsed     = $parsed['model_used'];
                        $errorCategory = null;

                        $this->logMetadata($requestId, $httpStatus, $durationMs, $modelAlias, $modelUsed, null);
                        break;
                    }

                    $errorCategory = $parsed['error_category'];
                    $this->logMetadata($requestId, $httpStatus, $durationMs, $modelAlias, $parsed['model_used'] ?? null, $errorCategory);
                    break; // Jangan ulang jika respons sudah 200 tetapi tidak valid / terpotong
                }

                // 401/403: kegagalan autentikasi — JANGAN retry!
                if (in_array($httpStatus, [401, 403], true)) {
                    $errorCategory = 'auth_error_http_' . $httpStatus;
                    $this->logMetadata($requestId, $httpStatus, $durationMs, $modelAlias, null, $errorCategory);
                    break;
                }

                // 429 / 5xx: retry terbatas 1 kali
                if (in_array($httpStatus, [429, 500, 502, 503, 504], true)) {
                    $errorCategory = 'http_' . $httpStatus;
                    $this->logMetadata($requestId, $httpStatus, $durationMs, $modelAlias, null, $errorCategory);
                    $attempt++;
                    continue;
                }

                $errorCategory = 'http_' . $httpStatus;
                $this->logMetadata($requestId, $httpStatus, $durationMs, $modelAlias, null, $errorCategory);
                break;
            } catch (ConnectionException $e) {
                $durationMs    = (int) round((microtime(true) - $attemptStart) * 1000);
                $isTimeout     = str_contains(mb_strtolower($e->getMessage()), 'timed out') || str_contains(mb_strtolower($e->getMessage()), 'timeout');
                $errorCategory = $isTimeout ? 'timeout' : 'connection_error';
                $this->logMetadata($requestId, null, $durationMs, $modelAlias, null, $errorCategory);
                break;
            } catch (\Throwable $e) {
                $durationMs    = (int) round((microtime(true) - $attemptStart) * 1000);
                $errorCategory = 'unexpected_exception';
                $this->logMetadata($requestId, null, $durationMs, $modelAlias, null, $errorCategory);
                break;
            }
        }

        // Bersihkan format balasan AI agar konsisten & aman (nomor urut rapi, tanpa blok think / token kontrol)
        $isFallback = false;
        if ($reply !== null) {
            $reply = $this->normalizeReplyFormatting($reply);
            if ($reply === '') {
                $reply = null;
            }
        }

        if ($reply === null) {
            $isFallback = true;
            $source     = 'studio_fallback';
            $reply      = $this->localChatbotFallback($userMessage, $recentHistory, $catalog, $brandName, $wa, $email, $lang);
        }

        $handover = $aiHandover || ($keywordHandover !== null) || $isFallback;
        // Hormati negasi eksplisit pelanggan apabila AI tidak terputus (fallback tetap tawarkan bantuan admin)
        if ($isNegatedAdmin && !$isFallback) {
            $handover = false;
        }

        $handoverReason = null;
        if ($handover) {
            $handoverReason = $keywordHandover
                ?? ($isFallback
                    ? ($lang === 'en' ? 'Direct team assistance recommended' : 'Direkomendasikan lanjut ke tim admin')
                    : ($lang === 'en' ? 'Specific inquiry escalated to human team' : 'Pertanyaan spesifik diarahkan ke tim admin'));
        }

        return response()->json([
            'reply'           => $reply,
            'source'          => $source,
            'model_used'      => $isFallback ? null : $modelUsed,
            'request_id'      => $requestId,
            'handover'        => $handover,
            'handover_reason' => $handoverReason,
            'whatsapp_url'    => $handover ? $this->buildWhatsAppUrl($wa, $brandName, $userMessage, $recentHistory, $lang) : null,
            'schedule_note'   => $handover
                ? ($lang === 'en'
                    ? 'You will need to send the draft message in WhatsApp. Our admin will confirm availability and schedule.'
                    : 'Anda tetap perlu mengirim pesan di WhatsApp. Tim admin akan mengonfirmasi ketersediaan dan jadwal.')
                : null,
        ]);
    }

    /**
     * Load ONLY active, non-deleted records from studio catalog.
     */
    private function loadActiveCatalog(): array
    {
        $company     = null;
        $services    = collect();
        $portfolios  = collect();
        $estServices = collect();
        $addons      = collect();
        $setting     = null;

        try {
            if (Schema::hasTable('company_profiles')) {
                $company = CompanyProfile::getInstance();
            }
            if (Schema::hasTable('services')) {
                $services = Service::active()->get(['name', 'description']);
            }
            if (Schema::hasTable('portfolios')) {
                $portfolios = Portfolio::published()->with('category')->latest()->take(6)->get([
                    'portfolio_category_id', 'title', 'project_type', 'room_type', 'design_style', 'location',
                ]);
            }
            if (Schema::hasTable('estimator_services')) {
                $estServices = EstimatorService::active()->get();
            }
            if (Schema::hasTable('estimator_addons')) {
                $addons = EstimatorAddon::active()->get();
            }
            if (Schema::hasTable('estimator_settings')) {
                $setting = EstimatorSetting::getInstance();
            }
        } catch (\Throwable $e) {
            // Biarkan koleksi kosong jika tabel belum tersedia di environment tertentu
        }

        return compact('company', 'services', 'portfolios', 'estServices', 'addons', 'setting');
    }

    private function buildSystemPrompt(
        array $catalog,
        string $companyName,
        string $brandName,
        string $address,
        string $wa,
        string $email,
        string $website,
        string $lang
    ): string {
        /** @var Collection<int, Service> $services */
        $services = $catalog['services'];
        /** @var Collection<int, Portfolio> $portfolios */
        $portfolios = $catalog['portfolios'];
        /** @var Collection<int, EstimatorService> $estServices */
        $estServices = $catalog['estServices'];
        /** @var Collection<int, EstimatorAddon> $addons */
        $addons = $catalog['addons'];
        /** @var EstimatorSetting|null $setting */
        $setting = $catalog['setting'];

        $servicesText = $services->isNotEmpty()
            ? $services->map(fn($s) => '- ' . $s->name . ': ' . Str::limit(strip_tags((string) $s->description), 160))->implode("\n")
            : '- Belum ada layanan aktif yang tercatat pada katalog.';

        $portfoliosText = $portfolios->isNotEmpty()
            ? $portfolios->map(fn($p) => '- ' . $p->title . ' (Kategori: ' . ($p->category?->name ?? '-') . ', Ruang: ' . ($p->room_type ?? '-') . ', Gaya: ' . ($p->design_style ?? '-') . ', Lokasi: ' . ($p->location ?? '-') . ')')->implode("\n")
            : '- Belum ada portofolio terpublikasi pada katalog.';

        $ratesSection = '';
        if ($estServices->isNotEmpty()) {
            $lines = $estServices->map(function (EstimatorService $e) {
                $unit   = $e->unitLabel();
                $eco    = 'Rp' . number_format($e->priceForGrade('eco'), 0, ',', '.');
                $std    = 'Rp' . number_format($e->priceForGrade('standard'), 0, ',', '.');
                $prm    = 'Rp' . number_format($e->priceForGrade('premium'), 0, ',', '.');
                $design = (int) ($e->design_supervision_fee ?? 0) > 0
                    ? ' | Jasa Desain & Supervisi: Rp' . number_format((int) $e->design_supervision_fee, 0, ',', '.') . '/' . ($e->design_fee_type === 'flat' ? 'paket' : ($e->design_fee_type === 'percentage' ? '%' : $unit))
                    : '';
                $specEco = Str::limit(trim(preg_replace('/\s+/', ' ', $e->specsForGrade('eco'))), 180);
                $specStd = Str::limit(trim(preg_replace('/\s+/', ' ', $e->specsForGrade('standard'))), 180);
                $specPrm = Str::limit(trim(preg_replace('/\s+/', ' ', $e->specsForGrade('premium'))), 180);
                $desc    = trim(preg_replace('/\s+/', ' ', (string) $e->description));

                return "- {$e->name} (Satuan: {$unit}): Paket Eco {$eco}/{$unit} | Standar {$std}/{$unit} | Premium {$prm}/{$unit}{$design}"
                    . ($desc !== '' ? "\n  Cakupan: {$desc}" : '')
                    . ($specEco !== '' ? "\n  Spek Eco: {$specEco}" : '')
                    . ($specStd !== '' ? "\n  Spek Standar: {$specStd}" : '')
                    . ($specPrm !== '' ? "\n  Spek Premium: {$specPrm}" : '');
            })->implode("\n");

            $ratesSection .= "\nTARIF PAKET & SPESIFIKASI MATERIAL AKTIF (DATABASE ADMIN):\n{$lines}\n";
        } else {
            $ratesSection .= "\nTARIF PAKET: Belum tersedia di katalog saat ini. Arahkan pelanggan ke konsultasi admin tanpa mengarang angka.\n";
        }

        if ($addons->isNotEmpty()) {
            $addonLines = $addons->map(function (EstimatorAddon $a) use ($estServices) {
                $scopeName = $a->estimator_service_id
                    ? ($estServices->firstWhere('id', $a->estimator_service_id)?->name ?? 'Layanan terkait')
                    : 'Global (semua layanan)';
                $unit = $a->unit_type === 'fixed' ? 'paket' : 'unit paket';
                return '- ' . $a->name . ': Rp' . number_format((int) round((float) $a->price), 0, ',', '.') . '/' . $unit . ' (Cakupan: ' . $scopeName . ')';
            })->implode("\n");
            $ratesSection .= "\nBIAYA TAMBAHAN / ADD-ON AKTIF:\n{$addonLines}\n";
        }

        if ($setting && (int) round((float) $setting->consultation_fee) > 0) {
            $ratesSection .= "\nBIAYA KONSULTASI AWAL: Rp" . number_format((int) round((float) $setting->consultation_fee), 0, ',', '.') . "\n";
        }

        $langInstruction = $lang === 'en'
            ? 'Always reply in clear, warm, natural English. Do not mix Indonesian sentences.'
            : 'Selalu jawab dalam Bahasa Indonesia yang santun, hangat, dan profesional.';

        return "Kamu adalah Prama, asisten virtual resmi {$brandName} ({$companyName}).
Tugasmu: Melayani calon klien secara akurat, ringkas, dan profesional berdasarkan DATA RESMI di bawah ini.

PROFIL STUDIO & KONTAK RESMI:
- Perusahaan: {$companyName} ({$brandName})
- Lokasi: {$address}
- Kontak Resmi: WhatsApp {$wa} | Email {$email} | Website {$website}

LAYANAN AKTIF STUDIO:
{$servicesText}

PORTOFOLIO TERBARU (TERPUBLIKASI):
{$portfoliosText}
{$ratesSection}
ALUR PROYEK RESMI (6 TAHAP):
1. Konsultasi kebutuhan dan anggaran
2. Survei lokasi dan penyusunan tata letak awal
3. Visualisasi 3D dan gambar kerja
4. Penyusunan RAB dan kesepakatan
5. Produksi furnitur dan pemasangan
6. Pemeriksaan akhir dan serah terima

ATURAN PENJADWALAN SURVEI:
- JANGAN mengarang slot waktu, jumlah hari kerja (mis. 1–3 hari kerja, 3–7 hari kerja), durasi jam di lokasi, biaya transport, atau promo yang tidak tertera pada data resmi di atas.
- JANGAN mengaku survei sudah terjadwal.
- Jelaskan secara jelas bahwa untuk menjadwalkan survei, pelanggan cukup menyampaikan lokasi dan pilihan tanggal kepada admin, dan tim admin akan mengonfirmasi ketersediaannya.

ATURAN AKURASI BIAYA & ESTIMATOR:
- Selalu bedakan tarif paket, jasa desain & supervisi, dan biaya tambahan (add-on).
- JANGAN menjanjikan harga final, JANGAN mengonversi luas ruangan (m²) menjadi meter lari (m¹), dan JANGAN menghitung ulang RAB secara bebas.
- Jika tarif layanan/item tidak tercantum pada data aktif di atas, sampaikan bahwa harga perlu dikonfirmasi melalui konsultasi admin tanpa mengarang angka.
- Bila pelanggan ingin simulasi estimasi, arahkan ke halaman Cost Estimator (/cost-estimator), AI Smart Estimator (/ai-estimator), atau AI Room Planner (/ai-room-planner).

ATURAN KONTEKS PERCAKAPAN:
- Pertahankan topik, jenis layanan, ukuran, kelas material, dan koreksi terbaru dari riwayat percakapan.
- Jika informasi penting masih kurang (misalnya ukuran atau kelas material), ajukan satu pertanyaan klarifikasi yang singkat.

ATURAN ESKALASI (HUMAN HANDOVER):
- Jika pelanggan secara jelas meminta bicara dengan admin, menegosiasikan harga/diskon, meminta penawaran resmi/RAB mengikat/kontrak, menyampaikan keluhan/garansi, atau meminta jadwal survei pada tanggal tertentu: jawab sopan, arahkan ke WhatsApp admin, dan akhiri balasan dengan token persis: [HANDOVER]
- Jika pertanyaan masih bersifat umum (seperti menanyakan alur kerja atau cara penjadwalan survei secara umum) atau pelanggan menyatakan belum ingin bicara dengan admin, JANGAN sertakan token [HANDOVER].

FORMAT BALASAN (WAJIB):
- {$langInstruction}
- Tulis kalimat singkat dan rapi tanpa tanda bintang berlebihan (**).
- Untuk langkah atau daftar, tampilkan satu item per baris dengan baris baru (\n), bukan digabung dalam satu paragraf panjang.
- Akhiri dengan kalimat penutup yang utuh (jangan memotong di tengah kalimat).
- JANGAN menampilkan blok <think>, instruksi internal, JSON mentah, atau nama server.";
    }

    /**
     * Parse 9Router OpenAI-compatible payload strictly WITHOUT ever falling back to reasoning_content.
     *
     * @return array{ok: bool, reply?: string, handover?: bool, model_used?: ?string, error_category?: string}
     */
    private function parseAiResponse(string $rawBody): array
    {
        $cleanBody = preg_replace('/\s*data:\s*\[DONE\]\s*$/i', '', trim($rawBody));
        $data      = json_decode($cleanBody, true);

        if (!is_array($data)) {
            return ['ok' => false, 'error_category' => 'malformed_json'];
        }

        $modelUsed    = isset($data['model']) && is_string($data['model']) ? trim($data['model']) : null;
        $choice       = $data['choices'][0] ?? null;
        $finishReason = is_array($choice) ? ($choice['finish_reason'] ?? null) : null;
        $rawContent   = is_array($choice) ? ($choice['message']['content'] ?? null) : null;

        // DILARANG menggunakan reasoning_content sebagai balasan cadangan!
        if (!is_string($rawContent) || trim($rawContent) === '') {
            return ['ok' => false, 'model_used' => $modelUsed, 'error_category' => 'empty_content'];
        }

        // Hapus blok <think>...</think> bila muncul pada content
        $text = preg_replace('/<think>.*?<\/think>/si', '', $rawContent);
        $text = preg_replace('/<\/?think>/i', '', (string) $text);

        // Deteksi & hapus token kontrol [HANDOVER] (case-insensitive)
        $handover = (bool) preg_match('/\[\s*HANDOVER\s*\]/i', $text);
        $text     = preg_replace('/\[\s*HANDOVER\s*\]/i', '', $text);

        // Tangani respons yang tampak berupa JSON mentah tak terduga
        $trimmed = trim($text);
        if ($trimmed === '') {
            return ['ok' => false, 'model_used' => $modelUsed, 'error_category' => 'empty_content'];
        }
        if ((str_starts_with($trimmed, '{') && str_ends_with($trimmed, '}')) && is_array(json_decode($trimmed, true))) {
            return ['ok' => false, 'model_used' => $modelUsed, 'error_category' => 'raw_json_reply'];
        }

        // Deteksi respons terpotong di tengah kalimat
        if ($finishReason === 'length') {
            return ['ok' => false, 'model_used' => $modelUsed, 'error_category' => 'truncated_response'];
        }

        return [
            'ok'         => true,
            'reply'      => $trimmed,
            'handover'   => $handover,
            'model_used' => $modelUsed,
        ];
    }

    /**
     * Normalize CRLF and safely split inline sequential numbered lists (1. ... 2. ... 3. ...)
     * WITHOUT touching decimals (3,5 m), currency (Rp3.200.000), dimensions (18 mm, 3 × 3 m), %, brands, or URLs.
     */
    public function normalizeReplyFormatting(string $text): string
    {
        $out = str_replace(["\r\n", "\r"], "\n", trim($text));
        // Strip accidental trailing internal control tags
        $out = preg_replace('/\[\s*(?:HANDOVER|INTERNAL|SYSTEM)\s*\]/i', '', $out);
        $out = preg_replace("/\n{3,}/", "\n\n", $out);

        // Safely break jammed inline numbered sequences ONLY in ascending order (1. ... 2. ... 3. ...)
        $lines    = explode("\n", $out);
        $expanded = [];
        foreach ($lines as $line) {
            if (preg_match('/(?:^|\s)1\.\s+\S+.*?\s2\.\s+\S+/u', $line) && !preg_match('/https?:\/\//i', $line)) {
                $expected = 1;
                $result   = '';
                $offset   = 0;
                $len      = strlen($line);
                while (preg_match('/(?:^|(?<=[:.;!?\s]))(\d{1,2})\.\s+(?=[A-Za-z])/u', $line, $m, PREG_OFFSET_CAPTURE, $offset)) {
                    $num = (int) $m[1][0];
                    $pos = (int) $m[1][1];
                    if ($num === $expected) {
                        $prefix = substr($line, $offset, $pos - $offset);
                        if ($expected === 1) {
                            $trimmedPrefix = rtrim($prefix);
                            $result .= $trimmedPrefix !== '' ? ($trimmedPrefix . "\n\n") : '';
                        } else {
                            $result .= rtrim($prefix) . "\n";
                        }
                        $result .= $m[1][0] . '. ';
                        $offset = $m[0][1] + strlen($m[0][0]);
                        $expected++;
                    } else {
                        $endPos = $m[0][1] + strlen($m[0][0]);
                        $result .= substr($line, $offset, $endPos - $offset);
                        $offset = $endPos;
                    }
                }
                if ($offset < $len) {
                    $result .= substr($line, $offset);
                }
                $expanded[] = $result;
            } else {
                $expanded[] = $line;
            }
        }

        return trim(implode("\n", $expanded));
    }

    private function hasExplicitAdminNegation(string $message): bool
    {
        $q = mb_strtolower($message);
        return (bool) preg_match(
            '/(belum\s+(?:ingin|mau|perlu)|tidak\s+(?:ingin|mau|perlu)|jangan\s+(?:dulu\s+)?(?:hubungi|arahkan|sambungkan)|hanya\s+(?:ingin\s+)?(?:tahu|bertanya)|cuma\s+(?:mau\s+)?tanya|just\s+(?:asking|curious|want\s+to\s+know)|do\s*not\s+want\s+to\s+(?:talk|speak|chat)|don\'?t\s+want\s+to\s+(?:talk|speak|chat)|not\s+yet\s+ready\s+to\s+(?:talk|speak|contact))/iu',
            $q
        );
    }

    private function detectHandoverReason(string $message, string $lang): ?string
    {
        $q = mb_strtolower($message);

        // 1. Negosiasi, diskon, penawaran resmi, RAB mengikat, kontrak
        if (preg_match('/\b(nego|negosiasi|negosiasikan|negotiate|diskon|discount|potongan\s+harga|kurangin\s+harga|harga\s+final|harga\s+pas|penawaran\s+resmi|official\s+quotation|rab\s+resmi|invoice|termin\s+pembayaran|kontrak|spk|pks|legal)\b/iu', $q)) {
            return $lang === 'en' ? 'Price negotiation & official quotation' : 'Negosiasi harga & penawaran resmi';
        }

        // 2. Keluhan, garansi, keterlambatan, pembatalan
        if (preg_match('/\b(komplain|keluhan|rusak|garansi|telat|terlambat|complaint|warranty|refund|batal|cancel\s+project)\b/iu', $q)) {
            return $lang === 'en' ? 'Priority support by admin team' : 'Penanganan prioritas oleh tim admin';
        }

        // 3. Permintaan eksplisit bicara dengan admin / CS / WhatsApp
        if (preg_match('/\b(bicara\s+(?:langsung\s+)?(?:dengan\s+)?admin|hubungi\s+admin|chat\s+(?:langsung\s+)?(?:dengan\s+)?admin|sambungkan\s+(?:ke\s+)?admin|hubungi\s+cs|nomor\s+wa|nomor\s+whatsapp|speak\s+(?:with|to)\s+(?:an?\s+)?admin|talk\s+(?:with|to)\s+(?:an?\s+)?admin|contact\s+admin|human\s+agent|live\s+agent)\b/iu', $q)) {
            return $lang === 'en' ? 'Direct admin assistance' : 'Kontak langsung dengan tim admin';
        }

        // 4. Penjadwalan survei untuk TANGGAL / WAKTU TERTENTU (bukan pertanyaan umum tentang alur survei!)
        if (preg_match('/((?:jadwalkan|atur|pesan|book|schedule)\s+(?:survei|survey|kunjungan|meeting|appointment).{0,25}(?:besok|lusa|senin|selasa|rabu|kamis|jumat|sabtu|minggu|tanggal|\d{1,2}\s*[\/-]\s*\d{1,2}|tomorrow|monday|tuesday|wednesday|thursday|friday|saturday|sunday|next\s+week|jan|feb|mar|apr|mei|may|jun|jul|agu|aug|sep|okt|oct|nov|des|dec))|(?:survei|survey)\s+(?:pada\s+|di\s+)?(?:besok|lusa|hari\s+(?:senin|selasa|rabu|kamis|jumat|sabtu|minggu)|tanggal\s+\d{1,2}|next\s+(?:monday|tuesday|wednesday|thursday|friday|saturday|sunday|week))/iu', $q)) {
            return $lang === 'en' ? 'Survey scheduling confirmation with admin' : 'Konfirmasi jadwal survei dengan tim admin';
        }

        return null;
    }

    /**
     * Build a short, validated WhatsApp draft carrying concise relevant context
     * when the latest message is brief (e.g. "bisa nego?"). Never dumps full history.
     */
    private function buildWhatsAppUrl(string $rawWa, string $brandName, string $userMessage, array $recentHistory, string $lang): string
    {
        $digits = preg_replace('/[^0-9]/', '', $rawWa) ?: '6282213641995';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $contextSnippet = $this->extractCompactContext($userMessage, $recentHistory, $lang);
        $msgClean       = Str::limit(trim($userMessage), 160);

        if ($lang === 'en') {
            $lines = ["Hello {$brandName} team, I chatted with Prama AI on the website and would like to consult with an admin."];
            if ($contextSnippet !== '') {
                $lines[] = "Context: {$contextSnippet}";
            }
            $lines[] = "Question: \"{$msgClean}\"";
            $lines[] = 'Thank you.';
        } else {
            $lines = ["Halo tim {$brandName}, saya baru berdiskusi dengan Prama AI di website dan ingin berkonsultasi langsung dengan admin."];
            if ($contextSnippet !== '') {
                $lines[] = "Konteks: {$contextSnippet}";
            }
            $lines[] = "Pertanyaan: \"{$msgClean}\"";
            $lines[] = 'Terima kasih.';
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode(implode("\n", $lines));
    }

    private function extractCompactContext(string $currentMsg, array $recentHistory, string $lang): string
    {
        // Only pull context from recent user turns when current message is short / referential
        if (mb_strlen(trim($currentMsg)) >= 75) {
            return '';
        }

        $userTexts = [];
        foreach (array_reverse($recentHistory) as $turn) {
            if (($turn['role'] ?? '') === 'user') {
                $userTexts[] = trim((string) ($turn['text'] ?? ''));
            }
            if (count($userTexts) >= 3) {
                break;
            }
        }
        $combined = mb_strtolower(implode(' ', $userTexts) . ' ' . $currentMsg);
        if (trim($combined) === '') {
            return '';
        }

        $parts = [];
        $topicMap = [
            'kitchen set'    => ['id' => 'Kitchen Set', 'en' => 'Kitchen Set'],
            'master bedroom' => ['id' => 'Master Bedroom', 'en' => 'Master Bedroom'],
            'bedroom'        => ['id' => 'Kamar Tidur', 'en' => 'Bedroom'],
            'kamar tidur'    => ['id' => 'Kamar Tidur', 'en' => 'Bedroom'],
            'living room'    => ['id' => 'Living Room', 'en' => 'Living Room'],
            'ruang keluarga' => ['id' => 'Ruang Keluarga', 'en' => 'Living Room'],
            'office'         => ['id' => 'Kantor', 'en' => 'Office'],
            'kantor'         => ['id' => 'Kantor', 'en' => 'Office'],
            'f&b'            => ['id' => 'F&B / Kafe', 'en' => 'F&B / Café'],
        ];
        foreach ($topicMap as $kw => $labels) {
            if (str_contains($combined, $kw)) {
                $parts[] = $labels[$lang === 'en' ? 'en' : 'id'];
                break;
            }
        }

        if (preg_match('/(\d+(?:[.,]\d+)?\s*(?:meter|m¹|m1|m²|m2|m\b))/iu', implode(' ', $userTexts), $m)) {
            $parts[] = trim($m[1]);
        }

        if (preg_match('/\b(premium)\b/iu', $combined)) {
            $parts[] = $lang === 'en' ? 'Premium Grade' : 'Kelas Premium';
        } elseif (preg_match('/\b(standar|standard)\b/iu', $combined)) {
            $parts[] = $lang === 'en' ? 'Standard Grade' : 'Kelas Standar';
        } elseif (preg_match('/\b(eco)\b/iu', $combined)) {
            $parts[] = $lang === 'en' ? 'Eco Grade' : 'Kelas Eco';
        }

        return implode(', ', $parts);
    }

    /**
     * 100% DB-driven fallback (ZERO hardcoded stale Rupiah rates!).
     */
    private function localChatbotFallback(
        string $message,
        array $recentHistory,
        array $catalog,
        string $brandName,
        string $wa,
        string $email,
        string $lang
    ): string {
        $q = mb_strtolower($message);
        /** @var Collection<int, EstimatorService> $estServices */
        $estServices = $catalog['estServices'];
        /** @var Collection<int, EstimatorAddon> $addons */
        $addons = $catalog['addons'];
        /** @var EstimatorSetting|null $setting */
        $setting = $catalog['setting'];

        // 1. Alur proyek & survei (6 tahap resmi, tanpa mengarang hari/jam)
        if (preg_match('/\b(alur|survei|survey|proses|tahap|jadwal|process|workflow|schedule)\b/iu', $q)) {
            if ($lang === 'en') {
                return "Our project workflow consists of six stages.\n\n"
                    . "1. Needs and budget consultation\n"
                    . "2. Site survey and initial layout drafting\n"
                    . "3. 3D visualization and working drawings\n"
                    . "4. BoQ preparation and agreement\n"
                    . "5. Furniture production and installation\n"
                    . "6. Final inspection and handover\n\n"
                    . 'To schedule a site survey, please share your location and preferred date with our admin. Our team will confirm availability.';
            }

            return "Alur proyek kami terdiri dari enam tahap.\n\n"
                . "1. Konsultasi kebutuhan dan anggaran\n"
                . "2. Survei lokasi dan penyusunan tata letak awal\n"
                . "3. Visualisasi 3D dan gambar kerja\n"
                . "4. Penyusunan RAB dan kesepakatan\n"
                . "5. Produksi furnitur dan pemasangan\n"
                . "6. Pemeriksaan akhir dan serah terima\n\n"
                . 'Untuk menjadwalkan survei, sampaikan lokasi dan pilihan tanggal kepada admin. Tim akan mengonfirmasi ketersediaannya.';
        }

        // 2. Biaya / tarif (WAJIB dari tabel estimator aktif — nol angka hardcode!)
        if (preg_match('/\b(biaya|harga|tarif|rab|estimasi|budget|cost|price|rate)\b/iu', $q)) {
            if ($estServices->isEmpty()) {
                return $lang === 'en'
                    ? "Active rate data is currently unavailable in our catalog. Please contact our admin via WhatsApp ({$wa}) or email ({$email}) for an official estimate."
                    : "Data tarif aktif belum tersedia di katalog saat ini. Silakan hubungi tim admin melalui WhatsApp ({$wa}) atau email ({$email}) untuk informasi estimasi.";
            }

            $lines = [];
            foreach ($estServices->take(6) as $svc) {
                $unit   = $svc->unitLabel();
                $eco    = 'Rp' . number_format($svc->priceForGrade('eco'), 0, ',', '.');
                $std    = 'Rp' . number_format($svc->priceForGrade('standard'), 0, ',', '.');
                $prm    = 'Rp' . number_format($svc->priceForGrade('premium'), 0, ',', '.');
                $design = (int) ($svc->design_supervision_fee ?? 0) > 0
                    ? ($lang === 'en' ? '; Design & Supervision: ' : '; Jasa Desain & Supervisi: ')
                        . 'Rp' . number_format((int) $svc->design_supervision_fee, 0, ',', '.')
                        . '/' . ($svc->design_fee_type === 'flat' ? ($lang === 'en' ? 'package' : 'paket') : ($svc->design_fee_type === 'percentage' ? '%' : $unit))
                    : '';
                $lines[] = "- {$svc->name}: Eco {$eco}/{$unit} | " . ($lang === 'en' ? 'Standard' : 'Standar') . " {$std}/{$unit} | Premium {$prm}/{$unit}{$design}";
            }

            $addonNote = '';
            if ($addons->isNotEmpty()) {
                $aList = $addons->take(3)->map(fn($a) => $a->name . ' (Rp' . number_format((int) round((float) $a->price), 0, ',', '.') . ')')->implode(', ');
                $addonNote = $lang === 'en'
                    ? "\n\nAdditional items (add-ons) are priced separately, such as: {$aList}."
                    : "\n\nBiaya tambahan (add-on) dihitung terpisah, contohnya: {$aList}.";
            }

            $consultNote = ($setting && (int) round((float) $setting->consultation_fee) > 0)
                ? ($lang === 'en'
                    ? "\nInitial consultation fee: Rp" . number_format((int) round((float) $setting->consultation_fee), 0, ',', '.') . '.'
                    : "\nBiaya konsultasi awal: Rp" . number_format((int) round((float) $setting->consultation_fee), 0, ',', '.') . '.')
                : '';

            if ($lang === 'en') {
                return "Active reference package rates at {$brandName}:\n\n"
                    . implode("\n", $lines)
                    . $addonNote . $consultNote
                    . "\n\nThese are preliminary catalog rates, not final prices. Try our [Cost Estimator](/cost-estimator) or [AI Smart Estimator](/ai-estimator) for an initial simulation, or contact our admin via WhatsApp.";
            }

            return "Acuan tarif paket aktif {$brandName}:\n\n"
                . implode("\n", $lines)
                . $addonNote . $consultNote
                . "\n\nTarif di atas merupakan acuan awal katalog (bukan harga final). Anda dapat mencoba [Cost Estimator](/cost-estimator) atau [AI Smart Estimator](/ai-estimator) untuk simulasi, atau menghubungi admin via WhatsApp.";
        }

        // 3. Spesifikasi material (dibaca dari katalog aktif, hormati konteks riwayat!)
        if (preg_match('/\b(material|bahan|spek|spesifikasi|plywood|hpl|duco|kitchen|bedroom|kamar|bedanya|perbedaan|compare|premium|eco|standar|standard)\b/iu', $q)) {
            $contextText = mb_strtolower($message . ' ' . implode(' ', array_map(fn($t) => (string) ($t['text'] ?? ''), array_slice($recentHistory, -4))));
            $matchedSvc  = $estServices->first(function (EstimatorService $s) use ($contextText) {
                $hay = mb_strtolower($s->slug . ' ' . $s->name);
                return (str_contains($contextText, 'kitchen') || str_contains($contextText, 'dapur')) && str_contains($hay, 'kitchen')
                    || (str_contains($contextText, 'bedroom') || str_contains($contextText, 'kamar tidur')) && str_contains($hay, 'bedroom')
                    || (str_contains($contextText, 'living') || str_contains($contextText, 'ruang keluarga')) && str_contains($hay, 'living')
                    || (str_contains($contextText, 'office') || str_contains($contextText, 'kantor')) && str_contains($hay, 'office');
            }) ?? $estServices->first();

            if ($matchedSvc) {
                $eco = $matchedSvc->specsForGrade('eco');
                $std = $matchedSvc->specsForGrade('standard');
                $prm = $matchedSvc->specsForGrade('premium');

                if ($lang === 'en') {
                    return "Active material specifications for {$matchedSvc->name}:\n\n"
                        . "- Eco: {$eco}\n"
                        . "- Standard: {$std}\n"
                        . "- Premium: {$prm}\n\n"
                        . 'For an initial estimate by dimension, visit [Cost Estimator](/cost-estimator) or [AI Smart Estimator](/ai-estimator).';
                }

                return "Spesifikasi material aktif untuk {$matchedSvc->name}:\n\n"
                    . "- Eco: {$eco}\n"
                    . "- Standar: {$std}\n"
                    . "- Premium: {$prm}\n\n"
                    . 'Untuk simulasi estimasi sesuai ukuran, Anda dapat membuka [Cost Estimator](/cost-estimator) atau [AI Smart Estimator](/ai-estimator).';
            }
        }

        // 4. Fallback umum
        return $lang === 'en'
            ? "Thank you for contacting {$brandName}. Our AI assistant is temporarily unavailable, so we recommend reaching our admin team directly via WhatsApp ({$wa}) or email ({$email}) for further assistance."
            : "Terima kasih telah menghubungi {$brandName}. Asisten AI sedang tidak tersedia sementara, sehingga kami sarankan menghubungi tim admin kami melalui WhatsApp ({$wa}) atau email ({$email}) untuk bantuan lebih lanjut.";
    }

    /**
     * Log ONLY safe operational metadata — NO chat content, PII, private hosts, or API keys.
     */
    private function logMetadata(
        string $requestId,
        ?int $httpStatus,
        int $durationMs,
        string $modelAlias,
        ?string $modelUsed,
        ?string $errorCategory
    ): void {
        $payload = [
            'request_id'       => $requestId,
            'http_status'      => $httpStatus,
            'response_time_ms' => $durationMs,
            'model_alias'      => $modelAlias,
            'model_used'       => $modelUsed,
            'error_category'   => $errorCategory,
        ];

        if ($errorCategory === null) {
            Log::info('PRAMA AI chat request succeeded', $payload);
        } else {
            Log::warning('PRAMA AI chat fallback triggered', $payload);
        }
    }
}
