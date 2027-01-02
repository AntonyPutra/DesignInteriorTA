<?php

namespace Tests\Feature;

use App\Http\Controllers\ChatbotController;
use App\Models\CompanyProfile;
use App\Models\EstimatorAddon;
use App\Models\EstimatorService;
use App\Models\Service;
use Database\Seeders\EstimatorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PramaChatbotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EstimatorSeeder::class);

        CompanyProfile::updateOrCreate(['id' => 1], [
            'company_name' => 'PT Pratama Berkah Utama',
            'brand_name'   => 'Pratama Design Studio',
            'whatsapp'     => '+62 822 1364 1995',
            'email'        => 'pratamadsb@gmail.com',
            'address'      => 'Jakarta Barat, DKI Jakarta',
        ]);

        Service::create([
            'name'        => 'Desain Interior Custom',
            'slug'        => 'desain-interior-custom',
            'description' => 'Layanan desain & build interior residensial dan komersial.',
            'status'      => 'active',
        ]);

        Service::create([
            'name'        => 'Layanan Nonaktif Uji',
            'slug'        => 'layanan-nonaktif-uji',
            'description' => 'Tidak boleh masuk prompt AI.',
            'status'      => 'inactive',
        ]);

        config()->set('services.ninerouter.base_url', 'http://mock-9router.local/v1');
        config()->set('services.ninerouter.api_key', 'test-key-not-real');
        config()->set('services.ninerouter.model', 'pratama_ai');
        config()->set('services.ninerouter.max_retries', 1);
        config()->set('services.ninerouter.connect_timeout', 2);
        config()->set('services.ninerouter.request_timeout', 5);
        config()->set('services.ninerouter.total_timeout', 15);
    }

    /** Inline numbered list normalization preserves numbers, currency, dimensions, %, URLs */
    public function test_01_format_normalization_splits_inline_steps_without_breaking_numbers(): void
    {
        $ctrl = app(ChatbotController::class);
        $raw  = "Alur proyek kami: 1. Konsultasi kebutuhan 2. Survei lokasi 3. Desain 3D 18 mm & 3,5 m 4. RAB Rp3.200.000 diskon 10% 5. Produksi 3 × 3 m 6. Serah terima\r\nInfo lengkap: https://pratamadesign.com/info";
        $out  = $ctrl->normalizeReplyFormatting($raw);

        $this->assertStringContainsString("1. Konsultasi kebutuhan\n2. Survei lokasi", $out);
        $this->assertStringContainsString('18 mm', $out);
        $this->assertStringContainsString('3,5 m', $out);
        $this->assertStringContainsString('Rp3.200.000', $out);
        $this->assertStringContainsString('10%', $out);
        $this->assertStringContainsString('3 × 3 m', $out);
        $this->assertStringContainsString('https://pratamadesign.com/info', $out);
        $this->assertStringNotContainsString("\r", $out);
    }

    /** Fallback workflow reply gives 6 stages ID & EN without invented slots/durations */
    public function test_02_fallback_workflow_id_and_en_have_six_stages_and_no_invented_duration(): void
    {
        Http::fake(['*' => Http::response([], 503)]);

        $resId = $this->postJson(route('chat'), [
            'message' => 'Bagaimana alur kerja dan jadwal survei lokasi?',
            'lang'    => 'id',
        ]);
        $resId->assertOk();
        $this->assertEquals('studio_fallback', $resId->json('source'));
        $replyId = $resId->json('reply');
        $this->assertStringContainsString('1. Konsultasi kebutuhan dan anggaran', $replyId);
        $this->assertStringContainsString('6. Pemeriksaan akhir dan serah terima', $replyId);
        $this->assertStringContainsString('admin', mb_strtolower($replyId));
        $this->assertStringNotContainsString('hari kerja', mb_strtolower($replyId));
        $this->assertStringNotContainsString('**', $replyId);

        $resEn = $this->postJson(route('chat'), [
            'message' => 'How does the project workflow & site survey schedule work?',
            'lang'    => 'en',
        ]);
        $resEn->assertOk();
        $replyEn = $resEn->json('reply');
        $this->assertStringContainsString('1. Needs and budget consultation', $replyEn);
        $this->assertStringContainsString('6. Final inspection and handover', $replyEn);
        $this->assertStringNotContainsString('business days', mb_strtolower($replyEn));
        $this->assertStringNotContainsString('**', $replyEn);
    }

    /** Fallback pricing reads LIVE DB rates (ZERO hardcoded stale rates!) & follows admin updates */
    public function test_03_fallback_pricing_reflects_live_db_updates_and_no_hardcoded_rates(): void
    {
        $kitchen = EstimatorService::where('slug', 'kitchen_set')->firstOrFail();
        $kitchen->update(['base_price_standard' => 3750000]);

        Http::fake(['*' => Http::response([], 503)]);

        $res = $this->postJson(route('chat'), [
            'message' => 'Berapa kisaran biaya kitchen set per meter?',
            'lang'    => 'id',
        ]);
        $res->assertOk();
        $reply = $res->json('reply');
        $this->assertEquals('studio_fallback', $res->json('source'));
        $this->assertStringContainsString('Rp3.750.000', $reply);
        $this->assertStringNotContainsString('Rp 150.000', $reply);
        $this->assertStringNotContainsString('Rp 2.200.000', $reply);
        $this->assertStringContainsString('/cost-estimator', $reply);
        $this->assertStringContainsString('/ai-estimator', $reply);
    }

    /** Inactive services must NEVER leak into AI system prompt */
    public function test_04_inactive_service_excluded_from_prompt(): void
    {
        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => function ($request) {
                $sys = $request['messages'][0]['content'] ?? '';
                $this->assertStringContainsString('Desain Interior Custom', $sys);
                $this->assertStringNotContainsString('Layanan Nonaktif Uji', $sys);
                return Http::response([
                    'model'   => 'mock-model-a',
                    'choices' => [['finish_reason' => 'stop', 'message' => ['content' => 'Halo! Ada yang bisa saya bantu?']]],
                ], 200);
            },
        ]);

        $res = $this->postJson(route('chat'), ['message' => 'Layanan apa saja yang tersedia?', 'lang' => 'id']);
        $res->assertOk();
        $this->assertEquals('9router', $res->json('source'));
        $this->assertEquals('mock-model-a', $res->json('model_used'));
    }

    /** Multi-turn history window caps at 6 previous messages & accepts long replies (>1500 chars) */
    public function test_05_history_caps_at_six_turns_and_accepts_long_ai_messages(): void
    {
        $history = [];
        for ($i = 1; $i <= 8; $i++) {
            $history[] = ['role' => ($i % 2 === 1 ? 'user' : 'ai'), 'text' => "Pesan {$i} " . str_repeat('a', 1700)];
        }

        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => function ($request) {
                // 1 system + 6 history + 1 current user = 8 messages
                $this->assertCount(8, $request['messages']);
                $this->assertStringStartsWith('Pesan 3', $request['messages'][1]['content']);
                $this->assertStringStartsWith('Pesan 8', $request['messages'][6]['content']);
                $this->assertEquals('Pertanyaan baru', $request['messages'][7]['content']);
                return Http::response([
                    'choices' => [['finish_reason' => 'stop', 'message' => ['content' => 'Siap, saya catat.']]],
                ], 200);
            },
        ]);

        $res = $this->postJson(route('chat'), [
            'message' => 'Pertanyaan baru',
            'lang'    => 'id',
            'history' => $history,
        ]);
        $res->assertOk();
    }

    /** Explicit admin negation prevents false-positive handover */
    public function test_06_explicit_admin_negation_does_not_trigger_handover(): void
    {
        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => Http::response([
                'choices' => [['finish_reason' => 'stop', 'message' => ['content' => "Alur proyek kami terdiri dari enam tahap.\n\n1. Konsultasi\n2. Survei [HANDOVER]"]]],
            ], 200),
        ]);

        $res = $this->postJson(route('chat'), [
            'message' => 'Saya belum ingin bicara dengan admin, saya hanya ingin tahu alurnya.',
            'lang'    => 'id',
        ]);
        $res->assertOk();
        $this->assertEquals('9router', $res->json('source'));
        $this->assertFalse($res->json('handover'));
        $this->assertNull($res->json('whatsapp_url'));
        $this->assertStringNotContainsString('[HANDOVER]', $res->json('reply'));
    }

    /** Short negotiation follow-up includes concise context in validated WhatsApp URL */
    public function test_07_negotiation_whatsapp_url_carries_concise_context(): void
    {
        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => Http::response([
                'choices' => [['finish_reason' => 'stop', 'message' => ['content' => 'Untuk negosiasi harga silakan hubungi admin kami. [HANDOVER]']]],
            ], 200),
        ]);

        $res = $this->postJson(route('chat'), [
            'message' => 'Bisa saya negosiasikan harganya langsung dengan admin?',
            'lang'    => 'id',
            'history' => [
                ['role' => 'user', 'text' => 'Saya ingin kitchen set minimalis modern sepanjang 3 meter.'],
                ['role' => 'ai', 'text' => 'Spesifikasi kelas Standar menggunakan Plywood 18mm.'],
                ['role' => 'user', 'text' => 'Kalau saya pilih Premium, apa bedanya dengan yang tadi?'],
                ['role' => 'ai', 'text' => 'Premium menggunakan Multiplek 18mm anti-rayap dan Blum.'],
            ],
        ]);
        $res->assertOk();
        $this->assertTrue($res->json('handover'));
        $this->assertStringNotContainsString('[HANDOVER]', $res->json('reply'));
        $wa = $res->json('whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/6282213641995?text=', $wa);
        $decoded = rawurldecode(explode('?text=', $wa)[1]);
        $this->assertStringContainsString('Kitchen Set', $decoded);
        $this->assertStringContainsString('3 meter', $decoded);
        $this->assertStringContainsString('Premium', $decoded);
        $this->assertNotEmpty($res->json('schedule_note'));
    }

    /** NEVER use reasoning_content as fallback reply; strip <think> blocks; reject HTTP 401 without retry */
    public function test_08_never_uses_reasoning_content_and_no_retry_on_401(): void
    {
        // Case A: empty content with reasoning_content -> MUST fallback!
        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => Http::response([
                'choices' => [['finish_reason' => 'stop', 'message' => ['content' => '', 'reasoning_content' => 'secret internal thought']]],
            ], 200),
        ]);
        $res = $this->postJson(route('chat'), ['message' => 'Halo?', 'lang' => 'id']);
        $res->assertOk();
        $this->assertEquals('studio_fallback', $res->json('source'));
        $this->assertStringNotContainsString('secret internal thought', $res->json('reply'));

        // Case B: HTTP 401 -> MUST NOT retry (sent count stays 1!)
        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => Http::response(['error' => 'unauthorized'], 401),
        ]);
        $beforeCount = count(Http::recorded());
        $res401 = $this->postJson(route('chat'), ['message' => 'Alur kerja?', 'lang' => 'id']);
        $res401->assertOk();
        $this->assertEquals('studio_fallback', $res401->json('source'));
        $this->assertCount($beforeCount + 1, Http::recorded());
    }

    /** Strip <think> blocks & reject truncated (finish_reason=length) or raw JSON replies */
    public function test_09_strips_think_blocks_and_handles_truncated_or_raw_json(): void
    {
        Http::fakeSequence('http://mock-9router.local/v1/chat/completions')
            ->push(['choices' => [['finish_reason' => 'stop', 'message' => ['content' => '<think>internal</think>Halo dari Prama!']]]], 200)
            ->push(['choices' => [['finish_reason' => 'length', 'message' => ['content' => 'Jawaban terpotong di tengah']]]], 200)
            ->push(['choices' => [['finish_reason' => 'stop', 'message' => ['content' => '{"unexpected":"json"}']]]], 200);

        $r1 = $this->postJson(route('chat'), ['message' => 'Hi', 'lang' => 'id']);
        $this->assertEquals('Halo dari Prama!', $r1->json('reply'));
        $this->assertStringNotContainsString('<think>', $r1->json('reply'));

        $r2 = $this->postJson(route('chat'), ['message' => 'Hi', 'lang' => 'id']);
        $this->assertEquals('studio_fallback', $r2->json('source'));

        $r3 = $this->postJson(route('chat'), ['message' => 'Hi', 'lang' => 'id']);
        $this->assertEquals('studio_fallback', $r3->json('source'));
    }

    /** All 4 public pages render exactly ONE clean PRAMA AI widget with standalone JS */
    public function test_10_public_pages_render_single_clean_widget(): void
    {
        foreach (['/', '/services', '/cost-estimator', '/ai-estimator'] as $path) {
            $resp = $this->get($path);
            $resp->assertOk();
            $html = $resp->getContent();
            $this->assertEquals(1, substr_count($html, 'id="pramaChatbotWidget"'), "Duplicate widget on {$path}");
            $this->assertStringContainsString('js/prama-chatbot.js', $html);
            $this->assertStringContainsString('x-data="pramaChatbot"', $html);
            $this->assertStringNotContainsString('x-html', $html);
        }
    }
}
