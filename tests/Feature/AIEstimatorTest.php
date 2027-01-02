<?php

namespace Tests\Feature;

use App\Models\EstimatorAddon;
use App\Models\EstimatorService;
use App\Models\EstimatorSetting;
use App\Models\User;
use App\Services\AIEstimatorService;
use App\Services\EstimatorCalculationService;
use Database\Seeders\EstimatorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AIEstimatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EstimatorSeeder::class);

        config()->set('services.ninerouter.base_url', 'http://mock-9router.local/v1');
        config()->set('services.ninerouter.api_key', 'test-key-not-real');
        config()->set('services.ninerouter.model', 'primary-model');
        config()->set('services.ninerouter.fallback_models', ['fallback-model']);
        config()->set('services.ninerouter.max_retries', 0);
        config()->set('services.ninerouter.connect_timeout', 2);
        config()->set('services.ninerouter.request_timeout', 5);
        config()->set('services.ninerouter.total_timeout', 15);
    }

    private function kitchenService(): EstimatorService
    {
        return EstimatorService::where('slug', 'kitchen_set')->firstOrFail();
    }

    private function bedroomService(): EstimatorService
    {
        return EstimatorService::where('slug', 'bedroom')->firstOrFail();
    }

    private function mockAiJson(array $intent, string $wrap = 'none'): void
    {
        $json = json_encode($intent, JSON_UNESCAPED_UNICODE);
        if ($wrap === 'markdown') {
            $json = "```json\n{$json}\n```";
        }

        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => $json]],
                ],
            ], 200),
        ]);
    }

    /** TEST 01 — Kitchen Set L-Shape (6 m¹ nominal, never 9 m²!) */
    public function test_01_kitchen_set_l_shape_uses_nominal_linear_meters(): void
    {
        $kitchen = $this->kitchenService();
        $topTable = EstimatorAddon::where('name', 'like', '%Top Table%')->firstOrFail();
        $backsplash = EstimatorAddon::where('name', 'like', '%Backsplash%')->firstOrFail();
        $led = EstimatorAddon::where('name', 'like', '%LED%')->firstOrFail();

        $this->mockAiJson([
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_type' => 'kitchen',
            'measurements' => ['room_area' => 9, 'shape' => 'L', 'side_a' => 3, 'side_b' => 3],
            'requirements' => [
                ['name' => 'Kabinet atas full plafon', 'classification' => 'INCLUDED'],
                ['name' => 'Top Table Granit Nero Assoluto', 'addon_id' => $topTable->id, 'classification' => 'ADDITIONAL', 'quantity' => 6],
                ['name' => 'Backsplash subway tile', 'addon_id' => $backsplash->id, 'classification' => 'ADDITIONAL', 'quantity' => 6],
                ['name' => 'Hidden LED strip warm white', 'addon_id' => $led->id, 'classification' => 'ADDITIONAL', 'quantity' => 1],
                ['name' => 'Rak piring tarik stainless', 'classification' => 'UNAVAILABLE'],
                ['name' => 'Sink undermount hitam', 'classification' => 'UNAVAILABLE'],
            ],
            'assumptions' => [],
            'recommendations' => ['Gunakan engsel soft-close tahan lembab.'],
            'clarification_required' => false,
            'clarification_questions' => [],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen Set bentuk L sisi A 3m sisi B 3m, luas 9m², kabinet atas full plafon, granit Nero Assoluto, rak piring tarik stainless, sink undermount hitam, backsplash subway tile, hidden LED strip warm white.',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_area' => 9,
            'shape' => 'L',
            'side_a' => 3,
            'side_b' => 3,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $json = $res->json();

        $this->assertEquals('9router', $json['source']);
        $this->assertEquals(6.0, (float) $json['summary']['primary_qty']);
        $this->assertEquals(19200000, $json['totals']['base_total']);
        $this->assertEquals(1200000, $json['totals']['design_fee_total']);
        $this->assertEquals(13500000, $json['totals']['addons_total']); // 8.1M + 3.9M + 1.5M
        $this->assertEquals(33900000, $json['totals']['grand_total']);
        $this->assertEquals('Rp33.900.000', $json['totals']['grand_total_formatted']);
        $this->assertTrue($json['is_partial']); // Nero Assoluto, sink, rak piring need confirmation / unavailable

        $pendingNames = mb_strtolower(implode(' ', array_merge(
            array_column($json['unavailable_items'], 'name'),
            array_column($json['confirmation_items'], 'name')
        )));
        $this->assertStringContainsString('nero assoluto', $pendingNames);
        $this->assertStringContainsString('rak piring', $pendingNames);
        $this->assertStringContainsString('sink', $pendingNames);
    }

    /** TEST 01b — Add-on volume can differ from main cabinet length */
    public function test_01b_addon_supports_independent_volumes(): void
    {
        $kitchen = $this->kitchenService();
        $topTable = EstimatorAddon::where('name', 'like', '%Top Table%')->firstOrFail();
        $backsplash = EstimatorAddon::where('name', 'like', '%Backsplash%')->firstOrFail();
        $led = EstimatorAddon::where('name', 'like', '%LED%')->firstOrFail();

        $this->mockAiJson([
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_type' => 'kitchen',
            'measurements' => ['shape' => 'L', 'side_a' => 3, 'side_b' => 3],
            'requirements' => [
                ['name' => 'Top Table Granit', 'addon_id' => $topTable->id, 'classification' => 'ADDITIONAL', 'quantity' => 5],
                ['name' => 'Backsplash', 'addon_id' => $backsplash->id, 'classification' => 'ADDITIONAL', 'quantity' => 4],
                ['name' => 'LED Strip', 'addon_id' => $led->id, 'classification' => 'ADDITIONAL', 'quantity' => 1],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen set 6m dengan top table 5m, backsplash 4m, LED 1 paket.',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'shape' => 'L',
            'side_a' => 3,
            'side_b' => 3,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $addons = collect($res->json('additional_items'));
        $this->assertEquals(5.0, (float) $addons->firstWhere('addon_id', $topTable->id)['volume']);
        $this->assertEquals(4.0, (float) $addons->firstWhere('addon_id', $backsplash->id)['volume']);
        $this->assertEquals(1.0, (float) $addons->firstWhere('addon_id', $led->id)['volume']);
        // 19.2M + 6.75M + 2.6M + 1.5M + 1.2M = 31.25M
        $this->assertEquals(31250000, $res->json('totals.grand_total'));
    }

    /** TEST 02 — Master Bedroom Anti-Duplication */
    public function test_02_master_bedroom_prevents_double_counting_included_items(): void
    {
        $bedroom = $this->bedroomService();
        $led = EstimatorAddon::where('name', 'like', '%LED%')->firstOrFail();

        $this->mockAiJson([
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_type' => 'bedroom',
            'measurements' => ['room_area' => 20, 'length' => 4, 'width' => 5],
            'requirements' => [
                ['name' => 'Wardrobe custom full plafon', 'classification' => 'ADDITIONAL', 'quantity' => 1], // maliciously marked ADDITIONAL by AI!
                ['name' => 'Dipan / tempat tidur 180x200', 'classification' => 'ADDITIONAL', 'quantity' => 1],
                ['name' => 'Backdrop headboard', 'classification' => 'ADDITIONAL', 'quantity' => 1],
                ['name' => 'Dua nakas', 'classification' => 'UNAVAILABLE'],
                ['name' => 'Meja rias', 'classification' => 'UNAVAILABLE'],
                ['name' => 'Pencahayaan LED warm white', 'addon_id' => $led->id, 'classification' => 'ADDITIONAL', 'quantity' => 1],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Saya ingin membuat interior master bedroom berukuran 4 × 5 meter dengan gaya Japandi dan material grade standar. Kebutuhan meliputi tempat tidur ukuran 180 × 200 cm, backdrop headboard, wardrobe custom full plafon, dua nakas, meja rias, dan pencahayaan LED warm white.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $json = $res->json();

        $this->assertEquals(52000000, $json['totals']['base_total']);
        $this->assertEquals(3600000, $json['totals']['design_fee_total']);
        $this->assertEquals(55600000, $json['totals']['base_total'] + $json['totals']['design_fee_total']);
        $this->assertEquals(1500000, $json['totals']['addons_total']); // ONLY LED!
        $this->assertEquals(57100000, $json['totals']['grand_total']);

        $includedText = mb_strtolower(implode(' ', array_column($json['included_items'], 'name')));
        $this->assertStringContainsString('wardrobe', $includedText);
        $this->assertStringContainsString('headboard', $includedText);
        $this->assertStringContainsString('dipan', $includedText);

        $unavailText = mb_strtolower(implode(' ', array_column($json['unavailable_items'], 'name')));
        $this->assertStringContainsString('nakas', $unavailText);
        $this->assertStringContainsString('meja rias', $unavailText);
    }

    /** TEST 03 — Grade Switching (No double multiplication!) */
    public function test_03_grade_switching_uses_exact_db_prices_without_double_multiplier(): void
    {
        $bedroom = $this->bedroomService();
        $expected = [
            'eco' => 1800000 * 20,
            'standard' => 2600000 * 20,
            'premium' => 3800000 * 20,
        ];

        foreach ($expected as $grade => $baseTotal) {
            Http::fake(['*' => Http::response([], 503)]);
            $res = $this->postJson(route('ai-estimator.generate'), [
                'prompt' => "Master bedroom 20m² grade {$grade}.",
                'service_id' => $bedroom->id,
                'grade' => $grade,
                'room_area' => 20,
                'include_design_fee' => false,
            ]);
            $res->assertOk();
            $this->assertEquals($baseTotal, $res->json('totals.base_total'), "Failed base_total for grade {$grade}");
            $this->assertEquals($baseTotal, $res->json('totals.grand_total'), "Failed grand_total for grade {$grade}");
        }
    }

    /** TEST 04 — Explicit second wardrobe is distinguished from included wardrobe */
    public function test_04_additional_second_wardrobe_is_flagged_for_confirmation(): void
    {
        $bedroom = $this->bedroomService();
        $this->mockAiJson([
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_type' => 'bedroom',
            'measurements' => ['room_area' => 20],
            'requirements' => [
                ['name' => 'Wardrobe utama', 'classification' => 'INCLUDED', 'is_additional_unit' => false],
                ['name' => 'Wardrobe kedua', 'classification' => 'NEED_CONFIRMATION', 'is_additional_unit' => true],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² dengan wardrobe bawaan dan tambahan wardrobe kedua.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $this->assertNotEmpty($res->json('included_items'));
        $this->assertNotEmpty($res->json('confirmation_items'));
        $confText = mb_strtolower(implode(' ', array_column($res->json('confirmation_items'), 'name')));
        $this->assertStringContainsString('wardrobe', $confText);
        $this->assertTrue($res->json('is_partial'));
    }

    /** TEST 05 — Kitchen add-ons MUST NOT leak into Master Bedroom */
    public function test_05_kitchen_addons_are_rejected_for_master_bedroom(): void
    {
        $bedroom = $this->bedroomService();
        $topTable = EstimatorAddon::where('name', 'like', '%Top Table%')->firstOrFail();

        $this->mockAiJson([
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_type' => 'bedroom',
            'measurements' => ['room_area' => 20],
            'requirements' => [
                ['name' => 'Top Table Granit', 'addon_id' => $topTable->id, 'classification' => 'ADDITIONAL', 'quantity' => 20],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² dengan top table granit.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => false,
        ]);

        $res->assertOk();
        $this->assertEquals(0, $res->json('totals.addons_total'));
        $this->assertEmpty($res->json('additional_items'));
    }

    /** TEST 06 — Unavailable material never gets a fabricated price */
    public function test_06_unavailable_material_never_fabricates_price(): void
    {
        $kitchen = $this->kitchenService();
        $this->mockAiJson([
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_type' => 'kitchen',
            'measurements' => ['shape' => 'I', 'side_a' => 4],
            'requirements' => [
                ['name' => 'Sink undermount hitam matte', 'price' => 3500000, 'classification' => 'ADDITIONAL'],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen set lurus 4m dengan sink undermount hitam matte.',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'shape' => 'I',
            'side_a' => 4,
            'include_design_fee' => false,
        ]);

        $res->assertOk();
        $this->assertEquals(0, $res->json('totals.addons_total'));
        $this->assertEquals(4 * 3200000, $res->json('totals.grand_total'));
        $this->assertNotEmpty($res->json('unavailable_items'));
        $this->assertTrue($res->json('is_partial'));
    }

    /** TEST 07 — Kitchen Set with only m² area requests clarification */
    public function test_07_kitchen_set_with_only_area_requests_clarification(): void
    {
        $kitchen = $this->kitchenService();
        Http::fake(['*' => Http::response([], 503)]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen set rumah luas 9m².',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_area' => 9,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $this->assertTrue($res->json('clarification_required'));
        $this->assertNotEmpty($res->json('clarification_questions'));
        $this->assertEquals(0.0, (float) $res->json('summary.primary_qty'));
        $this->assertEquals(0, $res->json('totals.base_total'));
    }

    /** TEST 08 — Primary AI model fails, fallback model succeeds */
    public function test_08_primary_model_failure_switches_to_fallback_model(): void
    {
        $bedroom = $this->bedroomService();
        Http::fakeSequence('http://mock-9router.local/v1/chat/completions')
            ->push(['error' => 'rate limited'], 429)
            ->push([
                'choices' => [
                    ['message' => ['content' => json_encode([
                        'service_id' => $bedroom->id,
                        'grade' => 'standard',
                        'room_type' => 'bedroom',
                        'measurements' => ['room_area' => 20],
                        'requirements' => [],
                    ])]],
                ],
            ], 200);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m²',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => false,
        ]);

        $res->assertOk();
        $this->assertEquals('9router', $res->json('source'));
        $this->assertEquals('fallback-model', $res->json('model_used'));
    }

    /** TEST 09 — All AI models fail with HTTP 401: immediate clean fallback, no technical leak */
    public function test_09_auth_error_falls_back_cleanly_without_leaking_technical_details(): void
    {
        $bedroom = $this->bedroomService();
        Http::fake([
            'http://mock-9router.local/v1/chat/completions' => Http::response(
                ['error' => 'API key required for remote API access'],
                401
            ),
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² grade standard.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $this->assertEquals('studio_fallback', $res->json('source'));
        $this->assertNull($res->json('model_used'));
        $this->assertEquals(55600000, $res->json('totals.grand_total'));
        $this->assertEquals(EstimatorCalculationService::FALLBACK_MESSAGE_ID, $res->json('source_message'));

        // Should NOT retry or try fallback model after HTTP 401!
        Http::assertSentCount(1);

        $bodyStr = mb_strtolower($res->getContent());
        $this->assertStringNotContainsString('api key', $bodyStr);
        $this->assertStringNotContainsString('9router', $bodyStr);
        $this->assertStringNotContainsString('mock-9router', $bodyStr);
    }

    /** TEST 10 — Malformed JSON, markdown JSON, invalid IDs, fake prices, negative qty */
    public function test_10_invalid_and_markdown_ai_responses_are_safely_handled(): void
    {
        $service = app(AIEstimatorService::class);

        // Markdown fenced JSON parses cleanly and strips fake prices
        $parsed = $service->parseStructuredResponse(json_encode([
            'choices' => [['message' => ['content' => "```json\n{\"service_id\":1,\"grand_total\":999999,\"requirements\":[{\"name\":\"Top Table\",\"price\":1,\"quantity\":-5}]}\n```"]]],
        ]));
        $this->assertTrue($parsed['ok']);
        $this->assertArrayNotHasKey('grand_total', $parsed['data']);
        $this->assertArrayNotHasKey('price', $parsed['data']['requirements'][0]);

        // Malformed JSON rejected
        $bad = $service->parseStructuredResponse(json_encode([
            'choices' => [['message' => ['content' => 'not json at all']]],
        ]));
        $this->assertFalse($bad['ok']);
        $this->assertEquals('malformed_json', $bad['error_type']);

        // Missing identity fields rejected
        $missing = $service->parseStructuredResponse(json_encode([
            'choices' => [['message' => ['content' => '{"foo":"bar"}']]],
        ]));
        $this->assertFalse($missing['ok']);
        $this->assertEquals('missing_fields', $missing['error_type']);

        // Negative quantity and bogus service/addon IDs via HTTP flow
        $kitchen = $this->kitchenService();
        $this->mockAiJson([
            'service_id' => 999999,
            'grade' => 'standard',
            'room_type' => 'kitchen',
            'measurements' => ['shape' => 'I', 'side_a' => 3],
            'grand_total' => 123456789,
            'requirements' => [
                ['name' => 'Mystery Addon', 'addon_id' => 999999, 'price' => 50000000, 'quantity' => -3],
            ],
        ]);
        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen set lurus 3m.',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'shape' => 'I',
            'side_a' => 3,
            'include_design_fee' => false,
        ]);
        $res->assertOk();
        $this->assertEquals(3 * 3200000, $res->json('totals.grand_total'));
    }

    /** TEST 11 — Admin price change reflected immediately without code edit */
    public function test_11_admin_price_update_reflects_immediately(): void
    {
        $bedroom = $this->bedroomService();
        $bedroom->update(['base_price_standard' => 3000000]);

        Http::fake(['*' => Http::response([], 503)]);
        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 10m² grade standard.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 10,
            'include_design_fee' => false,
        ]);

        $res->assertOk();
        $this->assertEquals(30000000, $res->json('totals.grand_total'));
    }

    /** TEST 12 — Calculation determinism across 5 identical runs */
    public function test_12_calculation_is_deterministic_across_five_runs(): void
    {
        $bedroom = $this->bedroomService();
        Http::fake(['*' => Http::response([], 503)]);

        $totals = [];
        for ($i = 0; $i < 5; $i++) {
            $res = $this->postJson(route('ai-estimator.generate'), [
                'prompt' => 'Master bedroom 4x5 meter dengan LED warm white.',
                'service_id' => $bedroom->id,
                'grade' => 'standard',
                'room_area' => 20,
                'include_design_fee' => true,
            ]);
            $res->assertOk();
            $totals[] = $res->json('totals.grand_total');
        }
        $this->assertCount(1, array_unique($totals));
        $this->assertEquals(57100000, $totals[0]);
    }

    /** TEST 13 — English localization response */
    public function test_13_english_localization_messages(): void
    {
        $bedroom = $this->bedroomService();
        Http::fake(['*' => Http::response([], 503)]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² standard grade.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'lang' => 'en',
        ]);

        $res->assertOk();
        $this->assertEquals(EstimatorCalculationService::FALLBACK_MESSAGE_EN, $res->json('source_message'));
        $this->assertStringContainsString('Hello Pratama Design Studio', $res->json('export_summary'));
    }

    /** TEST 14 — Export consistency across table total, export summary, and WhatsApp URL */
    public function test_14_export_consistency_matches_calculated_grand_total(): void
    {
        $bedroom = $this->bedroomService();
        Http::fake(['*' => Http::response([], 503)]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 4x5 meter.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $formatted = $res->json('totals.grand_total_formatted');
        $this->assertEquals('Rp55.600.000', $formatted);
        $this->assertStringContainsString($formatted, $res->json('export_summary'));
        $this->assertStringContainsString(rawurlencode($formatted), $res->json('whatsapp_url'));
    }

    /** TEST 16 — Regression: Manual Cost Estimator, AI page & Admin Estimator load cleanly */
    public function test_16_regression_pages_load_without_errors(): void
    {
        $this->get(route('ai-estimator.index'))->assertOk()->assertSee('AI Smart Cost Estimator');
        $this->get(route('estimator.index'))->assertOk()->assertSee('Cost Estimator');

        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true, 'email_verified_at' => now()]);
        $this->actingAs($admin)->get(route('admin.estimator.index'))->assertOk()->assertSee('Kitchen Set Custom');
    }

    /** TEST 17 — Master Bedroom without Ambient LED equals Rp55.600.000 */
    public function test_17_master_bedroom_without_ambient_led(): void
    {
        $bedroom = $this->bedroomService();
        $this->mockAiJson([
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_type' => 'bedroom',
            'measurements' => ['room_area' => 20, 'length' => 4, 'width' => 5],
            'requirements' => [
                ['name' => 'Dipan / bed frame 180x200', 'classification' => 'INCLUDED'],
                ['name' => 'Backdrop headboard', 'classification' => 'INCLUDED'],
                ['name' => 'Wardrobe full plafon dengan lampu sensor LED pintu', 'classification' => 'INCLUDED'],
                ['name' => 'Sepasang nakas gantung', 'classification' => 'UNAVAILABLE'],
                ['name' => 'Meja rias minimalis', 'classification' => 'UNAVAILABLE'],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 4x5 meter dengan dipan, backdrop headboard, wardrobe full plafon dengan lampu sensor LED pintu, dua nakas, dan meja rias.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $this->assertEquals(52000000, $res->json('totals.base_total'));
        $this->assertEquals(3600000, $res->json('totals.design_fee_total'));
        $this->assertEquals(0, $res->json('totals.addons_total'));
        $this->assertEquals(55600000, $res->json('totals.grand_total'));
        $this->assertEmpty($res->json('additional_items'));
    }

    /** TEST 18 — Sliding Mirror Door & Wood Slat classified as UPGRADE on Standard Master Bedroom */
    public function test_18_bedroom_sliding_mirror_door_and_wall_slat_are_upgrade_on_standard(): void
    {
        $bedroom = $this->bedroomService();
        $this->mockAiJson([
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_type' => 'bedroom',
            'measurements' => ['room_area' => 20],
            'requirements' => [
                ['name' => 'Wardrobe pintu geser cermin', 'classification' => 'ADDITIONAL'],
                ['name' => 'Panel kisi-kisi kayu dekoratif', 'classification' => 'ADDITIONAL'],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² dengan wardrobe pintu geser cermin dan panel kisi-kisi kayu.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $upgradeConcepts = array_column($res->json('upgrade_items'), 'concept');
        $includedConcepts = array_column($res->json('included_items'), 'concept');
        $this->assertContains('sliding_mirror_door', $upgradeConcepts);
        $this->assertContains('wall_slat', $upgradeConcepts);
        $this->assertContains('wardrobe', $includedConcepts);
        $this->assertEquals(0, $res->json('totals.addons_total'));
        $this->assertTrue($res->json('is_partial'));
    }

    /** TEST 19 — Cross-language ID/EN parity: identical numbers, volumes, classifications & zero raw enums */
    public function test_19_cross_language_id_en_parity_and_no_raw_enums(): void
    {
        $kitchen = $this->kitchenService();
        $topTable = EstimatorAddon::where('name', 'like', '%Top Table%')->firstOrFail();
        $backsplash = EstimatorAddon::where('name', 'like', '%Backsplash%')->firstOrFail();
        $led = EstimatorAddon::where('name', 'like', '%LED%')->firstOrFail();

        $this->mockAiJson([
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_type' => 'kitchen',
            'measurements' => ['room_area' => 9, 'shape' => 'L', 'side_a' => 3, 'side_b' => 3],
            'requirements' => [
                ['name' => 'Kabinet atas full plafon', 'classification' => 'INCLUDED'],
                ['name' => 'Top Table Granit Nero Assoluto', 'addon_id' => $topTable->id, 'classification' => 'ADDITIONAL', 'quantity' => 6],
                ['name' => 'Backsplash subway tile', 'addon_id' => $backsplash->id, 'classification' => 'ADDITIONAL', 'quantity' => 6],
                ['name' => 'Hidden LED strip warm white', 'addon_id' => $led->id, 'classification' => 'ADDITIONAL', 'quantity' => 1],
                // Deliberately flip LLM classification to test backend canonical override!
                ['name' => 'Rak piring tarik stainless', 'classification' => 'UPGRADE'],
                ['name' => 'Sink undermount hitam', 'classification' => 'UPGRADE'],
            ],
            'assumptions_i18n' => [
                'id' => ['Perhitungan memakai panjang nominal.'],
                'en' => ['Calculation uses nominal length.'],
            ],
            'recommendations_i18n' => [
                'id' => ['Gunakan engsel soft-close tahan lembab (ID 1)'],
                'en' => ['Use moisture-resistant soft-close hinges (Add-on ID 5)'],
            ],
        ]);

        // Website in EN while prompt is in ID
        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen Set bentuk L sisi A 3m sisi B 3m, kabinet atas full plafon, granit Nero Assoluto, rak piring tarik stainless, sink undermount hitam, backsplash subway tile, hidden LED strip warm white.',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_area' => 9,
            'shape' => 'L',
            'side_a' => 3,
            'side_b' => 3,
            'include_design_fee' => true,
            'lang' => 'en',
        ]);

        $res->assertOk();
        $json = $res->json();
        $idLoc = $json['locales']['id'];
        $enLoc = $json['locales']['en'];

        // Exact numeric parity
        $this->assertEquals($idLoc['data']['grand_total'], $enLoc['data']['grand_total']);
        $this->assertEquals(33900000, $enLoc['data']['grand_total']);
        $this->assertEquals(array_column($idLoc['data']['items'], 'volume'), array_column($enLoc['data']['items'], 'volume'));

        // Canonical backend classification overrides AI flipping rak piring/sink to UPGRADE
        $this->assertContains('dish_rack', array_column($idLoc['unavailable_items'], 'concept'));
        $this->assertContains('sink', array_column($idLoc['unavailable_items'], 'concept'));
        $this->assertNotContains('top_table', array_column($idLoc['unavailable_items'], 'concept'));
        $this->assertContains('dish_rack', array_column($enLoc['unavailable_items'], 'concept'));
        $this->assertContains('sink', array_column($enLoc['unavailable_items'], 'concept'));
        $this->assertNotContains('top_table', array_column($enLoc['unavailable_items'], 'concept'));
        $this->assertNotEmpty($enLoc['confirmation_items']);

        // Separated service_name vs room_type
        $this->assertNotEquals($idLoc['summary']['service_name'], $idLoc['summary']['room_type']);
        $this->assertEquals('Dapur', $idLoc['summary']['room_type']);
        $this->assertEquals('Kitchen', $enLoc['summary']['room_type']);

        // Clear Design & Supervision fee wording
        $this->assertStringContainsString('Dihitung dalam estimasi (Rp1.200.000)', $idLoc['summary']['design_fee_text']);
        $this->assertStringContainsString('Included in the estimate (Rp1.200.000)', $enLoc['summary']['design_fee_text']);

        // Internal DB IDs stripped & recommendations properly punctuated
        $this->assertStringNotContainsString('(ID 1)', implode(' ', $idLoc['recommendations']));
        $this->assertStringNotContainsString('(Add-on ID 5)', implode(' ', $enLoc['recommendations']));
        $this->assertStringEndsWith('.', $idLoc['recommendations'][0]);
        $this->assertStringEndsWith('.', $enLoc['recommendations'][0]);

        // Zero raw internal enum codes exposed as status labels or parenthesized tokens
        $rawEnums = ['INCLUDED', 'ADDITIONAL', 'UPGRADE', 'UNAVAILABLE', 'NEED_CONFIRMATION', 'PARTIAL', 'DESIGN_FEE'];
        foreach ([$idLoc, $enLoc] as $locData) {
            foreach ($rawEnums as $enum) {
                $this->assertStringNotContainsString("({$enum})", $locData['export_summary']);
                if (str_contains($enum, '_')) {
                    $this->assertStringNotContainsString($enum, $locData['export_summary']);
                }
                foreach ($locData['data']['items'] as $row) {
                    $this->assertNotEquals($enum, $row['classification_label']);
                }
                foreach (array_merge($locData['included_items'], $locData['upgrade_items'], $locData['unavailable_items'], $locData['confirmation_items']) as $row) {
                    $this->assertNotEquals($enum, $row['classification_label']);
                }
            }
        }
    }

    /** TEST 20 — Typo normalization, exact disclaimer text, and wardrobe dimensions guard */
    public function test_20_typo_normalization_disclaimer_and_wardrobe_dimension_guard(): void
    {
        $bedroom = $this->bedroomService();
        $this->mockAiJson([
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_type' => 'bedroom',
            'measurements' => ['room_area' => 20],
            'requirements' => [
                ['name' => 'Wardrobe 200cm Full Plafan', 'classification' => 'INCLUDED'],
            ],
            'recommendations_i18n' => [
                'id' => ['Gunakan lemari Full Plafan di database (ID 2)'],
                'en' => ['Use Full Plafan wardrobe'],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² dengan wardrobe 200cm full plafon dan wardrobe 2 meter.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $idLoc = $res->json('locales.id');
        $enLoc = $res->json('locales.en');

        // Typo normalized & internal ref stripped
        $recId = implode(' ', $idLoc['recommendations']);
        $this->assertStringNotContainsString('Plafan', $recId);
        $this->assertStringContainsString('Plafon', $recId);
        $this->assertStringNotContainsString('(ID 2)', $recId);
        $this->assertStringNotContainsString('database', mb_strtolower($recId));

        // Exact bilingual disclaimer texts
        $this->assertEquals(\App\Services\EstimatorLocalizationService::DISCLAIMER_ID, $idLoc['disclaimer']);
        $this->assertEquals(\App\Services\EstimatorLocalizationService::DISCLAIMER_EN, $enLoc['disclaimer']);

        // "wardrobe 200cm" & "wardrobe 2 meter" MUST NOT trigger second-unit confirmation!
        $confText = mb_strtolower(implode(' ', array_column($idLoc['confirmation_items'], 'name')));
        $this->assertStringNotContainsString('wardrobe', $confText);
    }

    /** TEST 21 — Narrative vs Backend Classification Consistency Guard (ID & EN) */
    public function test_21_narrative_contradictions_are_filtered_and_replaced_by_backend_status(): void
    {
        $kitchen = $this->kitchenService();
        $topTable = EstimatorAddon::where('name', 'like', '%Top Table%')->firstOrFail();

        $this->mockAiJson([
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_type' => 'kitchen',
            'measurements' => ['shape' => 'L', 'side_a' => 3, 'side_b' => 3, 'room_area' => 9],
            'requirements' => [
                ['name' => 'Kabinet atas full plafon', 'classification' => 'INCLUDED'],
                ['name' => 'Top Table Granit', 'addon_id' => $topTable->id, 'classification' => 'ADDITIONAL', 'quantity' => 6],
                ['name' => 'Rak piring tarik stainless', 'classification' => 'UPGRADE'],
                ['name' => 'Sink undermount hitam', 'classification' => 'UPGRADE'],
            ],
            'assumptions_i18n' => [
                'id' => [
                    'Rak piring tarik stainless dan sink undermount hitam merupakan upgrade spesifikasi standar.',
                    'Kabinet atas sudah termasuk dalam paket namun dikenakan biaya tambahan terpisah.',
                    'Top Table Granit dikategorikan sebagai add-on granit standar.',
                    'Tinggi plafon dapur diasumsikan standar 2.8 meter.',
                ],
                'en' => [
                    'Stainless pull-out dish rack and black undermount sink are spec upgrades above standard.',
                    'Top Table Granite is classified as a standard granite add-on.',
                    'Kitchen ceiling height is assumed to be standard 2.8 meters.',
                ],
            ],
            'recommendations_i18n' => [
                'id' => [
                    'Rak piring tarik stainless merupakan upgrade di atas standar yang mahal.',
                    'Pastikan ventilasi dapur memadai untuk menjaga daya tahan material HPL dan plywood.',
                    'Sink undermount hitam memerlukan perawatan rutin agar bebas karat dan noda air.',
                ],
                'en' => [
                    'Black undermount sink is a spec upgrade above standard.',
                    'Ensure adequate kitchen ventilation to preserve HPL and plywood durability.',
                    'Black undermount sink requires regular maintenance to prevent rust and water stains.',
                ],
            ],
        ]);

        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen set L-shape 3+3m dengan kabinet atas, top table granit, rak piring tarik stainless, sink undermount hitam.',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'shape' => 'L',
            'side_a' => 3,
            'side_b' => 3,
            'room_area' => 9,
            'include_design_fee' => true,
        ]);

        $res->assertOk();
        $idLoc = $res->json('locales.id');
        $enLoc = $res->json('locales.en');

        $idAssump = mb_strtolower(implode(' ', $idLoc['assumptions']));
        $enAssump = mb_strtolower(implode(' ', $enLoc['assumptions']));
        $idRec    = mb_strtolower(implode(' ', $idLoc['recommendations']));
        $enRec    = mb_strtolower(implode(' ', $enLoc['recommendations']));

        // Contradicting upgrade/billed claims MUST be filtered out everywhere!
        $this->assertStringNotContainsString('upgrade spesifikasi standar', $idAssump);
        $this->assertStringNotContainsString('spec upgrades above standard', $enAssump);
        $this->assertStringNotContainsString('dikenakan biaya tambahan terpisah', $idAssump);
        $this->assertStringNotContainsString('upgrade di atas standar', $idRec);
        $this->assertStringNotContainsString('spec upgrade above standard', $enRec);

        // Redundant LLM classification echo stripped
        $this->assertStringNotContainsString('dikategorikan sebagai', $idAssump);
        $this->assertStringNotContainsString('is classified as', $enAssump);

        // Legitimate engineering assumptions & design recommendations MUST be preserved!
        $this->assertStringContainsString('2.8 meter', $idAssump);
        $this->assertStringContainsString('2.8 meters', $enAssump);
        $this->assertStringContainsString('ventilasi dapur', $idRec);
        $this->assertStringContainsString('perawatan rutin', $idRec);
        $this->assertStringContainsString('adequate kitchen ventilation', $enRec);

        // Authoritative backend status summary MUST appear matching final classification!
        $this->assertStringContainsString('harga belum tersedia', $idAssump);
        $this->assertStringContainsString('price upon request', $enAssump);
    }

    /** TEST 22 — DB-Driven Classification: Admin adds priced add-on for dish_rack -> ADDITIONAL */
    public function test_22_db_catalog_new_addon_overrides_default_unavailable(): void
    {
        $kitchen = $this->kitchenService();
        $newAddon = EstimatorAddon::create([
            'estimator_service_id' => $kitchen->id,
            'name' => 'Rak Piring Tarik Stainless',
            'description' => 'Rak piring stainless modular.',
            'price' => 1250000,
            'unit_type' => 'fixed',
            'is_active' => true,
        ]);

        Http::fake(['*' => Http::response([], 503)]);
        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Kitchen set lurus 3m dengan rak piring tarik stainless.',
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'shape' => 'I',
            'side_a' => 3,
            'include_design_fee' => false,
        ]);

        $res->assertOk();
        $addons = collect($res->json('additional_items'));
        $this->assertNotNull($addons->firstWhere('addon_id', $newAddon->id));
        $this->assertEmpty($res->json('unavailable_items'));
        $this->assertEquals(3 * 3200000 + 1250000, $res->json('totals.grand_total'));
    }

    /** TEST 23 — DB-Driven Classification: Admin includes nakas in bedroom spec -> INCLUDED */
    public function test_23_db_catalog_updated_package_scope_overrides_default_unavailable(): void
    {
        $bedroom = $this->bedroomService();
        $bedroom->update([
            'material_specs_standard' => $bedroom->material_specs_standard . ' Termasuk sepasang nakas gantung.',
        ]);

        Http::fake(['*' => Http::response([], 503)]);
        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² dengan sepasang nakas gantung.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => false,
        ]);

        $res->assertOk();
        $includedConcepts = array_column($res->json('included_items'), 'concept');
        $this->assertContains('nightstand', $includedConcepts);
        $this->assertNotContains('nightstand', array_column($res->json('unavailable_items'), 'concept'));
    }

    /** TEST 24 — DB-Driven Classification: Admin adds sliding mirror door add-on -> ADDITIONAL */
    public function test_24_db_catalog_new_addon_overrides_default_upgrade(): void
    {
        $bedroom = $this->bedroomService();
        $mirrorAddon = EstimatorAddon::create([
            'estimator_service_id' => $bedroom->id,
            'name' => 'Pintu Geser Cermin Wardrobe',
            'description' => 'Upgrade pintu cermin geser full frame.',
            'price' => 2500000,
            'unit_type' => 'fixed',
            'is_active' => true,
        ]);

        Http::fake(['*' => Http::response([], 503)]);
        $res = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => 'Master bedroom 20m² dengan pintu geser cermin.',
            'service_id' => $bedroom->id,
            'grade' => 'standard',
            'room_area' => 20,
            'include_design_fee' => false,
        ]);

        $res->assertOk();
        $this->assertNotNull(collect($res->json('additional_items'))->firstWhere('addon_id', $mirrorAddon->id));
        $this->assertEmpty($res->json('upgrade_items'));
        $this->assertEquals(20 * 2600000 + 2500000, $res->json('totals.grand_total'));
    }

    /** TEST 25 — Cross-language: Website ID with English prompt & Website EN with English prompt */
    public function test_25_website_id_and_en_with_english_prompt(): void
    {
        $kitchen = $this->kitchenService();
        $topTable = EstimatorAddon::where('name', 'like', '%Top Table%')->firstOrFail();

        $this->mockAiJson([
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'room_type' => 'kitchen',
            'measurements' => ['shape' => 'L', 'side_a' => 3, 'side_b' => 3, 'room_area' => 9],
            'requirements' => [
                ['name' => 'Full-height upper cabinet', 'classification' => 'INCLUDED'],
                ['name' => 'Granite countertop', 'addon_id' => $topTable->id, 'classification' => 'ADDITIONAL', 'quantity' => 6],
                ['name' => 'Pull-out dish rack', 'classification' => 'UNAVAILABLE'],
            ],
            'recommendations_i18n' => [
                'id' => ['Pastikan pencahayaan kerja cukup di area sink dan kompor.'],
                'en' => ['Ensure adequate task lighting over the sink and cooking zone.'],
            ],
        ]);

        $englishPrompt = 'L-shape kitchen set 3m + 3m (9m²), full-height upper cabinets, granite countertop, and stainless pull-out dish rack.';

        // Website ID + English prompt -> ID output!
        $resId = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => $englishPrompt,
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'shape' => 'L',
            'side_a' => 3,
            'side_b' => 3,
            'room_area' => 9,
            'include_design_fee' => true,
            'lang' => 'id',
        ]);
        $resId->assertOk();
        $this->assertEquals('Dapur', $resId->json('summary.room_type'));
        $this->assertEquals('Harga Belum Tersedia', $resId->json('unavailable_items.0.classification_label'));
        $this->assertStringContainsString('Halo Pratama Design Studio', $resId->json('export_summary'));

        // Website EN + English prompt -> EN output with identical grand total!
        $resEn = $this->postJson(route('ai-estimator.generate'), [
            'prompt' => $englishPrompt,
            'service_id' => $kitchen->id,
            'grade' => 'standard',
            'shape' => 'L',
            'side_a' => 3,
            'side_b' => 3,
            'room_area' => 9,
            'include_design_fee' => true,
            'lang' => 'en',
        ]);
        $resEn->assertOk();
        $this->assertEquals('Kitchen', $resEn->json('summary.room_type'));
        $this->assertEquals('Price Upon Request', $resEn->json('unavailable_items.0.classification_label'));
        $this->assertStringContainsString('Hello Pratama Design Studio', $resEn->json('export_summary'));
        $this->assertEquals($resId->json('totals.grand_total'), $resEn->json('totals.grand_total'));
    }
}
