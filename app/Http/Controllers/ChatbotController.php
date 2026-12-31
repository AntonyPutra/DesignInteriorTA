<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\EstimatorService;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        set_time_limit(120);

        $validated = $request->validate([
            'message'          => 'required|string|max:1000',
            'lang'             => 'nullable|in:id,en',
            'history'          => 'nullable|array|max:10',
            'history.*.role'   => 'required_with:history|in:user,ai,assistant',
            'history.*.text'   => 'required_with:history|string|max:1500',
        ]);

        $userMessage = trim($validated['message']);
        $lang        = $validated['lang'] ?? 'id';
        $history     = $validated['history'] ?? [];

        // Konfigurasi 9Router (OpenAI-compatible)
        $baseUrl     = rtrim(config('services.ninerouter.base_url', config('services.ai.base_url', 'http://192.168.1.3:20128/v1')), '/');
        $apiKey      = config('services.ninerouter.api_key', config('services.ai.api_key'));
        $model       = config('services.ninerouter.model', config('services.ai.model', 'pratama_ai'));
        $temperature = (float) config('services.ninerouter.temperature', config('services.ai.temperature', 0.3));

        // Grounding dinamis dari database admin
        $company    = CompanyProfile::getInstance();
        $services   = Service::active()->get(['name', 'description']);
        $portfolios = Portfolio::published()->with('category')->latest()->take(6)->get(['portfolio_category_id', 'title', 'project_type', 'room_type', 'design_style', 'location']);

        $servicesText = $services->isNotEmpty()
            ? $services->map(fn($s) => '- ' . $s->name . ': ' . Str::limit(strip_tags((string) $s->description), 160))->implode("\n")
            : '- Konsultasi Desain Interior, 3D Render, RAB, Produksi Furniture Custom, dan Fit-Out Renovasi.';

        $portfoliosText = $portfolios->isNotEmpty()
            ? $portfolios->map(fn($p) => '- ' . $p->title . ' (Kategori: ' . ($p->category?->name ?? '-') . ', Ruang: ' . ($p->room_type ?? '-') . ', Gaya: ' . ($p->design_style ?? '-') . ', Lokasi: ' . ($p->location ?? '-') . ')')->implode("\n")
            : '- Berbagai proyek residensial, apartemen, F&B, booth, dan kantor di Jakarta.';

        $ratesText = '';
        try {
            if (Schema::hasTable('estimator_services')) {
                $estServices = EstimatorService::active()->get();
                if ($estServices->isNotEmpty()) {
                    $ratesText = "\nTARIF DASAR AKTIF DARI DASHBOARD ADMIN:\n" .
                        $estServices->map(fn($e) => '- ' . $e->name . ': Rp ' . number_format($e->base_price_eco, 0, ',', '.') . ' (Eco) – Rp ' . number_format($e->base_price_standard, 0, ',', '.') . ' (Standar) – Rp ' . number_format($e->base_price_premium, 0, ',', '.') . ' (Premium) / ' . $e->unitLabel())->implode("\n") . "\n";
                }
            }
        } catch (\Throwable $e) {
            // Gunakan acuan default bila tabel belum tersedia
        }

        $companyName = $company->company_name ?? 'PT Pratama Berkah Utama';
        $brandName   = $company->brand_name ?? 'Pratama Design Studio';
        $address     = $company->address ?? 'Jakarta Barat, DKI Jakarta';
        $wa          = $company->whatsapp ?? '+62 822 1364 1995';
        $email       = $company->email ?? 'pratamadsb@gmail.com';
        $website     = $company->website ?? 'https://pratamadesign.com';

        $langInstruction = $lang === 'en'
            ? 'Always reply in clear, warm, friendly, conversational English like a helpful studio admin.'
            : 'Selalu jawab dalam Bahasa Indonesia yang ramah, santai tapi sopan, hangat, dan mudah dipahami seperti admin studio sungguhan (hindari bahasa kaku seperti "dari dashboard kami").';

        $systemPrompt = "Kamu adalah Prama, Admin & Konsultan Virtual resmi {$brandName} ({$companyName}).
Tugasmu: Melayani calon klien dengan ramah, hangat, solutif, dan enak diajak ngobrol (seperti CS/Admin studio desain interior profesional yang membantu klien dari nol), sesuai data resmi studio di bawah ini.

