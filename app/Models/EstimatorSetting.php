<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstimatorSetting extends Model
{
    protected $fillable = [
        'design_fee_label',
        'design_fee_description',
        'design_fee_type',
        'design_fee_value',
        'consultation_fee',
        'disclaimer_text',
    ];

    protected $casts = [
        'design_fee_value' => 'float',
        'consultation_fee' => 'float',
    ];

    public const DEFAULT_DISCLAIMER = "Angka yang ditampilkan merupakan perkiraan awal (estimasi kasar) berdasarkan standar dimensi dan tingkatan spesifikasi material yang Anda pilih, sehingga bukan merupakan harga final yang mengikat. Nilai proyek riil dapat berubah menyesuaikan kondisi eksisting di lapangan, detail material, serta perhitungan Bill of Quantity (BoQ) setelah dilakukan survei lokasi oleh tim Pratama Design Studio.";

    public static function getInstance(): self
    {
        $setting = self::first();
        if (!$setting) {
            $setting = self::create([
                'design_fee_label'       => 'Biaya Jasa Desain & Supervisi Proyek',
                'design_fee_description' => 'Termasuk 3D rendering, gambar kerja detail (DED), dan pengawasan berkala.',
                'design_fee_type'        => 'percentage',
                'design_fee_value'       => 12.50,
                'consultation_fee'       => 0,
                'disclaimer_text'        => self::DEFAULT_DISCLAIMER,
            ]);
        }

        return $setting;
    }
}
