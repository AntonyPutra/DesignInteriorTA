<?php

namespace App\Services;

use App\Models\EstimatorService;
use App\Models\EstimatorSetting;

class EstimatorCalculationService
{
    public const FALLBACK_MESSAGE_ID = EstimatorLocalizationService::FALLBACK_MSG_ID;
    public const FALLBACK_MESSAGE_EN = EstimatorLocalizationService::FALLBACK_MSG_EN;

    /**
     * Format integer Rupiah without breaking space between "Rp" and digits (e.g. "Rp3.200.000").
     */
    public static function formatRupiah(int $amount): string
    {
        $prefix = $amount < 0 ? '-Rp' : 'Rp';
        return $prefix . number_format(abs($amount), 0, ',', '.');
    }

    /**
     * Compute deterministic RAB once from validated inputs & active database rates,
     * and project BOTH locales (`id` and `en`) from the exact same numeric calculation.
     */
    public function calculate(
        array $validated,
        string $source,
        ?string $modelUsed,
        ?EstimatorSetting $setting,
        string $adminWa = '6282213641995'
    ): array {
        /** @var EstimatorService $service */
        $service    = $validated['service'];
        $activeLang = ($validated['lang'] ?? 'id') === 'en' ? 'en' : 'id';
        $gradeSlug  = $validated['grade_slug'];
        $gradeModel = $validated['grade_model'] ?? null;
        $m          = $validated['measurements'];
        $primaryQty = (float) ($m['primary_qty'] ?? 0);
        $unitLabel  = (string) ($m['unit_label'] ?? $service->unitLabel());

        // Single numeric source of truth (NO double multiplication!)
        $baseUnitPrice = $service->priceForGrade($gradeSlug);
        $baseTotal     = $primaryQty > 0 ? (int) round($primaryQty * $baseUnitPrice) : 0;

        $addonsTotal = 0;
        $computedAddons = [];
        foreach ($validated['additional_items'] as $addon) {
            $qty       = (float) ($addon['quantity'] ?? 0);
            $unitPrice = (int) ($addon['unit_price'] ?? 0);
            $lineTotal = $qty > 0 ? (int) round($qty * $unitPrice) : 0;
            $addonsTotal += $lineTotal;
            $computedAddons[] = array_merge($addon, ['line_total' => $lineTotal]);
        }

        $subtotalBeforeDesign = $baseTotal + $addonsTotal;

        // Design & Supervision Fee
        $includeDesign  = (bool) ($validated['include_design_fee'] ?? false);
        $designFeeTotal = 0;
        $designMeta     = null;

        if ($includeDesign) {
            $feeValue = (int) ($service->design_supervision_fee ?? 0);
            $feeType  = (string) ($service->design_fee_type ?? 'per_unit');

            if ($feeValue <= 0 && $setting) {
                $feeValue = (int) round((float) $setting->design_fee_value);
                $feeType  = (string) $setting->design_fee_type;
            }

            if ($feeValue > 0) {
                if ($feeType === 'percentage') {
                    $dVol       = 1.0;
                    $dUnitKey   = 'package';
                    $dUnitPrice = (int) round($subtotalBeforeDesign * ($feeValue / 100));
                } elseif ($feeType === 'flat' || $feeType === 'fixed') {
                    $dVol       = 1.0;
                    $dUnitKey   = 'package';
                    $dUnitPrice = $feeValue;
                } else {
                    $dVol       = $primaryQty;
                    $dUnitKey   = $unitLabel;
                    $dUnitPrice = $feeValue;
                }

                $designFeeTotal = $dVol > 0 ? (int) round($dVol * $dUnitPrice) : 0;
                $designMeta = [
                    'volume'     => $dVol,
                    'unit_key'   => $dUnitKey,
                    'unit_price' => $dUnitPrice,
                    'fee_type'   => $feeType,
                    'fee_value'  => $feeValue,
                    'total'      => $designFeeTotal,
                ];
            }
        }

        $consultationFee = $setting ? (int) round((float) $setting->consultation_fee) : 0;
        $grandTotal      = $baseTotal + $addonsTotal + $designFeeTotal + $consultationFee;
        $isFallback      = $source !== '9router';
        $isPartial       = (bool) ($validated['is_partial'] ?? false);

        $totals = [
            'base_total'                       => $baseTotal,
            'base_total_formatted'             => self::formatRupiah($baseTotal),
            'addons_total'                     => $addonsTotal,
            'addons_total_formatted'           => self::formatRupiah($addonsTotal),
            'subtotal_before_design'           => $subtotalBeforeDesign,
            'subtotal_before_design_formatted' => self::formatRupiah($subtotalBeforeDesign),
            'design_fee_total'                 => $designFeeTotal,
            'design_fee_total_formatted'       => self::formatRupiah($designFeeTotal),
            'consultation_fee'                 => $consultationFee,
            'consultation_fee_formatted'       => self::formatRupiah($consultationFee),
            'grand_total'                      => $grandTotal,
            'grand_total_formatted'            => self::formatRupiah($grandTotal),
        ];

        $locales = [
            'id' => $this->buildLocaleProjection('id', $validated, $service, $gradeModel, $gradeSlug, $m, $primaryQty, $unitLabel, $baseUnitPrice, $baseTotal, $computedAddons, $designMeta, $consultationFee, $totals, $isFallback, $isPartial, $adminWa),
            'en' => $this->buildLocaleProjection('en', $validated, $service, $gradeModel, $gradeSlug, $m, $primaryQty, $unitLabel, $baseUnitPrice, $baseTotal, $computedAddons, $designMeta, $consultationFee, $totals, $isFallback, $isPartial, $adminWa),
        ];

        $active = $locales[$activeLang];

        return [
            'source'                  => $isFallback ? 'studio_fallback' : '9router',
            'source_label'            => $active['source_label'],
            'source_message'          => $active['source_message'],
            'model_used'              => $isFallback ? null : $modelUsed,
            'is_partial'              => $isPartial,
            'clarification_required'  => (bool) ($validated['clarification_required'] ?? false),
            'clarification_questions' => $active['clarification_questions'],
            'summary'                 => $active['summary'],
            'totals'                  => $totals,
            'included_items'          => $active['included_items'],
            'additional_items'        => $active['additional_items'],
            'upgrade_items'           => $active['upgrade_items'],
            'unavailable_items'       => $active['unavailable_items'],
            'confirmation_items'      => $active['confirmation_items'],
            'assumptions'             => $active['assumptions'],
            'recommendations'         => $active['recommendations'],
            'disclaimer'              => $active['disclaimer'],
            'export_summary'          => $active['export_summary'],
            'whatsapp_url'            => $active['whatsapp_url'],
            'data'                    => $active['data'],
            // Complete bilingual projections for instant ZERO-request switching in UI/PDF/Copy/WA!
            'locales'                 => $locales,
        ];
    }