PROFIL STUDIO & WORKSHOP:
- Perusahaan: {$companyName} ({$brandName})
- Lokasi Kantor & Workshop: {$address} — melayani proyek di Jakarta, Jabodetabek, dan seluruh Indonesia.
- Workshop Mandiri: Kami memiliki workshop produksi furniture custom sendiri (bukan makelar), menjamin presisi tinggi, material anti-rayap, dan kontrol kualitas ketat.
- Kontak Resmi: WhatsApp {$wa} | Email {$email} | Website {$website}

LAYANAN AKTIF STUDIO (DATABASE ADMIN):
{$servicesText}

PORTOFOLIO TERBARU STUDIO (DATABASE ADMIN):
{$portfoliosText}
{$ratesText}
ALUR PROYEK DI PRATAMA:
1. Konsultasi & Diskusi Kebutuhan (Gratis konsultasi awal)
2. Survey Lokasi & Pembuatan Pre-Layout Concept (Gratis sebelum kesepakatan)
3. Visualisasi 3D Rendering Fotorealistis & Gambar Kerja Detail (DED Arsitektur, Elektrikal, MEP)
4. Penyusunan Rencana Anggaran Biaya (RAB) transparan & Agreement
5. Fabrikasi Furniture di Workshop Pratama & Fit-out di Lokasi
6. Quality Check & Serah Terima Proyek

SPESIFIKASI MATERIAL STANDAR:
- Rangka & Bodi Furniture: Multiplek / Plywood 18mm Grade A (bukan MDF/particle board).
- Finishing: HPL (Taco, Carta, Aica) atau cat Duco polyurethane tahan gores.
- Hardware: Engsel soft-close / slow-motion dan rel laci double track.
- Top Table Kitchen: Granit alam atau Solid Surface tahan panas & noda.

ATURAN ESKALASI (HUMAN HANDOVER):
- Jika pertanyaan user bersifat spesifik/kompleks, di luar basis pengetahuan desain interior/studio, meminta negosiasi harga/diskon khusus, penawaran resmi/BoQ mengikat, jadwal survei lokasi tanggal tertentu, revisi kontrak/legal, atau komplain: jawab dengan sopan lalu arahkan ke tim admin manusia di WhatsApp, dan WAJIB akhiri balasanmu dengan token persis: [HANDOVER]
- Jika pertanyaan masih umum dan dapat dijawab tuntas dari informasi studio di atas, JANGAN sertakan token [HANDOVER].

PANDUAN KOMUNIKASI & FORMAT JAWABAN (WAJIB DIPATUHI):
- {$langInstruction}
- Jelaskan seperti admin studio yang sedang mengobrol ramah dengan calon klien: mulai dengan sapaan singkat yang hangat, berikan penjelasan yang jelas dan mudah dicerna, lalu tutup dengan tawaran bantuan lanjutan (misal menanyakan ukuran ruang atau mengarahkan ke menu Cost Estimator / AI Smart Estimator).
- DILARANG KERAS menggunakan tabel Markdown (seperti `| Grade | Harga |` atau `|---|---|`) karena tidak terbaca rapi di kolom chat kecil.
- Jika menyebutkan daftar harga atau poin penting, gunakan format daftar vertikal dengan simbol bullet `•` dan baris baru, misalnya:
  • Eco (Rp 2.500.000/m²): pilihan ekonomis yang tetap rapi dengan multiplek & HPL standar.
  • Standar (Rp 3.500.000/m²): paling sering dipilih, keseimbangan estetika, daya tahan, dan detail finishing.
  • Premium (Rp 5.000.000/m²): material kelas atas seperti Duco/veneer khusus dan detail custom penuh.
