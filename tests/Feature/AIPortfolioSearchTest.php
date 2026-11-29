<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Feature test: "Pencarian portofolio cerdas" (AI Portfolio Search).
 *
 * Mencakup dua jalur pencarian pada GET /ai-portfolio:
 *  1. AI semantic search (?ai_search=...) — 9Router di-mock, yang diuji
 *     adalah kontrak: prompt grounding katalog nyata + urutan hasil sesuai
 *     ID yang direkomendasikan model.
 *  2. Keyword search fallback (tanpa AI) pada /portfolio (?q=...) —
 *     filter title/location/design_style/project_type + status published.
 */
class AIPortfolioSearchTest extends TestCase
{
    use RefreshDatabase;

    protected Portfolio $modernOffice;
    protected Portfolio $luxuryPenthouse;
    protected Portfolio $draftKitchen;

    protected function setUp(): void
    {
        parent::setUp();

        $modern = PortfolioCategory::create(['name' => 'Modern', 'slug' => 'modern', 'status' => 'active']);
        $luxury = PortfolioCategory::create(['name' => 'Luxury', 'slug' => 'luxury', 'status' => 'active']);

        $this->modernOffice = Portfolio::create([
            'portfolio_category_id' => $modern->id,
            'title' => 'Modern Minimalist Office SCBD',
            'slug' => 'modern-office-scbd',
            'location' => 'Jakarta Selatan',
            'project_type' => 'Office',
            'room_type' => 'Working Room',
            'design_style' => 'Modern Minimalist',
            'description' => 'Desain kantor modern minimalis untuk kebutuhan korporat.',
            'year' => 2024,
            'status' => 'published',
        ]);

        $this->luxuryPenthouse = Portfolio::create([
            'portfolio_category_id' => $luxury->id,
            'title' => 'Luxury Penthouse Living Menteng',
            'slug' => 'luxury-penthouse-menteng',
            'location' => 'Jakarta Pusat',
            'project_type' => 'Residential',
            'room_type' => 'Living Room',
            'design_style' => 'Luxury Contemporary',
            'description' => 'Penthouse mewah dengan pemandangan kota di Menteng.',
            'year' => 2024,
            'status' => 'published',
        ]);

        // Draft & satu proyek lain: tidak boleh muncul di hasil AI yang di-mock.
        $this->draftKitchen = Portfolio::create([
            'portfolio_category_id' => $modern->id,
            'title' => 'Kitchen Set Japandi PIK',
            'slug' => 'kitchen-japandi-pik',
            'location' => 'Jakarta Utara',
            'project_type' => 'Residential',
            'room_type' => 'Kitchen',
            'design_style' => 'Japandi',
            'description' => 'Kitchen set kayu ala Japandi.',
            'year' => 2023,
            'status' => 'draft',
        ]);
    }

    /** Helper: mock 9Router yang mengembalikan array ID tertentu. */
    protected function fakeNineRouter(string $idsJson): void
    {
        Http::fake([
            '*/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => $idsJson]]],
            ], 200),
        ]);
    }

    public function test_ai_search_mengurutkan_hasil_sesuai_id_rekomendasi_model(): void
    {
        $this->fakeNineRouter('[' . $this->luxuryPenthouse->id . ',' . $this->modernOffice->id . ']');

        $response = $this->get('/ai-portfolio?ai_search=penthouse mewah jakarta');

        $response->assertOk()
            ->assertViewIs('ai-portfolio')
            ->assertViewHas('aiPrompt', 'penthouse mewah jakarta');

        $ids = $response->viewData('portfolios')->pluck('id')->all();

        $this->assertSame([$this->luxuryPenthouse->id, $this->modernOffice->id], $ids);
        $this->assertNotContains($this->draftKitchen->id, $ids, 'Draft tidak boleh direkomendasikan.');
    }

    public function test_prompt_mengandung_katalog_portofolio_dari_database(): void
    {
        $this->fakeNineRouter('[]');

        $this->get('/ai-portfolio?ai_search=dapur kayu')->assertOk();

        Http::assertSent(function ($request) {
            $system = $request['messages'][0]['content'] ?? '';
            return str_contains($system, 'Modern Minimalist Office SCBD')
                && str_contains($system, 'Luxury Penthouse Living Menteng')
                && !str_contains($system, 'Kitchen Set Japandi PIK') // draft tidak ikut grounding
                && str_contains($request['messages'][1]['content'], 'Pencarian Klien: dapur kayu');
        });
    }

    public function test_katalog_kosong_mengembalikan_tanpa_hasil(): void
    {
        $this->fakeNineRouter('[]');

        $response = $this->get('/ai-portfolio?ai_search=ruangan alien');

        $response->assertOk();
        $this->assertCount(0, $response->viewData('portfolios'));
    }

    public function test_id_halusinasi_model_diabaikan(): void
    {
        // Model mengembalikan ID yang tidak ada + ID asli; hanya yang ada yang tampil.
        $this->fakeNineRouter('[99999,' . $this->modernOffice->id . ']');

        $response = $this->get('/ai-portfolio?ai_search=ruang kerja korporat');

        $response->assertOk();
        $this->assertSame([$this->modernOffice->id], $response->viewData('portfolios')->pluck('id')->all());
    }

    public function test_tanpa_ai_search_filter_kategori_biasa_tetap_berjalan(): void
    {
        Http::fake(); // tidak boleh ada panggilan AI sama sekali

        $response = $this->get('/ai-portfolio?category=luxury');

        $response->assertOk();
        $this->assertSame([$this->luxuryPenthouse->id], $response->viewData('portfolios')->pluck('id')->all());
        Http::assertNothingSent();
    }

    public function test_keyword_search_tanpa_ai_mencocokan_judul_dan_gaya(): void
    {
        // Jalur fallback: keyword LIKE pada title/location/design_style/project_type.
        // Endpoint /api/* dilindungi api.bearer, jadi sertakan token dari config.
        $response = $this->withToken(config('services.ninerouter.app_bearer_token'))
            ->get('/api/portfolios?q=penthouse');

        $response->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'luxury-penthouse-menteng')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_keyword_search_mengabaikan_portofolio_draft(): void
    {
        $response = $this->withToken(config('services.ninerouter.app_bearer_token'))
            ->get('/api/portfolios?q=japandi');

        $response->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('meta.total', 0);
    }

    public function test_pencarian_api_dilindungi_bearer_token(): void
    {
        $this->getJson('/api/portfolios?q=office')->assertUnauthorized();

        $this->withToken(config('services.ninerouter.app_bearer_token'))
            ->getJson('/api/portfolios?q=office')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);
    }
}
