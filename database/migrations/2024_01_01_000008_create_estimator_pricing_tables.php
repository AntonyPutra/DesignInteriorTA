<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Layanan Estimator & Tarif Dasar Per Grade
        Schema::create('estimator_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('Residential'); // Residential, Commercial, etc.
            $table->enum('unit', ['m1', 'm2'])->default('m2'); // m1 = meter lari (furniture), m2 = meter persegi (ruangan)
            $table->string('unit_label')->default('m²'); // e.g. 'm¹ (meter lari)' atau 'm² (meter persegi)'
            $table->text('description')->nullable();

            // Tarif Dasar per Satuan berdasarkan Grade Material
            $table->unsignedBigInteger('base_price_eco')->default(0);
            $table->unsignedBigInteger('base_price_standard')->default(0);
            $table->unsignedBigInteger('base_price_premium')->default(0);

            // Rincian Spesifikasi Material Tiap Grade
            $table->text('material_specs_eco')->nullable();
            $table->text('material_specs_standard')->nullable();
            $table->text('material_specs_premium')->nullable();

            // Nominal & Pengaturan Biaya Desain / Konsultasi / Supervisi
            $table->unsignedBigInteger('design_supervision_fee')->default(150000);
            $table->enum('design_fee_type', ['per_unit', 'flat', 'percentage'])->default('per_unit');
            $table->boolean('design_fee_default_active')->default(true);

            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Tabel Komponen Kustomisasi (Add-on & Pengurang Item) per Layanan
        Schema::create('estimator_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estimator_service_id')->constrained('estimator_services')->onDelete('cascade');
            $table->string('name');
            $table->string('code')->nullable(); // kode identifikasi unik opsional, e.g. 'kabinet_atas'
            $table->enum('type', ['addon', 'base_component', 'deduction'])->default('addon'); // addon (+), deduction (-)
            $table->bigInteger('price')->default(0); // bisa bernilai positif (add-on) atau negatif (pengurang/tanpa item)
            $table->enum('price_type', ['per_unit', 'flat', 'percentage'])->default('per_unit');
            $table->boolean('is_default')->default(false); // apakah dicentang default
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimator_components');
        Schema::dropIfExists('estimator_services');
    }
};
