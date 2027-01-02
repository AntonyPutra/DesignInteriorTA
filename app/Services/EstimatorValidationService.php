<?php

namespace App\Services;

use App\Models\EstimatorAddon;
use App\Models\EstimatorGrade;
use App\Models\EstimatorService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class EstimatorValidationService
{
    /**
     * Normalized synonym groups for interior components (language-independent matching).
     */
    public const TERM_SYNONYMS = [
        'wardrobe' => [
            'wardrobe', 'lemari pakaian', 'lemari baju', 'lemari custom', 'sliding wardrobe',
            'wardrobe full plafon', 'wardrobe full plafond', 'walk-in closet', 'walk in closet',
            'lemari pintu geser', 'lemari pintu kaca', 'closet', 'armoire', 'pakaian kustom',
        ],
        'sliding_mirror_door' => [
            'sliding mirror door', 'sliding mirror', 'pintu geser cermin', 'pintu cermin geser',
            'cermin pintu geser', 'pintu kaca cermin', 'mirror sliding door',
        ],
        'bed_frame' => [
            'bed frame', 'dipan', 'rangka tempat tidur', 'tempat tidur', 'platform bed',
            'bed platform', 'ranjang', 'kasur support', 'storage bed', 'queen bed', 'king bed',
        ],
        'headboard' => [
            'headboard', 'backdrop headboard', 'backdrop kepala tempat tidur', 'sandaran kepala',
            'panel headboard', 'headboard cushion', 'padded headboard', 'headboard fabric linen',
        ],
        'top_table' => [
            'top table', 'countertop', 'counter top', 'table top', 'granit counter',
            'granit alam', 'solid surface', 'meja dapur granit', 'meja granit',
        ],
        'kitchen_cabinet' => [
            'kabinet atas', 'kabinet bawah', 'upper cabinet', 'lower cabinet',
            'kabinet dapur', 'kitchen cabinet', 'kitchen set', 'kabinet full plafon',
            'kabinet hpl', 'pantry cabinet', 'full plafon hpl',
        ],
        'backsplash' => [
            'backsplash', 'subway tile', 'kaca tempered dinding', 'keramik dinding dapur',
            'wall tile dapur', 'pelapis dinding area masak',
        ],
        'island' => [
            'kitchen island', 'meja island', 'mini bar', 'island table', 'island counter',
        ],
        'led' => [
            'hidden led', 'led strip', 'ambient led', 'ambient lighting', 'indirect led',
            'warm white led', 'led warm white', 'lampu warm white', 'pencahayaan led',
            'lampu led', 'warm lighting',
        ],
        'ceiling' => [
            'drop ceiling', 'plafon gypsum', 'gypsum board', 'pasang plafon', 'plafon baru',
            'pekerjaan plafon', 'ceiling gypsum',
        ],
        'flooring' => [
            'lantai spc', 'spc 4mm', 'spc 5mm', 'luxury vinyl', 'lantai vinyl', 'pelapis lantai',
            'underlayer foam', 'herringbone spc',
        ],
        'tv_backdrop' => [
            'backdrop tv', 'panel tv', 'entertainment panel', 'tv wall panel',
        ],
        'credenza' => [
            'credenza', 'credenza gantung', 'kabinet tv', 'tv console', 'rak tv',
        ],
        'nightstand' => [
            'nakas', 'nightstand', 'bedside table', 'meja samping tempat tidur', 'nakas gantung',
        ],
        'vanity' => [
            'meja rias', 'vanity table', 'dressing table', 'dresser',
        ],
        'dish_rack' => [
            'rak piring', 'rak piring tarik', 'dish rack', 'pull out rack', 'pull-out dish rack',
        ],
        'sink' => [
            'sink', 'wastafel dapur', 'kitchen sink', 'undermount sink', 'sink undermount', 'bak cuci piring',
        ],
        'wall_slat' => [
            'kisi-kisi', 'wood slat', 'wall moulding', 'molding', 'panel dinding', 'wall paneling',
        ],
    ];

    /**
     * Specific material / brand variants that require price/availability confirmation
     * when the catalog only carries a generic base rate.
     */
    private const SPECIFIC_MATERIAL_NOTES = [
        'nero assoluto' => [
            'label_id'  => 'Granit Nero Assoluto',
            'label_en'  => 'Nero Assoluto Granite',
            'reason_id' => 'Estimasi menggunakan tarif dasar granit yang tersedia. Ketersediaan dan selisih harga material Nero Assoluto akan dikonfirmasi saat konsultasi.',
            'reason_en' => 'This estimate uses the available base granite rate. The availability and price difference for Nero Assoluto granite will be confirmed during consultation.',
        ],
        'starwhite' => [
            'label_id'  => 'Granit Starwhite',
            'label_en'  => 'Starwhite Granite',
            'reason_id' => 'Estimasi menggunakan tarif dasar granit yang tersedia. Ketersediaan dan selisih harga Starwhite akan dikonfirmasi saat konsultasi.',
            'reason_en' => 'This estimate uses the available base granite rate. Availability and price difference for Starwhite granite will be confirmed during consultation.',
        ],
        'quadra' => [
            'label_id'  => 'Marmer Sintetis Quadra',
            'label_en'  => 'Quadra Synthetic Marble',
            'reason_id' => 'Ketersediaan motif dan selisih harga Quadra akan dikonfirmasi saat konsultasi.',
            'reason_en' => 'Pattern availability and price difference for Quadra will be confirmed during consultation.',
        ],
        'carrara' => [
            'label_id'  => 'Marmer Carrara',
            'label_en'  => 'Carrara Marble',
            'reason_id' => 'Ketersediaan dan selisih harga Marmer Carrara akan dikonfirmasi saat konsultasi.',
            'reason_en' => 'Availability and price difference for Carrara marble will be confirmed during consultation.',
        ],
    ];

    /**
     * Load active, non-deleted estimator catalog records from DB.
     *
     * @return array{services: Collection, grades: Collection, addons: Collection}
     */
    public function loadCatalog(): array
    {
        $services = Schema::hasTable('estimator_services') ? EstimatorService::active()->get() : collect();
        $grades   = Schema::hasTable('estimator_grades') ? EstimatorGrade::active()->get() : collect();
        $addons   = Schema::hasTable('estimator_addons') ? EstimatorAddon::active()->get() : collect();

        return compact('services', 'grades', 'addons');
    }

    /**
     * Validate and normalize untrusted AI intent + explicit form inputs into a
     * language-independent canonical structure with full bilingual (id/en) text.
     */
    public function validateAndNormalize(array $formInput, array $aiIntent, array $catalog, string $lang = 'id'): array
    {
        $services = $catalog['services'];
        $grades   = $catalog['grades'];
        $addons   = $catalog['addons'];
        $prompt   = (string) ($formInput['prompt'] ?? '');
        $lowerP   = mb_strtolower($prompt);

        $assumptionsId            = [];
        $assumptionsEn            = [];
        $clarificationQuestionsId = [];
        $clarificationQuestionsEn = [];
        $clarificationRequired    = false;
        $validationWarnings       = [];

        // 1. Resolve Service (strictly active, non-deleted; zero hardcoded IDs)
        $service = $this->resolveService($formInput, $aiIntent, $services, $lowerP, $validationWarnings);
        if (!$service) {
            return [
                'valid' => false,
                'error' => $lang === 'en'
                    ? 'No active estimator service is currently available. Please contact our team.'
                    : 'Belum ada layanan estimator aktif yang tersedia saat ini. Silakan hubungi tim kami.',
            ];
        }

        // 2. Resolve Grade (explicit form choice wins)
        $grade     = $this->resolveGrade($formInput, $aiIntent, $grades, $lowerP, $clarificationQuestionsId, $clarificationQuestionsEn);
        $gradeSlug = $grade ? $grade->slug : 'standard';

        // 3. Separate Room Type from Service Name!
        $style = trim((string) ($formInput['style'] ?? $aiIntent['style'] ?? ''));

        // 4. Resolve Dimensions & Unit-Safe Primary Volume (NEVER convert m² directly to m¹!)
        $isLinearService = $service->unit === 'm1';
        $isKitchenLike   = $isLinearService && (
            str_contains(mb_strtolower($service->slug), 'kitchen')
            || str_contains(mb_strtolower($service->name), 'kitchen')
            || str_contains(mb_strtolower($service->name), 'dapur')
        );

        $aiM       = is_array($aiIntent['measurements'] ?? null) ? $aiIntent['measurements'] : [];
        $roomArea  = $this->positiveFloat($formInput['room_area'] ?? null) ?? $this->positiveFloat($aiM['room_area'] ?? null) ?? $this->extractAreaFromPrompt($prompt);
        $shapeRaw  = strtoupper(trim((string) ($formInput['shape'] ?? $aiM['shape'] ?? $this->extractShapeFromPrompt($lowerP) ?? '')));
        $shape     = in_array($shapeRaw, ['I', 'L', 'U', 'CUSTOM'], true) ? $shapeRaw : null;
        $sideA     = $this->positiveFloat($formInput['side_a'] ?? null) ?? $this->positiveFloat($aiM['side_a'] ?? null);
        $sideB     = $this->positiveFloat($formInput['side_b'] ?? null) ?? $this->positiveFloat($aiM['side_b'] ?? null);
        $sideC     = $this->positiveFloat($formInput['side_c'] ?? null) ?? $this->positiveFloat($aiM['side_c'] ?? null);
        $customLen = $this->positiveFloat($formInput['custom_length'] ?? null) ?? $this->positiveFloat($aiM['custom_length'] ?? null);
        $islandLen = $this->positiveFloat($formInput['island_length'] ?? null) ?? $this->positiveFloat($aiM['island_length'] ?? null);
        $rectLen   = $this->positiveFloat($aiM['length'] ?? null);
        $rectWid   = $this->positiveFloat($aiM['width'] ?? null);

        // Dimension conflicts between explicit form and natural language prompt
        $promptDims = $this->extractPairDimensionsFromPrompt($prompt);
        $promptArea = $this->extractAreaFromPrompt($prompt);
        if ($this->positiveFloat($formInput['room_area'] ?? null) !== null && $promptArea !== null) {
            $formArea = (float) $this->positiveFloat($formInput['room_area']);
            if (abs($formArea - $promptArea) > 0.5) {
                $clarificationRequired      = true;
                $clarificationQuestionsId[] = "Form mengisi luas {$this->fmtNum($formArea)} m², sedangkan deskripsi menyebut {$this->fmtNum($promptArea)} m². Perhitungan memakai nilai form ({$this->fmtNum($formArea)} m²); mohon konfirmasi luas aktual.";
                $clarificationQuestionsEn[] = "The form specifies {$this->fmtNum($formArea)} m² while your description mentions {$this->fmtNum($promptArea)} m². Calculation uses the form value ({$this->fmtNum($formArea)} m²); please confirm the actual area.";
            }
        }

        if ($isKitchenLike && $sideA !== null && $sideB !== null && $promptDims !== null) {
            [$pL, $pW] = $promptDims;
            if ((abs($sideA - $pL) > 0.5 || abs($sideB - $pW) > 0.5) && (abs($sideA - $pW) > 0.5 || abs($sideB - $pL) > 0.5)) {
                $clarificationRequired      = true;
                $clarificationQuestionsId[] = "Panjang sisi pada form ({$this->fmtNum($sideA)}m + {$this->fmtNum($sideB)}m) berbeda dengan ukuran di deskripsi ({$this->fmtNum($pL)}m × {$this->fmtNum($pW)}m). Perhitungan memakai input sisi form; mohon verifikasi.";
                $clarificationQuestionsEn[] = "Form sides ({$this->fmtNum($sideA)}m + {$this->fmtNum($sideB)}m) differ from dimensions mentioned in text ({$this->fmtNum($pL)}m × {$this->fmtNum($pW)}m). Calculation uses the explicit form sides; please verify.";
            }
        }

        $primaryQty    = 0.0;
        $dimBasisId    = '';
        $dimBasisEn    = '';

        if ($isLinearService) {
            if ($shape === 'I' && $sideA !== null) {
                $primaryQty = $sideA;
                $dimBasisId = "Bentuk I: Sisi A {$this->fmtNum($sideA)} m¹";
                $dimBasisEn = "I-Shape: Side A {$this->fmtNum($sideA)} m¹";
            } elseif ($shape === 'L' && $sideA !== null && $sideB !== null) {
                $primaryQty    = $sideA + $sideB;
                $dimBasisId    = "Bentuk L: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} = {$this->fmtNum($primaryQty)} m¹" . ($roomArea ? " (luas ruang {$this->fmtNum($roomArea)} m²)" : '');
                $dimBasisEn    = "L-Shape: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} = {$this->fmtNum($primaryQty)} m¹" . ($roomArea ? " (room area {$this->fmtNum($roomArea)} m²)" : '');
                $assumptionsId[] = 'Panjang bentuk L menggunakan jumlah nominal (Sisi A + Sisi B) tanpa pengurangan overlap sudut karena belum ada aturan potongan standar perusahaan. Ukuran final dipastikan saat survei lokasi.';
                $assumptionsEn[] = 'L-shape length uses nominal sum (Side A + Side B) with no corner-overlap deduction because no standard deduction rule is configured. Final measurement will be confirmed during site survey.';
            } elseif ($shape === 'U' && $sideA !== null && $sideB !== null && $sideC !== null) {
                $primaryQty    = $sideA + $sideB + $sideC;
                $dimBasisId    = "Bentuk U: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} + {$this->fmtNum($sideC)} = {$this->fmtNum($primaryQty)} m¹" . ($roomArea ? " (luas ruang {$this->fmtNum($roomArea)} m²)" : '');
                $dimBasisEn    = "U-Shape: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} + {$this->fmtNum($sideC)} = {$this->fmtNum($primaryQty)} m¹" . ($roomArea ? " (room area {$this->fmtNum($roomArea)} m²)" : '');
                $assumptionsId[] = 'Panjang bentuk U menggunakan jumlah nominal (Sisi A + Sisi B + Sisi C) tanpa pengurangan overlap sudut. Ukuran final dipastikan saat survei lokasi.';
                $assumptionsEn[] = 'U-shape length uses nominal sum (Side A + Side B + Side C) with no corner-overlap deduction. Final measurement will be confirmed during site survey.';
            } elseif ($shape === 'CUSTOM' && $customLen !== null) {
                $primaryQty = $customLen;
                $dimBasisId = "Panjang custom: {$this->fmtNum($customLen)} m¹";
                $dimBasisEn = "Custom length: {$this->fmtNum($customLen)} m¹";
            } elseif ($sideA !== null && $sideB !== null && $sideC !== null) {
                $shape         = 'U';
                $primaryQty    = $sideA + $sideB + $sideC;
                $dimBasisId    = "Bentuk U: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} + {$this->fmtNum($sideC)} = {$this->fmtNum($primaryQty)} m¹";
                $dimBasisEn    = "U-Shape: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} + {$this->fmtNum($sideC)} = {$this->fmtNum($primaryQty)} m¹";
                $assumptionsId[] = 'Panjang bentuk U menggunakan jumlah nominal tanpa pengurangan overlap sudut.';
                $assumptionsEn[] = 'U-shape length uses nominal sum without corner-overlap deduction.';
            } elseif ($sideA !== null && $sideB !== null) {
                $shape         = 'L';
                $primaryQty    = $sideA + $sideB;
                $dimBasisId    = "Bentuk L: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} = {$this->fmtNum($primaryQty)} m¹";
                $dimBasisEn    = "L-Shape: {$this->fmtNum($sideA)} + {$this->fmtNum($sideB)} = {$this->fmtNum($primaryQty)} m¹";
                $assumptionsId[] = 'Panjang bentuk L menggunakan jumlah nominal (Sisi A + Sisi B) tanpa pengurangan overlap sudut.';
                $assumptionsEn[] = 'L-shape length uses nominal sum (Side A + Side B) without corner-overlap deduction.';
            } elseif ($customLen !== null) {
                $primaryQty = $customLen;
                $dimBasisId = "Panjang kabinet: {$this->fmtNum($customLen)} m¹";
                $dimBasisEn = "Cabinet length: {$this->fmtNum($customLen)} m¹";
            } elseif ($sideA !== null) {
                $primaryQty = $sideA;
                $dimBasisId = "Panjang Sisi A: {$this->fmtNum($sideA)} m¹";
                $dimBasisEn = "Side A length: {$this->fmtNum($sideA)} m¹";
                if (in_array($shape, ['L', 'U'], true)) {
                    $clarificationRequired      = true;
                    $clarificationQuestionsId[] = "Bentuk {$shape} memerlukan panjang Sisi B" . ($shape === 'U' ? ' dan Sisi C' : '') . ' agar total meter lari akurat.';
                    $clarificationQuestionsEn[] = "{$shape}-shape requires Side B" . ($shape === 'U' ? ' and Side C' : '') . ' length(s) to calculate total linear meters accurately.';
                }
            } else {
                $primaryQty                 = 0.0;
                $clarificationRequired      = true;
                $sNameId                    = EstimatorLocalizationService::serviceName($service, 'id');
                $sNameEn                    = EstimatorLocalizationService::serviceName($service, 'en');
                $dimBasisId                 = $roomArea !== null
                    ? "Luas ruangan {$this->fmtNum($roomArea)} m² (panjang kabinet m¹ belum diisi)"
                    : 'Panjang kabinet (m¹) belum diisi';
                $dimBasisEn                 = $roomArea !== null
                    ? "Room area {$this->fmtNum($roomArea)} m² (cabinet length m¹ required)"
                    : 'Cabinet length (m¹) not provided';
                $clarificationQuestionsId[] = "Layanan \"{$sNameId}\" dihitung per meter lari (m¹), bukan luas ruangan (m²). Mohon isi bentuk kabinet (I / L / U / Custom) dan panjang masing-masing sisi agar estimasi akurat.";
                $clarificationQuestionsEn[] = "Service \"{$sNameEn}\" is priced per linear meter (m¹), not room area (m²). Please enter the cabinet shape (I / L / U / Custom) and exact side length(s) for an accurate estimate.";
            }

            if ($islandLen !== null) {
                $assumptionsId[] = "Target panjang Kitchen Island dicatat: {$this->fmtNum($islandLen)} m. Tarif add-on resmi dihitung per unit tetap; penyesuaian ukuran final dikonfirmasi saat penyusunan BoQ.";
                $assumptionsEn[] = "Target Kitchen Island length noted: {$this->fmtNum($islandLen)} m. Official add-on rate applies per fixed island unit; final dimension pricing will be confirmed during BoQ preparation.";
            }
        } else {
            if ($this->positiveFloat($formInput['room_area'] ?? null) !== null) {
                $primaryQty = (float) $this->positiveFloat($formInput['room_area']);
                $dimBasisId = $promptDims !== null
                    ? "{$this->fmtNum($promptDims[0])} × {$this->fmtNum($promptDims[1])} m = {$this->fmtNum($primaryQty)} m²"
                    : "{$this->fmtNum($primaryQty)} m²";
                $dimBasisEn = $dimBasisId;
            } elseif ($rectLen !== null && $rectWid !== null) {
                $primaryQty = round($rectLen * $rectWid, 2);
                $dimBasisId = "{$this->fmtNum($rectLen)} × {$this->fmtNum($rectWid)} m = {$this->fmtNum($primaryQty)} m²";
                $dimBasisEn = $dimBasisId;
            } elseif ($roomArea !== null) {
                $primaryQty = $roomArea;
                $dimBasisId = "{$this->fmtNum($primaryQty)} m²";
                $dimBasisEn = $dimBasisId;
            } elseif ($promptDims !== null) {
                $primaryQty = round($promptDims[0] * $promptDims[1], 2);
                $dimBasisId = "{$this->fmtNum($promptDims[0])} × {$this->fmtNum($promptDims[1])} m = {$this->fmtNum($primaryQty)} m²";
                $dimBasisEn = $dimBasisId;
            } else {
                $primaryQty                 = 0.0;
                $clarificationRequired      = true;
                $sNameId                    = EstimatorLocalizationService::serviceName($service, 'id');
                $sNameEn                    = EstimatorLocalizationService::serviceName($service, 'en');
                $dimBasisId                 = 'Luas area (m²) belum diisi';
                $dimBasisEn                 = 'Area (m²) not provided';
                $clarificationQuestionsId[] = "Mohon sebutkan luas ruangan (m²) atau dimensi (panjang × lebar) untuk layanan \"{$sNameId}\".";
                $clarificationQuestionsEn[] = "Please specify the room area (m²) or dimensions (length × width) for \"{$sNameEn}\".";
            }
        }

        // 5. Design & Supervision Fee Flag
        $includeDesignFee = array_key_exists('include_design_fee', $formInput) && $formInput['include_design_fee'] !== null
            ? filter_var($formInput['include_design_fee'], FILTER_VALIDATE_BOOLEAN)
            : (bool) $service->design_fee_default_active;

        // 6. Allowed Add-ons strictly scoped to active service OR global (NULL)
        $allowedAddons = $addons->filter(function (EstimatorAddon $addon) use ($service) {
            return $addon->estimator_service_id === null
                || (int) $addon->estimator_service_id === (int) $service->id;
        })->values();

        // Explicit Top Table exclusion ("tanpa top table", "sudah ada meja cor")
        $excludeTopTable = (bool) preg_match('/(tanpa top table|sudah ada meja cor|meja cor dapur|without top table|already have countertop|exclude top table)/iu', $lowerP);
        if ($excludeTopTable && $isKitchenLike) {
            $assumptionsId[] = 'Add-on Top Table dikecualikan sesuai catatan Anda (sudah ada meja cor / tanpa top table).';
            $assumptionsEn[] = 'Top Table add-on is excluded based on your note (existing concrete slab / without countertop).';
        }

        // 7. Determine Included Concepts & Upgrade-Only Concepts strictly from active DB specs
        $includedConcepts = $this->detectIncludedConceptsFromService($service, $gradeSlug);

        // 8. Validate & Classify Requirements (Backend-owned, language-independent!)
        $rawRequirements = is_array($aiIntent['requirements'] ?? null) ? $aiIntent['requirements'] : [];
        $unmatchedFromAi = is_array($aiIntent['unmatched_requirements'] ?? null) ? $aiIntent['unmatched_requirements'] : [];
        $addonVolumes    = is_array($formInput['addon_volumes'] ?? null) ? $formInput['addon_volumes'] : [];

        $classified = $this->classifyRequirements(
            $rawRequirements,
            $unmatchedFromAi,
            $lowerP,
            $service,
            $gradeSlug,
            $allowedAddons,
            $addons,
            $includedConcepts,
            $primaryQty,
            $addonVolumes,
            $excludeTopTable,
            $validationWarnings,
            $assumptionsId,
            $assumptionsEn
        );

        // Check specific material variants (e.g., Nero Assoluto)
        $hasTopTableAddon = collect($classified['additional_items'])->contains(fn($i) => ($i['concept'] ?? null) === 'top_table');
        if ($isKitchenLike && !$excludeTopTable && $hasTopTableAddon) {
            $assumptionsId[] = 'Top Table dihitung menggunakan tarif add-on granit standar yang tersedia (dapat dikecualikan jika sudah memiliki meja cor dapur di lokasi).';
            $assumptionsEn[] = 'Countertop is calculated using the available base granite add-on rate (can be excluded if you already have an existing concrete slab on site).';
        }

        foreach (self::SPECIFIC_MATERIAL_NOTES as $needle => $meta) {
            if (str_contains($lowerP, $needle)) {
                $already = collect($classified['confirmation_items'])->contains(
                    fn($i) => str_contains(mb_strtolower($i['name_id'] ?? ''), $needle) || str_contains(mb_strtolower($i['name_en'] ?? ''), $needle)
                );
                if (!$already) {
                    $classified['confirmation_items'][] = [
                        'name_id'        => $meta['label_id'],
                        'name_en'        => $meta['label_en'],
                        'concept'        => 'material_' . str_replace(' ', '_', $needle),
                        'classification' => 'NEED_CONFIRMATION',
                        'reason_id'      => $meta['reason_id'],
                        'reason_en'      => $meta['reason_en'],
                    ];
                }
            }
        }

        // Merge AI assumptions, recommendations & clarifications — ALWAYS reconciled against final backend classifications!
        $statusMap = $this->buildConceptStatusMap($classified);

        $aiAssumpId = $aiIntent['assumptions_i18n']['id'] ?? ($lang === 'id' ? ($aiIntent['assumptions'] ?? []) : []);
        $aiAssumpEn = $aiIntent['assumptions_i18n']['en'] ?? ($lang === 'en' ? ($aiIntent['assumptions'] ?? []) : []);
        foreach ((array) $aiAssumpId as $t) {
            $c = EstimatorLocalizationService::sanitizeCustomerText((string) $t, 'id');
            if ($c === '' || $this->isRedundantClassificationEcho($c) || $this->hasConflictingStatusClaim($c, $statusMap)) {
                continue;
            }
            if (!in_array($c, $assumptionsId, true)) {
                $assumptionsId[] = $c;
            }
        }
        foreach ((array) $aiAssumpEn as $t) {
            $c = EstimatorLocalizationService::sanitizeCustomerText((string) $t, 'en');
            if ($c === '' || $this->isRedundantClassificationEcho($c) || $this->hasConflictingStatusClaim($c, $statusMap)) {
                continue;
            }
            if (!in_array($c, $assumptionsEn, true)) {
                $assumptionsEn[] = $c;
            }
        }

        // Append authoritative backend-generated status summary lines (single source of truth!)
        $this->appendAuthoritativeStatusAssumptions($classified, $assumptionsId, $assumptionsEn);

        $aiRecId = $aiIntent['recommendations_i18n']['id'] ?? ($lang === 'id' ? ($aiIntent['recommendations'] ?? []) : []);
        $aiRecEn = $aiIntent['recommendations_i18n']['en'] ?? ($lang === 'en' ? ($aiIntent['recommendations'] ?? []) : []);
        $recommendationsId = array_values(array_filter(
            EstimatorLocalizationService::normalizeRecommendationList((array) $aiRecId, 'id'),
            fn(string $line) => !$this->hasConflictingStatusClaim($line, $statusMap)
        ));
        $recommendationsEn = array_values(array_filter(
            EstimatorLocalizationService::normalizeRecommendationList((array) $aiRecEn, 'en'),
            fn(string $line) => !$this->hasConflictingStatusClaim($line, $statusMap)
        ));

        // Guarantee safe fallback bullets if one locale came back empty
        if (empty($recommendationsId)) {
            $sDescId = EstimatorLocalizationService::serviceDescription($service, 'id');
            $gNameId = EstimatorLocalizationService::gradeName($grade, $gradeSlug, 'id');
            $recommendationsId = EstimatorLocalizationService::normalizeRecommendationList([
                "Cakupan paket {$sDescId} (Kelas {$gNameId}).",
                'Estimasi waktu fabrikasi workshop berkisar 3–4 minggu setelah persetujuan desain dan survei lokasi gratis.',
            ], 'id');
        }
        if (empty($recommendationsEn)) {
            $sDescEn = EstimatorLocalizationService::serviceDescription($service, 'en');
            $gNameEn = EstimatorLocalizationService::gradeName($grade, $gradeSlug, 'en');
            $recommendationsEn = EstimatorLocalizationService::normalizeRecommendationList([
                "Package scope ({$gNameEn} Grade): {$sDescEn}",
                'Estimated workshop fabrication timeline is 3–4 weeks after design approval and free site survey.',
            ], 'en');
        }

        if (!empty($aiIntent['clarification_required'])) {
            $aiQId = $aiIntent['clarification_questions_i18n']['id'] ?? ($lang === 'id' ? ($aiIntent['clarification_questions'] ?? []) : []);
            $aiQEn = $aiIntent['clarification_questions_i18n']['en'] ?? ($lang === 'en' ? ($aiIntent['clarification_questions'] ?? []) : []);
            foreach ((array) $aiQId as $q) {
                $qc = EstimatorLocalizationService::sanitizeCustomerText((string) $q, 'id');
                if ($qc !== '' && !$this->hasConflictingStatusClaim($qc, $statusMap) && !in_array($qc, $clarificationQuestionsId, true)) {
                    $clarificationRequired = true;
                    $clarificationQuestionsId[] = $qc;
                }
            }
            foreach ((array) $aiQEn as $q) {
                $qc = EstimatorLocalizationService::sanitizeCustomerText((string) $q, 'en');
                if ($qc !== '' && !$this->hasConflictingStatusClaim($qc, $statusMap) && !in_array($qc, $clarificationQuestionsEn, true)) {
                    $clarificationRequired = true;
                    $clarificationQuestionsEn[] = $qc;
                }
            }
        }

        $isPartial = !empty($classified['unavailable_items'])
            || !empty($classified['confirmation_items'])
            || !empty($classified['upgrade_items'])
            || $clarificationRequired;

        return [
            'valid'                        => true,
            'lang'                         => $lang,
            'service'                      => $service,
            'grade_slug'                   => $gradeSlug,
            'grade_model'                  => $grade,
            'room_type_id'                 => EstimatorLocalizationService::roomTypeForService($service, 'id'),
            'room_type_en'                 => EstimatorLocalizationService::roomTypeForService($service, 'en'),
            'style'                        => $style,
            'include_design_fee'           => $includeDesignFee,
            'measurements'                 => [
                'unit'          => $service->unit,
                'unit_label'    => $service->unitLabel(),
                'room_area'     => $roomArea,
                'shape'         => $shape,
                'side_a'        => $sideA,
                'side_b'        => $sideB,
                'side_c'        => $sideC,
                'custom_length' => $customLen,
                'island_length' => $islandLen,
                'primary_qty'   => $primaryQty,
                'basis_text_id' => $dimBasisId,
                'basis_text_en' => $dimBasisEn,
            ],
            'included_items'               => $classified['included_items'],
            'additional_items'             => $classified['additional_items'],
            'upgrade_items'                => $classified['upgrade_items'],
            'unavailable_items'            => $classified['unavailable_items'],
            'confirmation_items'           => $classified['confirmation_items'],
            'assumptions_id'               => array_values(array_unique($assumptionsId)),
            'assumptions_en'               => array_values(array_unique($assumptionsEn)),
            'recommendations_id'           => $recommendationsId,
            'recommendations_en'           => $recommendationsEn,
            'clarification_required'       => $clarificationRequired,
            'clarification_questions_id'   => array_values(array_unique($clarificationQuestionsId)),
            'clarification_questions_en'   => array_values(array_unique($clarificationQuestionsEn)),
            'validation_warnings'          => $validationWarnings,
            'is_partial'                   => $isPartial,
        ];
    }

    private function resolveService(array $formInput, array $aiIntent, Collection $services, string $lowerP, array &$warnings): ?EstimatorService
    {
        if ($services->isEmpty()) {
            return null;
        }
        if (!empty($formInput['service_id']) && is_numeric($formInput['service_id'])) {
            $found = $services->firstWhere('id', (int) $formInput['service_id']);
            if ($found) {
                return $found;
            }
            $warnings[] = 'Invalid or inactive form service_id rejected.';
        }
        $roomType = mb_strtolower(trim((string) ($formInput['room_type'] ?? '')));
        if ($roomType !== '') {
            $matched = $this->matchServiceByText($roomType, $services);
            if ($matched) {
                return $matched;
            }
        }
        if (!empty($aiIntent['service_id']) && is_numeric($aiIntent['service_id'])) {
            $found = $services->firstWhere('id', (int) $aiIntent['service_id']);
            if ($found) {
                return $found;
            }
            $warnings[] = 'AI returned invalid/inactive service_id; ignored.';
        }
        $matched = $this->matchServiceByText($lowerP, $services);
        return $matched ?: $services->first();
    }

    private function matchServiceByText(string $text, Collection $services): ?EstimatorService
    {
        if ($text === '') {
            return null;
        }
        foreach ($services as $svc) {
            $nameL = mb_strtolower($svc->name);
            $slugL = mb_strtolower($svc->slug);
            if (str_contains($text, $nameL) || ($slugL !== '' && str_contains($text, str_replace('_', ' ', $slugL)))) {
                return $svc;
            }
        }
        $keywordGroups = [
            'kitchen' => ['kitchen', 'dapur', 'pantry', 'kabinet dapur'],
            'bedroom' => ['bedroom', 'kamar tidur', 'master bed', 'kamar utama', 'kamar'],
            'living'  => ['living', 'ruang keluarga', 'ruang tamu', 'entertainment'],
            'fnb'     => ['f&b', 'cafe', 'kafe', 'resto', 'restoran', 'coffee', 'kopi'],
            'office'  => ['office', 'kantor', 'workspace', 'co-working', 'coworking', 'meeting room'],
            'full'    => ['full interior', 'full house', 'apartemen', 'apartment', 'studio', 'rumah'],
        ];
        foreach ($keywordGroups as $group => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($text, $kw)) {
                    $found = $services->first(function (EstimatorService $svc) use ($group) {
                        $hay = mb_strtolower($svc->slug . ' ' . $svc->name);
                        return str_contains($hay, $group)
                            || ($group === 'full' && (str_contains($hay, 'rumah') || str_contains($hay, 'apartemen')));
                    });
                    if ($found) {
                        return $found;
                    }
                }
            }
        }
        return null;
    }

    private function resolveGrade(array $formInput, array $aiIntent, Collection $grades, string $lowerP, array &$qId, array &$qEn): ?EstimatorGrade
    {
        $formGrade   = $this->normalizeGradeSlug(mb_strtolower(trim((string) ($formInput['grade'] ?? ''))), $grades);
        $aiGrade     = $this->normalizeGradeSlug(mb_strtolower(trim((string) ($aiIntent['grade'] ?? ''))), $grades);
        $promptGrade = $this->detectGradeInText($lowerP);

        if ($formGrade && $promptGrade && $formGrade !== $promptGrade) {
            $gFormId = EstimatorLocalizationService::gradeName(null, $formGrade, 'id');
            $gFormEn = EstimatorLocalizationService::gradeName(null, $formGrade, 'en');
            $gPrId   = EstimatorLocalizationService::gradeName(null, $promptGrade, 'id');
            $gPrEn   = EstimatorLocalizationService::gradeName(null, $promptGrade, 'en');
            $qId[] = "Form memilih kelas \"{$gFormId}\", sedangkan deskripsi menyebut \"{$gPrId}\". Perhitungan memakai kelas yang dipilih ({$gFormId}).";
            $qEn[] = "The form selects \"{$gFormEn}\" grade while your description mentions \"{$gPrEn}\". Calculation uses the selected grade ({$gFormEn}).";
        }

        $chosen = $formGrade ?: ($aiGrade ?: ($promptGrade ?: 'standard'));
        return $grades->firstWhere('slug', $chosen) ?? $grades->firstWhere('slug', 'standard') ?? $grades->first();
    }

    private function normalizeGradeSlug(string $raw, Collection $grades): ?string
    {
        if ($raw === '') {
            return null;
        }
        foreach ($grades as $g) {
            if ($raw === mb_strtolower($g->slug) || str_contains($raw, mb_strtolower($g->slug)) || str_contains($raw, mb_strtolower($g->name))) {
                return $g->slug;
            }
        }
        if (str_contains($raw, 'standar') || str_contains($raw, 'standard')) return 'standard';
        if (str_contains($raw, 'eco') || str_contains($raw, 'ekonomis')) return 'eco';
        if (str_contains($raw, 'premium') || str_contains($raw, 'luxury')) return 'premium';
        return null;
    }

    private function detectGradeInText(string $lower): ?string
    {
        if (preg_match('/\b(grade\s+eco|kelas\s+eco|eco|ekonomis)\b/iu', $lower)) return 'eco';
        if (preg_match('/\b(grade\s+premium|kelas\s+premium|premium|luxury)\b/iu', $lower)) return 'premium';
        if (preg_match('/\b(grade\s+standar|grade\s+standard|kelas\s+standar|standar|standard)\b/iu', $lower)) return 'standard';
        return null;
    }

    private function detectIncludedConceptsFromService(EstimatorService $service, string $gradeSlug): array
    {
        $scopeText = mb_strtolower($service->description . ' ' . $service->specsForGrade($gradeSlug));
        $included  = [];
        $isKitchen = str_contains(mb_strtolower($service->slug . ' ' . $service->name), 'kitchen');
        if ($isKitchen) {
            $included[] = 'kitchen_cabinet';
        }

        foreach (self::TERM_SYNONYMS as $concept => $terms) {
            if ($isKitchen && $concept === 'top_table') continue;
            if ($concept === 'wall_slat' && !str_contains($scopeText, 'kisi-kisi') && !str_contains($scopeText, 'wood slat')) continue;
            if ($concept === 'led' && str_contains($scopeText, 'sensor led pintu') && !str_contains($scopeText, 'ambient led')) continue;

            foreach ($terms as $term) {
                if (str_contains($scopeText, $term)) {
                    $included[] = $concept;
                    break;
                }
            }
        }

        if (str_contains($scopeText, 'sensor led pintu')) {
            $included[] = 'wardrobe_sensor_led';
        }

        return array_values(array_unique($included));
    }

    private function classifyRequirements(
        array $rawRequirements,
        array $unmatchedFromAi,
        string $lowerP,
        EstimatorService $service,
        string $gradeSlug,
        Collection $allowedAddons,
        Collection $allAddons,
        array $includedConcepts,
        float $primaryQty,
        array $addonVolumes,
        bool $excludeTopTable,
        array &$validationWarnings,
        array &$assumptionsId,
        array &$assumptionsEn
    ): array {
        $includedItems     = [];
        $additionalItems   = [];
        $upgradeItems      = [];
        $unavailableItems  = [];
        $confirmationItems = [];

        $seenConcepts   = [];
        $addedAddonIds  = [];
        $isBedroom      = str_contains(mb_strtolower($service->slug . ' ' . $service->name), 'bedroom');
        $isKitchen      = str_contains(mb_strtolower($service->slug . ' ' . $service->name), 'kitchen');
        $svcNameId      = EstimatorLocalizationService::serviceName($service, 'id');
        $svcNameEn      = EstimatorLocalizationService::serviceName($service, 'en');

        /**
         * Canonical backend-enforced classification rule (100% language-independent!).
         * Guarantees identical classification whether website is in ID or EN mode.
         */
        $resolveAllowedAddon = function (?int $addonId, string $conceptOrName) use ($allowedAddons, $allAddons, &$validationWarnings): ?EstimatorAddon {
            if ($addonId !== null) {
                $ok = $allowedAddons->firstWhere('id', $addonId);
                if ($ok) return $ok;
                $foreign = $allAddons->firstWhere('id', $addonId);
                $validationWarnings[] = $foreign
                    ? "Rejected foreign addon_id={$addonId} for current service."
                    : "Rejected invalid/inactive addon_id={$addonId}.";
            }

            $nameL = str_replace('_', ' ', mb_strtolower($conceptOrName));
            foreach ($allowedAddons as $addon) {
                $aNameL = mb_strtolower($addon->name);
                if ($nameL !== '' && (str_contains($nameL, $aNameL) || str_contains($aNameL, $nameL))) {
                    return $addon;
                }
                foreach (array_keys(self::TERM_SYNONYMS) as $c) {
                    if ($this->matchesConcept($nameL, $c) && $this->matchesConcept($aNameL, $c)) {
                        return $addon;
                    }
                }
            }
            return null;
        };

        $recordConcept = function (string $concept, string $rawName, ?int $aiAddonId, ?float $qty, bool $isSecondUnit) use (
            &$includedItems, &$additionalItems, &$upgradeItems, &$unavailableItems, &$confirmationItems,
            &$seenConcepts, &$addedAddonIds, &$assumptionsId, &$assumptionsEn,
            $service, $gradeSlug, $includedConcepts, $isBedroom, $isKitchen, $svcNameId, $svcNameEn,
            $primaryQty, $addonVolumes, $excludeTopTable, $resolveAllowedAddon
        ) {
            if ($excludeTopTable && $concept === 'top_table') {
                return;
            }

            $labelId = EstimatorLocalizationService::conceptLabel($concept, $rawName, 'id');
            $labelEn = EstimatorLocalizationService::conceptLabel($concept, $rawName, 'en');

            // 1. Explicit second/extra unit of an included package item (e.g. "wardrobe kedua")
            if (in_array($concept, $includedConcepts, true) && $isSecondUnit) {
                if (!isset($seenConcepts['inc_' . $concept])) {
                    $seenConcepts['inc_' . $concept] = true;
                    $includedItems[] = [
                        'concept'        => $concept,
                        'name_id'        => $labelId,
                        'name_en'        => $labelEn,
                        'classification' => 'INCLUDED',
                        'reason_id'      => "Unit utama sudah termasuk dalam paket {$svcNameId} (tidak ditagih ulang).",
                        'reason_en'      => "Primary unit is already included in the {$svcNameEn} package (not billed separately).",
                    ];
                }
                if (!isset($seenConcepts['conf_extra_' . $concept])) {
                    $seenConcepts['conf_extra_' . $concept] = true;
                    $confirmationItems[] = [
                        'concept'        => $concept,
                        'name_id'        => "{$labelId} Tambahan",
                        'name_en'        => "Additional {$labelEn}",
                        'classification' => 'NEED_CONFIRMATION',
                        'reason_id'      => 'Unit tambahan diminta di luar cakupan paket utama. Harga akan dikonfirmasi setelah konsultasi atau survei lokasi.',
                        'reason_en'      => 'Additional unit requested beyond standard package scope. Price will be confirmed after consultation or site survey.',
                    ];
                }
                return;
            }

            // 2. DB-driven INCLUDED check (adapts automatically if admin updates package specs!)
            if (in_array($concept, $includedConcepts, true)) {
                if (isset($seenConcepts['inc_' . $concept])) return;
                $seenConcepts['inc_' . $concept] = true;
                $includedItems[] = [
                    'concept'        => $concept,
                    'name_id'        => $labelId,
                    'name_en'        => $labelEn,
                    'classification' => 'INCLUDED',
                    'reason_id'      => "Sudah termasuk dalam paket {$svcNameId} (tidak ditagih ulang).",
                    'reason_en'      => "Already included in the {$svcNameEn} package (not billed separately).",
                ];
                return;
            }

            // 3. DB-driven ADD-ON check (adapts automatically if admin adds new priced add-ons!)
            $addon = $resolveAllowedAddon($aiAddonId, $concept);
            if (!$addon) {
                $addon = $resolveAllowedAddon(null, $rawName);
            }
            if ($addon) {
                if (in_array($addon->id, $addedAddonIds, true)) return;
                $overrideQty = $this->positiveFloat($addonVolumes[$addon->id] ?? null);
                $finalQty    = $this->resolveAddonQuantity($addon, $overrideQty ?? $qty, $primaryQty, $service->unitLabel(), $assumptionsId, $assumptionsEn);
                $addedAddonIds[] = $addon->id;
                $additionalItems[] = [
                    'addon_id'       => $addon->id,
                    'concept'        => $concept,
                    'name_id'        => EstimatorLocalizationService::addonName($addon, 'id'),
                    'name_en'        => EstimatorLocalizationService::addonName($addon, 'en'),
                    'requested_id'   => $labelId,
                    'requested_en'   => $labelEn,
                    'classification' => 'ADDITIONAL',
                    'unit_type'      => $addon->unit_type,
                    'quantity'       => $finalQty,
                    'unit_label_id'  => $addon->unit_type === 'per_unit' ? $service->unitLabel() : 'paket',
                    'unit_label_en'  => $addon->unit_type === 'per_unit' ? $service->unitLabel() : 'package',
                    'unit_price'     => (int) round((float) $addon->price),
                ];
                return;
            }

            // Double safety belt: never emit a concept as UPGRADE/UNAVAILABLE if already billed as an add-on
            if (collect($additionalItems)->contains(fn($i) => ($i['concept'] ?? null) === $concept)) {
                return;
            }

            // 4. Fallback UPGRADE only when NOT in active DB included specs AND NOT in active DB add-ons
            if ($isBedroom && $concept === 'sliding_mirror_door' && $gradeSlug !== 'premium') {
                if (isset($seenConcepts['upgrade_' . $concept])) return;
                $seenConcepts['upgrade_' . $concept] = true;
                $upgradeItems[] = [
                    'concept'        => $concept,
                    'name_id'        => $labelId,
                    'name_en'        => $labelEn,
                    'classification' => 'UPGRADE',
                    'reason_id'      => 'Pintu geser cermin merupakan peningkatan spesifikasi di atas wardrobe standar; selisih harga akan dikonfirmasi saat konsultasi.',
                    'reason_en'      => 'Sliding mirror door is a specification upgrade above the standard wardrobe; price difference will be confirmed during consultation.',
                ];
                return;
            }

            if ($isBedroom && $concept === 'wall_slat' && $gradeSlug !== 'premium') {
                if (isset($seenConcepts['upgrade_' . $concept])) return;
                $seenConcepts['upgrade_' . $concept] = true;
                $upgradeItems[] = [
                    'concept'        => $concept,
                    'name_id'        => $labelId,
                    'name_en'        => $labelEn,
                    'classification' => 'UPGRADE',
                    'reason_id'      => 'Panel kisi-kisi kayu dekoratif belum termasuk dalam spesifikasi kelas ini; selisih biaya akan dikonfirmasi saat konsultasi.',
                    'reason_en'      => 'Decorative wood slat wall panels are not included in this grade specification; upgrade cost will be confirmed during consultation.',
                ];
                return;
            }

            // 5. Unmatched (no DB scope & no DB add-on price) -> UNAVAILABLE (never fabricate a price!)
            if (isset($seenConcepts['unavail_' . $concept])) return;
            $seenConcepts['unavail_' . $concept] = true;
            $unavailableItems[] = [
                'concept'        => $concept,
                'name_id'        => $labelId,
                'name_en'        => $labelEn,
                'classification' => 'UNAVAILABLE',
                'reason_id'      => 'Harga akan dikonfirmasi setelah konsultasi atau survei lokasi.',
                'reason_en'      => 'Price will be confirmed following consultation or site survey.',
            ];
        };

        // Pass 1: Process AI-extracted requirements (never trusting AI prices or classifications for known concepts!)
        foreach ($rawRequirements as $req) {
            if (!is_array($req)) continue;
            $rawName = EstimatorLocalizationService::sanitizeCustomerText((string) ($req['name'] ?? ''), 'id');
            if ($rawName === '') continue;

            $rawQty = $req['quantity'] ?? null;
            if ($rawQty !== null && is_numeric($rawQty) && (float) $rawQty <= 0) {
                $validationWarnings[] = "Rejected non-positive quantity for requirement.";
                $rawQty = null;
            }
            $qty = ($rawQty !== null && is_numeric($rawQty)) ? min((float) $rawQty, 10000.0) : null;

            $aiAddonId    = isset($req['addon_id']) && is_numeric($req['addon_id']) ? (int) $req['addon_id'] : null;
            $concept      = $this->detectConcept($rawName);
            $isSecondUnit = !empty($req['is_additional_unit']) || $this->isExplicitExtraUnit($rawName) || $this->isExplicitExtraUnitInPrompt($lowerP, $concept);

            // Prevent wardrobe sensor LED from accidentally triggering paid Ambient LED addon
            if ($concept === 'led' && str_contains(mb_strtolower($rawName), 'sensor')) {
                continue;
            }

            if ($concept !== null) {
                $recordConcept($concept, $rawName, $aiAddonId, $qty, $isSecondUnit);
                continue;
            }

            // Unknown concept outside known dictionary -> check allowed add-on directly, else UNAVAILABLE
            $addon = $resolveAllowedAddon($aiAddonId, $rawName);
            if ($addon && !in_array($addon->id, $addedAddonIds, true)) {
                $overrideQty = $this->positiveFloat($addonVolumes[$addon->id] ?? null);
                $finalQty    = $this->resolveAddonQuantity($addon, $overrideQty ?? $qty, $primaryQty, $service->unitLabel(), $assumptionsId, $assumptionsEn);
                $addedAddonIds[] = $addon->id;
                $additionalItems[] = [
                    'addon_id'       => $addon->id,
                    'concept'        => null,
                    'name_id'        => EstimatorLocalizationService::addonName($addon, 'id'),
                    'name_en'        => EstimatorLocalizationService::addonName($addon, 'en'),
                    'requested_id'   => $rawName,
                    'requested_en'   => EstimatorLocalizationService::sanitizeCustomerText($rawName, 'en'),
                    'classification' => 'ADDITIONAL',
                    'unit_type'      => $addon->unit_type,
                    'quantity'       => $finalQty,
                    'unit_label_id'  => $addon->unit_type === 'per_unit' ? $service->unitLabel() : 'paket',
                    'unit_label_en'  => $addon->unit_type === 'per_unit' ? $service->unitLabel() : 'package',
                    'unit_price'     => (int) round((float) $addon->price),
                ];
            } else {
                $key = mb_strtolower($rawName);
                if (!isset($seenConcepts['raw_' . $key])) {
                    $seenConcepts['raw_' . $key] = true;
                    $unavailableItems[] = [
                        'concept'        => null,
                        'name_id'        => $rawName,
                        'name_en'        => EstimatorLocalizationService::sanitizeCustomerText($rawName, 'en'),
                        'classification' => 'UNAVAILABLE',
                        'reason_id'      => 'Harga akan dikonfirmasi setelah konsultasi atau survei lokasi.',
                        'reason_en'      => 'Price will be confirmed following consultation or site survey.',
                    ];
                }
            }
        }

        // Pass 2: Deterministic prompt scan safety net (ensures completeness & zero silent drops!)
        $promptScanConcepts = [
            'wardrobe', 'sliding_mirror_door', 'bed_frame', 'headboard',
            'kitchen_cabinet', 'top_table', 'backsplash', 'island',
            'led', 'ceiling', 'flooring', 'nightstand', 'vanity',
            'dish_rack', 'sink', 'wall_slat',
        ];
        foreach ($promptScanConcepts as $concept) {
            if (!$this->matchesConcept($lowerP, $concept)) {
                continue;
            }
            // Don't double-match "headboard" alone if prompt is Kitchen Set or Living Room without bedroom context
            $isSecondInPrompt = $this->isExplicitExtraUnitInPrompt($lowerP, $concept);
            $recordConcept($concept, str_replace('_', ' ', $concept), null, null, $isSecondInPrompt);
        }

        // Pass 3: Ensure any explicit unmatched_requirements from AI are traceable
        foreach ($unmatchedFromAi as $um) {
            $umName = is_array($um) ? trim((string) ($um['name'] ?? '')) : trim((string) $um);
            $umName = EstimatorLocalizationService::sanitizeCustomerText($umName, 'id');
            if ($umName === '') continue;
            $umConcept = $this->detectConcept($umName);
            if ($umConcept !== null) {
                $recordConcept($umConcept, $umName, null, null, false);
                continue;
            }
            $already = collect(array_merge($includedItems, $additionalItems, $upgradeItems, $unavailableItems, $confirmationItems))
                ->contains(fn($i) => str_contains(mb_strtolower($i['name_id'] ?? ''), mb_strtolower($umName)));
            if (!$already) {
                $unavailableItems[] = [
                    'concept'        => null,
                    'name_id'        => $umName,
                    'name_en'        => EstimatorLocalizationService::sanitizeCustomerText($umName, 'en'),
                    'classification' => 'UNAVAILABLE',
                    'reason_id'      => 'Harga akan dikonfirmasi setelah konsultasi atau survei lokasi.',
                    'reason_en'      => 'Price will be confirmed following consultation or site survey.',
                ];
            }
        }

        // Pass 4: Explicit addon_volumes overrides from UI
        foreach ($addonVolumes as $addonId => $vol) {
            if (!is_numeric($addonId)) continue;
            $id  = (int) $addonId;
            $qty = $this->positiveFloat($vol);
            if ($qty === null || in_array($id, $addedAddonIds, true)) continue;
            $addon = $allowedAddons->firstWhere('id', $id);
            if ($addon) {
                $addedAddonIds[] = $addon->id;
                $additionalItems[] = [
                    'addon_id'       => $addon->id,
                    'concept'        => null,
                    'name_id'        => EstimatorLocalizationService::addonName($addon, 'id'),
                    'name_en'        => EstimatorLocalizationService::addonName($addon, 'en'),
                    'requested_id'   => EstimatorLocalizationService::addonName($addon, 'id'),
                    'requested_en'   => EstimatorLocalizationService::addonName($addon, 'en'),
                    'classification' => 'ADDITIONAL',
                    'unit_type'      => $addon->unit_type,
                    'quantity'       => $qty,
                    'unit_label_id'  => $addon->unit_type === 'per_unit' ? $service->unitLabel() : 'paket',
                    'unit_label_en'  => $addon->unit_type === 'per_unit' ? $service->unitLabel() : 'package',
                    'unit_price'     => (int) round((float) $addon->price),
                ];
            }
        }

        return [
            'included_items'     => $includedItems,
            'additional_items'   => $additionalItems,
            'upgrade_items'      => $upgradeItems,
            'unavailable_items'  => $unavailableItems,
            'confirmation_items' => $confirmationItems,
        ];
    }

    private function resolveAddonQuantity(
        EstimatorAddon $addon,
        ?float $explicitQty,
        float $primaryQty,
        string $unitLabel,
        array &$assumptionsId,
        array &$assumptionsEn
    ): float {
        if ($addon->unit_type === 'fixed') {
            return $explicitQty !== null && $explicitQty >= 1 ? round($explicitQty, 2) : 1.0;
        }
        if ($explicitQty !== null && $explicitQty > 0) {
            return round($explicitQty, 2);
        }
        if ($primaryQty > 0) {
            $nameId = EstimatorLocalizationService::addonName($addon, 'id');
            $nameEn = EstimatorLocalizationService::addonName($addon, 'en');
            $assumptionsId[] = "Add-on \"{$nameId}\" mengasumsikan volume sama dengan paket utama ({$this->fmtNum($primaryQty)} {$unitLabel}) karena ukuran terpisah belum disebutkan.";
            $assumptionsEn[] = "Add-on \"{$nameEn}\" assumes the same volume as the main package ({$this->fmtNum($primaryQty)} {$unitLabel}) because no separate dimension was specified.";
            return round($primaryQty, 2);
        }
        return 0.0;
    }

    public function detectConcept(string $text): ?string
    {
        $lower = mb_strtolower($text);
        // Check more specific concepts first (sliding_mirror_door before wardrobe!)
        $order = [
            'sliding_mirror_door', 'wardrobe', 'headboard', 'bed_frame',
            'kitchen_cabinet', 'top_table', 'backsplash', 'island',
            'led', 'ceiling', 'flooring', 'tv_backdrop', 'credenza',
            'nightstand', 'vanity', 'dish_rack', 'sink', 'wall_slat',
        ];
        foreach ($order as $concept) {
            foreach (self::TERM_SYNONYMS[$concept] ?? [] as $term) {
                if (str_contains($lower, $term)) {
                    return $concept;
                }
            }
        }
        return null;
    }

    public function matchesConcept(string $text, string $concept): bool
    {
        $lower = mb_strtolower($text);
        foreach (self::TERM_SYNONYMS[$concept] ?? [] as $term) {
            if (str_contains($lower, $term)) {
                return true;
            }
        }
        return false;
    }

    private function isExplicitExtraUnit(string $name): bool
    {
        return (bool) preg_match('/\b(kedua|ke-2|tambahan|extra|second|additional|unit\s*2|(?:lemari|wardrobe)\s*2(?!\d|\s*(?:m\b|meter|cm|mm|m2|m²|m1|m¹|pintu|laci|rak|x|×)))\b/iu', $name);
    }

    private function isExplicitExtraUnitInPrompt(string $lowerPrompt, ?string $concept): bool
    {
        if (!$concept) return false;
        foreach (self::TERM_SYNONYMS[$concept] ?? [] as $term) {
            $q = preg_quote($term, '/');
            if (preg_match('/(' . $q . '\s+(?:kedua|ke-2|tambahan|extra|lain|unit\s*2|terpisah)\b|tambahan\s+(?:1\s+|satu\s+)?' . $q . '\b|extra\s+' . $q . '\b|second\s+' . $q . '\b|additional\s+' . $q . '\b|\b2\s+(?:unit\s+)' . $q . '\b)/iu', $lowerPrompt)) {
                return true;
            }
        }
        return false;
    }

    private function extractShapeFromPrompt(string $lower): ?string
    {
        if (preg_match('/(bentuk\s+u\b|u-shape|u\s+shape)/iu', $lower)) return 'U';
        if (preg_match('/(bentuk\s+l\b|l-shape|l\s+shape)/iu', $lower)) return 'L';
        if (preg_match('/(bentuk\s+i\b|i-shape|i\s+shape|straight\s+kitchen|linear\s+kitchen)/iu', $lower)) return 'I';
        return null;
    }

    private function extractAreaFromPrompt(string $prompt): ?float
    {
        if (preg_match('/luas\s*[:=]\s*([0-9]+(?:[.,][0-9]+)?)\s*(?:m2|m²)?/iu', $prompt, $m)) {
            return $this->positiveFloat(str_replace(',', '.', $m[1]));
        }
        if (preg_match('/([0-9]+(?:[.,][0-9]+)?)\s*(?:m2|m²)/iu', $prompt, $m)) {
            return $this->positiveFloat(str_replace(',', '.', $m[1]));
        }
        return null;
    }

    private function extractPairDimensionsFromPrompt(string $prompt): ?array
    {
        if (preg_match('/([0-9]+(?:[.,][0-9]+)?)\s*[x×]\s*([0-9]+(?:[.,][0-9]+)?)\s*(?:m|meter)\b/iu', $prompt, $m)) {
            $a = $this->positiveFloat(str_replace(',', '.', $m[1]));
            $b = $this->positiveFloat(str_replace(',', '.', $m[2]));
            if ($a !== null && $b !== null && $a <= 200 && $b <= 200) {
                return [$a, $b];
            }
        }
        return null;
    }

    private function positiveFloat($value): ?float
    {
        if ($value === null || $value === '' || !is_numeric($value)) return null;
        $f = (float) $value;
        return ($f > 0 && $f <= 10000) ? round($f, 2) : null;
    }

    private function fmtNum(float $num): string
    {
        return rtrim(rtrim(number_format($num, 2, '.', ''), '0'), '.');
    }

    /**
     * Build concept => list of authoritative backend statuses map.
     *
     * @return array<string, array<int, string>>
     */
    private function buildConceptStatusMap(array $classified): array
    {
        $map = [];
        $buckets = [
            'INCLUDED'          => $classified['included_items'] ?? [],
            'ADDITIONAL'        => $classified['additional_items'] ?? [],
            'UPGRADE'           => $classified['upgrade_items'] ?? [],
            'UNAVAILABLE'       => $classified['unavailable_items'] ?? [],
            'NEED_CONFIRMATION' => $classified['confirmation_items'] ?? [],
        ];
        foreach ($buckets as $status => $items) {
            foreach ($items as $item) {
                $concept = $item['concept'] ?? null;
                if (!$concept) {
                    continue;
                }
                $map[$concept] = $map[$concept] ?? [];
                if (!in_array($status, $map[$concept], true)) {
                    $map[$concept][] = $status;
                }
            }
        }
        return $map;
    }

    /**
     * Detect redundant AI classification-echo sentences that duplicate structured backend items.
     */
    private function isRedundantClassificationEcho(string $text): bool
    {
        return (bool) preg_match(
            '/\b(dikategorikan\s+sebagai|diklasifikasikan\s+sebagai|is\s+classified\s+as|are\s+classified\s+as|classified\s+as|categorized\s+as|diperlakukan\s+sebagai\s+add-?on|treated\s+as\s+(?:a\s+)?(?:global\s+)?add-?on)\b/iu',
            $text
        );
    }

    /**
     * Systematically reject AI free-text status claims that contradict final backend classification.
     * Pure design tips (e.g. ventilation, color palette, sink care) make no status claim and are preserved.
     *
     * @param array<string, array<int, string>> $statusMap
     */
    private function hasConflictingStatusClaim(string $text, array $statusMap): bool
    {
        if (empty($statusMap)) {
            return false;
        }
        $lower = mb_strtolower($text);

        // Identify explicit cost/status claims asserted by the sentence
        $claimPatterns = [
            'INCLUDED'    => '/\b(sudah\s+termasuk|termasuk\s+dalam|termasuk\s+paket|masuk\s+dalam\s+paket|bawaan\s+paket|already\s+included|included\s+in\s+(?:the\s+)?package|part\s+of\s+the\s+package|custom\s+terintegrasi\s+dalam\s+desain)\b/iu',
            'UPGRADE'     => '/\b(upgrade|peningkatan\s+spesifikasi|di\s+atas\s+standar|above\s+standard|spec\s+upgrade|specification\s+upgrade)\b/iu',
            'ADDITIONAL'  => '/\b(biaya\s+tambahan|dikenakan\s+biaya|ditagih\s+terpisah|dihitung\s+terpisah|add-?on\s+berbayar|additional\s+cost|billed\s+separately|charged\s+separately|paid\s+add-?on)\b/iu',
            'UNAVAILABLE' => '/\b(harga\s+belum\s+tersedia|belum\s+tersedia\s+di\s+katalog|tidak\s+tersedia\s+di\s+katalog|tidak\s+memiliki\s+tarif|tanpa\s+tarif|unavailable|no\s+standalone\s+rate|price\s+upon\s+request)\b/iu',
        ];

        $claimedStatuses = [];
        foreach ($claimPatterns as $status => $pattern) {
            if (preg_match($pattern, $text)) {
                $claimedStatuses[] = $status;
            }
        }
        if (empty($claimedStatuses)) {
            return false;
        }

        // Split into clauses when multiple concepts appear with different statuses in one sentence
        $mentionedConcepts = [];
        foreach ($statusMap as $concept => $allowedStatuses) {
            if ($this->matchesConcept($lower, $concept)) {
                $mentionedConcepts[$concept] = $allowedStatuses;
            }
        }
        if (empty($mentionedConcepts)) {
            return false;
        }

        // Any claimed status that is NOT allowed for at least one mentioned concept is a conflict!
        // Specifically: if a sentence asserts e.g. "UPGRADE" for concepts whose backend status is UNAVAILABLE -> conflict.
        foreach ($mentionedConcepts as $concept => $allowedStatuses) {
            // Allow INCLUDED mentions alongside UPGRADE when sentence explains e.g. upgrade above included item
            foreach ($claimedStatuses as $claim) {
                if (in_array($claim, $allowedStatuses, true)) {
                    continue;
                }
                // Exception: wardrobe/bed_frame/headboard included + "upgrade" for sliding_mirror_door/wall_slat in same sentence
                if ($claim === 'UPGRADE' && in_array('INCLUDED', $allowedStatuses, true) && count($mentionedConcepts) > 1) {
                    $otherHasUpgrade = collect($mentionedConcepts)->contains(fn($s) => in_array('UPGRADE', $s, true));
                    if ($otherHasUpgrade) {
                        continue;
                    }
                }
                // Exception: explicit negation ("tidak ditagih ulang" / "not billed separately")
                if ($claim === 'ADDITIONAL' && preg_match('/\b(tidak\s+ditagih|tidak\s+dikenakan|not\s+billed|not\s+charged)\b/iu', $lower)) {
                    continue;
                }
                return true;
            }
        }

        return false;
    }

    /**
     * Append concise, authoritative bilingual assumptions generated directly from backend classification.
     */
    private function appendAuthoritativeStatusAssumptions(array $classified, array &$assumptionsId, array &$assumptionsEn): void
    {
        if (!empty($classified['unavailable_items'])) {
            $namesId = implode(', ', array_map(fn($i) => $i['name_id'], $classified['unavailable_items']));
            $namesEn = implode(', ', array_map(fn($i) => $i['name_en'], $classified['unavailable_items']));
            $lblId   = EstimatorLocalizationService::statusLabel('UNAVAILABLE', 'id');
            $lblEn   = EstimatorLocalizationService::statusLabel('UNAVAILABLE', 'en');
            $lineId  = "{$namesId} berstatus {$lblId} dan belum dimasukkan ke total estimasi; harga dikonfirmasi saat konsultasi atau survei lokasi.";
            $lineEn  = "{$namesEn}: {$lblEn} (not included in the total estimate; pricing will be confirmed during consultation or site survey).";
            if (!in_array($lineId, $assumptionsId, true)) $assumptionsId[] = $lineId;
            if (!in_array($lineEn, $assumptionsEn, true)) $assumptionsEn[] = $lineEn;
        }

        if (!empty($classified['upgrade_items'])) {
            $namesId = implode(', ', array_map(fn($i) => $i['name_id'], $classified['upgrade_items']));
            $namesEn = implode(', ', array_map(fn($i) => $i['name_en'], $classified['upgrade_items']));
            $lblId   = EstimatorLocalizationService::statusLabel('UPGRADE', 'id');
            $lblEn   = EstimatorLocalizationService::statusLabel('UPGRADE', 'en');
            $lineId  = "{$namesId} berstatus {$lblId} di luar spesifikasi paket standar; selisih biaya dikonfirmasi saat konsultasi.";
            $lineEn  = "{$namesEn}: {$lblEn} beyond standard package specifications; price difference will be confirmed during consultation.";
            if (!in_array($lineId, $assumptionsId, true)) $assumptionsId[] = $lineId;
            if (!in_array($lineEn, $assumptionsEn, true)) $assumptionsEn[] = $lineEn;
        }
    }
}
