<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimator_settings', function (Blueprint $table) {
            $table->id();
            $table->string('design_fee_label')->default('Biaya Jasa Desain & Supervisi Proyek');
            $table->string('design_fee_description')->default('Termasuk 3D rendering, gambar kerja detail (DED), dan pengawasan berkala.');
            $table->enum('design_fee_type', ['percentage', 'per_unit', 'fixed'])->default('percentage');
            $table->decimal('design_fee_value', 14, 2)->default(12.50);
            $table->decimal('consultation_fee', 14, 2)->default(0);
            $table->text('disclaimer_text')->nullable();
            $table->timestamps();
        });

        Schema::create('estimator_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('Residential');
            $table->enum('unit', ['m1', 'm2'])->default('m2');
            $table->string('unit_label')->default('m²');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('base_price_eco')->default(0);
            $table->unsignedBigInteger('base_price_standard')->default(0);
            $table->unsignedBigInteger('base_price_premium')->default(0);
            $table->text('material_specs_eco')->nullable();
            $table->text('material_specs_standard')->nullable();
            $table->text('material_specs_premium')->nullable();
            $table->unsignedBigInteger('design_supervision_fee')->default(150000);
            $table->enum('design_fee_type', ['per_unit', 'flat', 'percentage'])->default('per_unit');
            $table->boolean('design_fee_default_active')->default(true);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('estimator_grades', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->decimal('multiplier', 5, 2)->default(1.00);
            $table->text('material_specs')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('estimator_addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estimator_service_id')->nullable()->constrained('estimator_services')->onDelete('cascade');
            $table->string('name');
            $table->string('description')->nullable();
            $table->decimal('price', 14, 2)->default(0);
            $table->enum('unit_type', ['fixed', 'per_unit'])->default('fixed');
            $table->boolean('is_default_checked')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimator_addons');
        Schema::dropIfExists('estimator_grades');
        Schema::dropIfExists('estimator_services');
        Schema::dropIfExists('estimator_settings');
    }
};