    private function buildLocaleProjection(
        string $loc,
        array $validated,
        EstimatorService $service,
        $gradeModel,
        string $gradeSlug,
        array $m,
        float $primaryQty,
        string $unitLabel,
        int $baseUnitPrice,
        int $baseTotal,
        array $computedAddons,
        ?array $designMeta,
        int $consultationFee,
        array $totals,
        bool $isFallback,
        bool $isPartial,
        string $adminWa
    ): array {
        $isEn      = $loc === 'en';
        $svcName   = EstimatorLocalizationService::serviceName($service, $loc);
        $roomType  = $isEn ? ($validated['room_type_en'] ?? 'Interior Space') : ($validated['room_type_id'] ?? 'Ruang Interior');
        $gradeName = EstimatorLocalizationService::gradeName($gradeModel, $gradeSlug, $loc);
        $basisText = $isEn ? ($m['basis_text_en'] ?? '') : ($m['basis_text_id'] ?? '');
        $style     = $validated['style'] ?: '-';

        $items = [];
        $items[] = [
            'key'                    => 'base_service',
            'classification'         => 'PACKAGE',
            'classification_label'   => EstimatorLocalizationService::statusLabel('PACKAGE', $loc),
            'nama_pekerjaan'         => $isEn ? "{$svcName} — {$gradeName} Grade" : "{$svcName} — Kelas {$gradeName}",
            'spec_note'              => EstimatorLocalizationService::serviceSpecs($service, $gradeSlug, $loc),
            'volume'                 => $primaryQty,
            'satuan'                 => $unitLabel,
            'harga_satuan'           => $baseUnitPrice,
            'harga_satuan_formatted' => self::formatRupiah($baseUnitPrice),
            'total'                  => $baseTotal,
            'total_formatted'        => self::formatRupiah($baseTotal),
        ];

        $additionalLines = [];
        foreach ($computedAddons as $addon) {
            $name      = $isEn ? $addon['name_en'] : $addon['name_id'];
            $unitText  = $isEn ? $addon['unit_label_en'] : $addon['unit_label_id'];
            $unitPrice = (int) $addon['unit_price'];
            $lineTotal = (int) $addon['line_total'];
            $line = [
                'key'                    => 'addon_' . ($addon['addon_id'] ?? 'x'),
                'addon_id'               => $addon['addon_id'] ?? null,
                'classification'         => 'ADDITIONAL',
                'classification_label'   => EstimatorLocalizationService::statusLabel('ADDITIONAL', $loc),
                'nama_pekerjaan'         => $name,
                'spec_note'              => '',
                'volume'                 => (float) $addon['quantity'],
                'satuan'                 => $unitText,
                'harga_satuan'           => $unitPrice,
                'harga_satuan_formatted' => self::formatRupiah($unitPrice),
                'total'                  => $lineTotal,
                'total_formatted'        => self::formatRupiah($lineTotal),
            ];
            $items[] = $line;
            $additionalLines[] = $line;
        }

        if ($designMeta !== null) {
            $dUnit = EstimatorLocalizationService::unitWord($designMeta['unit_key'], $loc);
            $items[] = [
                'key'                    => 'design_supervision_fee',
                'classification'         => 'DESIGN_FEE',
                'classification_label'   => EstimatorLocalizationService::statusLabel('DESIGN_FEE', $loc),
                'nama_pekerjaan'         => $isEn
                    ? '3D Design Rendering, DED & Project Supervision'
                    : 'Jasa Desain 3D Rendering, DED & Supervisi Proyek',
                'spec_note'              => $designMeta['fee_type'] === 'percentage' ? "{$designMeta['fee_value']}%" : '',
                'volume'                 => (float) $designMeta['volume'],
                'satuan'                 => $dUnit,
                'harga_satuan'           => (int) $designMeta['unit_price'],
                'harga_satuan_formatted' => self::formatRupiah((int) $designMeta['unit_price']),
                'total'                  => (int) $designMeta['total'],
                'total_formatted'        => self::formatRupiah((int) $designMeta['total']),
            ];
        }

        if ($consultationFee > 0) {
            $items[] = [
                'key'                    => 'consultation_fee',
                'classification'         => 'CONSULTATION_FEE',
                'classification_label'   => EstimatorLocalizationService::statusLabel('CONSULTATION_FEE', $loc),
                'nama_pekerjaan'         => $isEn ? 'Initial Consultation & Survey Fee' : 'Biaya Konsultasi & Survei Awal',
                'spec_note'              => '',
                'volume'                 => 1.0,
                'satuan'                 => $isEn ? 'package' : 'paket',
                'harga_satuan'           => $consultationFee,
                'harga_satuan_formatted' => self::formatRupiah($consultationFee),
                'total'                  => $consultationFee,
                'total_formatted'        => self::formatRupiah($consultationFee),
            ];
        }

        $projectList = function (array $rows) use ($loc, $isEn): array {
            return array_values(array_map(function ($r) use ($loc, $isEn) {
                $code = $r['classification'] ?? 'NEED_CONFIRMATION';
                return [
                    'concept'              => $r['concept'] ?? null,
                    'name'                 => $isEn ? ($r['name_en'] ?? $r['name_id'] ?? '') : ($r['name_id'] ?? $r['name_en'] ?? ''),
                    'classification'       => $code,
                    'classification_label' => EstimatorLocalizationService::statusLabel($code, $loc),
                    'reason'               => $isEn ? ($r['reason_en'] ?? $r['reason_id'] ?? '') : ($r['reason_id'] ?? $r['reason_en'] ?? ''),
                ];
            }, $rows));
        };

        $includedItems     = $projectList($validated['included_items'] ?? []);
        $upgradeItems      = $projectList($validated['upgrade_items'] ?? []);
        $unavailableItems  = $projectList($validated['unavailable_items'] ?? []);
        $confirmationItems = $projectList($validated['confirmation_items'] ?? []);
        $assumptions       = $isEn ? ($validated['assumptions_en'] ?? []) : ($validated['assumptions_id'] ?? []);
        $recommendations   = $isEn ? ($validated['recommendations_en'] ?? []) : ($validated['recommendations_id'] ?? []);
        $clarQuestions     = $isEn ? ($validated['clarification_questions_en'] ?? []) : ($validated['clarification_questions_id'] ?? []);

        $sourceMessage = $isFallback
            ? ($isEn ? self::FALLBACK_MESSAGE_EN : self::FALLBACK_MESSAGE_ID)
            : ($isEn
                ? 'Requirements analyzed by AI and calculated using official Pratama Design Studio service rates.'
                : 'Kebutuhan dianalisis oleh AI dan dihitung berdasarkan tarif resmi layanan Pratama Design Studio.');

        $partialNotice = $isEn
            ? 'This total excludes items that still require price confirmation.'
            : 'Total ini belum mencakup seluruh kebutuhan yang masih memerlukan konfirmasi harga.';

        $notesLines = [];
        if ($isFallback) {
            $notesLines[] = $sourceMessage;
        }
        $catatan = !empty($notesLines)
            ? implode("\n", $notesLines) . (!empty($recommendations) ? "\n" . implode("\n", $recommendations) : '')
            : implode("\n", $recommendations);

        $includeDesign = (bool) ($validated['include_design_fee'] ?? false);
        $designLabelText = $includeDesign && $designMeta !== null
            ? ($isEn
                ? 'Included in the estimate (' . self::formatRupiah($totals['design_fee_total']) . ')'
                : 'Dihitung dalam estimasi (' . self::formatRupiah($totals['design_fee_total']) . ')')
            : ($isEn ? 'Not included' : 'Tidak disertakan');

        $summary = [
            'service_id'         => $service->id,
            'service_name'       => $svcName,
            'category'           => $service->category,
            'room_type'          => $roomType,
            'style'              => $style,
            'grade_slug'         => $gradeSlug,
            'grade_name'         => $gradeName,
            'unit'               => $m['unit'],
            'unit_label'         => $unitLabel,
            'room_area'          => $m['room_area'],
            'shape'              => $m['shape'],
            'side_a'             => $m['side_a'],
            'side_b'             => $m['side_b'],
            'side_c'             => $m['side_c'],
            'primary_qty'        => $primaryQty,
            'basis_text'         => $basisText,
            'include_design_fee' => $includeDesign,
            'design_fee_text'    => $designLabelText,
        ];

        $disclaimerText = EstimatorLocalizationService::disclaimer($loc);
        $exportSummary  = $this->buildExportSummary($loc, $summary, $items, $includedItems, $upgradeItems, $unavailableItems, $confirmationItems, $totals, $isPartial, $partialNotice);
        $whatsappUrl    = 'https://wa.me/' . $adminWa . '?text=' . rawurlencode($exportSummary);

        return [
            'locale'                  => $loc,
            'source_label'            => $isFallback
                ? ($isEn ? 'Automatic Rate Estimate' : 'Estimasi Tarif Otomatis')
                : ($isEn ? 'AI Analysis + Studio Rates' : 'Analisis AI + Tarif Studio'),
            'source_message'          => $sourceMessage,
            'partial_badge'           => EstimatorLocalizationService::statusLabel('PARTIAL', $loc),
            'partial_notice'          => $isPartial ? $partialNotice : '',
            'clarification_questions' => $clarQuestions,
            'summary'                 => $summary,
            'included_items'          => $includedItems,
            'additional_items'        => $additionalLines,
            'upgrade_items'           => $upgradeItems,
            'unavailable_items'       => $unavailableItems,
            'confirmation_items'      => $confirmationItems,
            'assumptions'             => $assumptions,
            'recommendations'         => $recommendations,
            'disclaimer'              => $disclaimerText,
            'export_summary'          => $exportSummary,
            'whatsapp_url'            => $whatsappUrl,
            'data'                    => [
                'items'       => $items,
                'grand_total' => $totals['grand_total'],
                'catatan'     => $catatan,
            ],
        ];
    }