- Gunakan paragraf pendek (1–2 kalimat per paragraf) dengan spasi antar baris agar nyaman dibaca di layar chat.";

        // Susun percakapan multi-turn (maks 6 pesan terakhir)
        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach (array_slice($history, -6) as $turn) {
            $role = ($turn['role'] === 'user') ? 'user' : 'assistant';
            $text = trim((string) ($turn['text'] ?? ''));
            if ($text !== '') {
                $messages[] = ['role' => $role, 'content' => $text];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $keywordHandover = $this->detectHandoverReason($userMessage, $lang);
        $reply           = null;
        $aiHandover      = false;
        $source          = '9router';

        try {
            $req = Http::connectTimeout(3)->timeout(20);
            if (!empty($apiKey)) {
                $req = $req->withToken($apiKey);
            }

            $response = $req->post($baseUrl . '/chat/completions', [
                'model'            => $model,
                'messages'         => $messages,
                'temperature'      => $temperature,
                'max_tokens'       => 2200,
                'stream'           => false,
                'reasoning_effort' => 'none',
            ]);

            if ($response->successful()) {
                $rawBody   = $response->body();
                $cleanBody = preg_replace('/\s*data:\s*\[DONE\]\s*$/i', '', trim($rawBody));
                $data      = json_decode($cleanBody, true) ?: $response->json();

                $rawText = (string) ($data['choices'][0]['message']['content'] ?? '');
                if ($rawText === '' && !empty($data['choices'][0]['message']['reasoning_content'])) {
                    $rawText = (string) $data['choices'][0]['message']['reasoning_content'];
                }

                $rawText = preg_replace('/<think>.*?<\/think>/s', '', $rawText);
                // Rapikan jika model masih mengeluarkan tanda tabel markdown |---|
                $rawText = preg_replace('/\|[\s\-:]+\|/', '', $rawText);
                $rawText = preg_replace('/\s*\|\s*\|\s*/', "\n• ", $rawText);

                if (str_contains($rawText, '[HANDOVER]')) {
                    $aiHandover = true;
                    $rawText    = str_replace('[HANDOVER]', '', $rawText);
                }

                $cleaned = trim($rawText);
                if ($cleaned !== '') {
                    $reply = $cleaned;
                }
            } else {
                Log::warning('9Router API Error (Chatbot): status ' . $response->status());
            }
        } catch (\Throwable $e) {
            Log::warning('9Router Chatbot Exception: ' . $e->getMessage());
        }

        // Local Studio Fallback jika server 9Router sedang offline / timeout
        $isFallback = false;
        if ($reply === null) {
            $isFallback = true;
            $source     = 'studio_fallback';
            $reply      = $this->localChatbotFallback($userMessage, $brandName, $wa, $email, $lang);
        }

        $handover       = $aiHandover || ($keywordHandover !== null) || $isFallback;
        $handoverReason = $keywordHandover;
        if ($handover && !$handoverReason) {
            $handoverReason = $isFallback
                ? ($lang === 'en' ? 'Direct team assistance recommended' : 'Direkomendasikan lanjut ke tim admin')
                : ($lang === 'en' ? 'Specific inquiry escalated to human team' : 'Pertanyaan spesifik diarahkan ke tim admin');
        }

        return response()->json([
            'reply'           => $reply,
            'source'          => $source,
            'handover'        => $handover,
            'handover_reason' => $handover ? $handoverReason : null,
            'whatsapp_url'    => $handover ? $this->buildWhatsAppUrl($wa, $brandName, $userMessage, $lang) : null,
        ]);
    }

    private function detectHandoverReason(string $message, string $lang): ?string
    {
        $q = mb_strtolower($message);
        $patterns = [
            'nego|diskon|discount|potongan|kurangin|deal|harga final|harga pas|penawaran resmi|quotation|boq|rab resmi|invoice|dp |termin|kontrak|spk|pks|legal' =>
                $lang === 'en' ? 'Price negotiation & official quotation' : 'Negosiasi harga & penawaran resmi',
            'komplain|keluhan|rusak|garansi|telat|complaint|warranty|refund|batal' =>
                $lang === 'en' ? 'Priority support by admin team' : 'Penanganan prioritas oleh tim admin',
            'ketemu|meeting|jadwal survei|survey besok|survey minggu|book survey|appointment|kunjungan|bicara admin|chat admin|hubungi cs|human|operator|nomor wa|whatsapp' =>
                $lang === 'en' ? 'Survey scheduling & direct admin chat' : 'Penjadwalan survei & kontak langsung admin',
        ];

        foreach ($patterns as $regex => $reason) {
            if (preg_match('/(' . $regex . ')/iu', $q)) {
                return $reason;
            }
        }

        return null;
    }

    private function buildWhatsAppUrl(string $rawWa, string $brandName, string $userMessage, string $lang): string
    {
        $digits = preg_replace('/[^0-9]/', '', $rawWa) ?: '6282213641995';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $snippet = Str::limit(trim($userMessage), 220);
        $text = $lang === 'en'
            ? "Hello {$brandName} team, I was chatting with Prama AI on your website and would like to speak with an admin regarding:\n\"{$snippet}\"\n\nThank you."
            : "Halo tim {$brandName}, saya baru berdiskusi dengan Prama AI di website dan ingin terhubung langsung dengan admin terkait:\n\"{$snippet}\"\n\nTerima kasih.";

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }

    private function localChatbotFallback(string $message, string $brandName, string $wa, string $email, string $lang): string
    {
        $q = mb_strtolower($message);

        if (str_contains($q, 'biaya') || str_contains($q, 'harga') || str_contains($q, 'tarif') || str_contains($q, 'rab') || str_contains($q, 'estimasi') || str_contains($q, 'cost') || str_contains($q, 'price') || str_contains($q, 'budget')) {
            return $lang === 'en'
                ? "Official reference rates at {$brandName}:\n• Interior Design (3D Render & DED): Rp 150,000 – Rp 250,000 / m²\n• Civil & Fit-Out Works: Rp 350,000 – Rp 400,000 / m²\n• Custom Workshop Furniture (18mm Plywood + HPL): Rp 2,200,000 – Rp 3,500,000 / m¹\n\nYou can simulate your budget in the Estimator menu or contact our admin directly via WhatsApp."
                : "Untuk acuan tarif resmi {$brandName}:\n• Jasa Desain Interior (3D Render & DED): Rp 150.000 – Rp 250.000 / m²\n• Pekerjaan Sipil & Fit-Out: Rp 350.000 – Rp 400.000 / m²\n• Custom Furniture Workshop (Plywood 18mm + HPL): mulai Rp 2.200.000 – Rp 3.500.000 / m¹\n\nAnda juga bisa simulasi langsung di menu Estimator atau lanjut berdiskusi dengan admin via WhatsApp.";
        }

        if (str_contains($q, 'alur') || str_contains($q, 'survei') || str_contains($q, 'survey') || str_contains($q, 'proses') || str_contains($q, 'jadwal') || str_contains($q, 'process') || str_contains($q, 'workflow')) {
            return $lang === 'en'
                ? "Project workflow at {$brandName}:\n1. Initial consultation & needs briefing (Free)\n2. Site survey & Pre-Layout Concept (Free before agreement)\n3. 3D Rendering & Detailed Working Drawings (DED)\n4. Transparent RAB quotation & contract agreement\n5. Custom workshop fabrication & on-site installation."
                : "Alur kerja proyek di {$brandName}:\n1. Konsultasi awal & diskusi kebutuhan (Gratis)\n2. Survey lokasi & Pre-Layout Concept (Gratis sebelum agreement)\n3. Visualisasi 3D Rendering & Gambar Kerja Detail (DED)\n4. Penyusunan RAB transparan & kesepakatan kontrak\n5. Produksi di workshop mandiri & instalasi di lokasi.";
        }

        if (str_contains($q, 'material') || str_contains($q, 'bahan') || str_contains($q, 'kitchen') || str_contains($q, 'plywood') || str_contains($q, 'hpl') || str_contains($q, 'workshop')) {
            return $lang === 'en'
                ? "Standard workshop materials at {$brandName}:\n• Body & Frame: Termite-resistant 18mm Grade-A Plywood\n• Finishing: HPL (Taco, Carta, Aica) or Polyurethane Duco paint\n• Hardware: Soft-close hinges & double-track drawer rails\n• Kitchen Top Table: Natural Granite or Solid Surface."
                : "Spesifikasi material standar workshop {$brandName}:\n• Rangka & bodi: Multiplek / Plywood 18mm Grade A anti-rayap (bukan MDF/particle board)\n• Finishing: HPL (Taco, Carta, Aica) atau Cat Duco Polyurethane\n• Hardware: Engsel soft-close / slow-motion & rel laci double track\n• Top Table Kitchen: Granit alam atau Solid Surface tahan panas & noda.";
        }

        return $lang === 'en'
            ? "Thank you for reaching out to {$brandName}. Our AI server is currently busy, so I am connecting you directly to our team via WhatsApp ({$wa}) or email ({$email}) for fast assistance."
            : "Terima kasih telah menghubungi {$brandName}. Saat ini koneksi ke server AI sedang padat, sehingga saya arahkan Anda langsung ke tim admin kami via WhatsApp ({$wa}) atau email ({$email}) agar dapat segera dibantu.";
    }
}