    /**
     * Clean, concise, professional WhatsApp & Copy BoQ template matching Section 12.
     */
    private function buildExportSummary(
        string $loc,
        array $summary,
        array $items,
        array $includedItems,
        array $upgradeItems,
        array $unavailableItems,
        array $confirmationItems,
        array $totals,
        bool $isPartial,
        string $partialNotice
    ): string {
        $isEn = $loc === 'en';
        $lines = [];

        $lines[] = $isEn
            ? 'Hello Pratama Design Studio, I completed an AI Smart Estimator simulation with the following details.'
            : 'Halo Pratama Design Studio, saya telah melakukan simulasi AI Smart Estimator dengan rincian berikut.';
        $lines[] = '';
        $lines[] = $isEn ? 'PROJECT INFORMATION' : 'INFORMASI PROYEK';
        $lines[] = ($isEn ? 'Service: ' : 'Layanan: ') . $summary['service_name'];
        $lines[] = ($isEn ? 'Room Type: ' : 'Tipe Ruangan: ') . $summary['room_type'];
        $lines[] = ($isEn ? 'Dimensions: ' : 'Dimensi: ') . $summary['basis_text'];
        $lines[] = ($isEn ? 'Material Grade: ' : 'Kelas Material: ') . $summary['grade_name'];
        $lines[] = ($isEn ? 'Design Style: ' : 'Gaya Desain: ') . $summary['style'];
        $lines[] = ($isEn ? 'Design and Supervision: ' : 'Jasa Desain dan Supervisi: ') . $summary['design_fee_text'];

        $lines[] = '';
        $lines[] = $isEn ? 'ESTIMATE BREAKDOWN' : 'RINCIAN ESTIMASI';
        foreach ($items as $idx => $item) {
            $n = $idx + 1;
            $vol = rtrim(rtrim(number_format((float) $item['volume'], 2, '.', ''), '0'), '.');
            $lines[] = "{$n}. {$item['nama_pekerjaan']}";
            $lines[] = "   {$vol} {$item['satuan']} × {$item['harga_satuan_formatted']} = {$item['total_formatted']}";
        }

        if (!empty($includedItems)) {
            $lines[] = '';
            $lines[] = $isEn ? 'INCLUDED IN PACKAGE' : 'KOMPONEN TERMASUK PAKET';
            foreach ($includedItems as $inc) {
                $lines[] = '- ' . $inc['name'];
            }
        }

        $pending = array_merge($upgradeItems, $unavailableItems, $confirmationItems);
        if (!empty($pending)) {
            $lines[] = '';
            $lines[] = $isEn ? 'ITEMS REQUIRING CONFIRMATION' : 'KEBUTUHAN YANG MEMERLUKAN KONFIRMASI';
            foreach ($pending as $p) {
                $lines[] = '- ' . $p['name'] . ' (' . $p['classification_label'] . ')';
            }
        }

        $lines[] = '';
        $lines[] = $isEn ? 'ESTIMATED TOTAL' : 'TOTAL ESTIMASI';
        $lines[] = $totals['grand_total_formatted'];
        if ($isPartial) {
            $lines[] = EstimatorLocalizationService::statusLabel('PARTIAL', $loc) . ' — ' . $partialNotice;
        }

        $lines[] = '';
        $lines[] = $isEn
            ? 'Please share further information regarding consultation or site survey scheduling. Thank you.'
            : 'Mohon informasi lebih lanjut mengenai jadwal konsultasi atau survei lokasi. Terima kasih.';

        return implode("\n", $lines);
    }
}
