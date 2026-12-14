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
            $table->string('slug')->unique();
            $table->string('category_group')->default('Interior Residential');
            $table->string('name');
            $table->enum('unit', ['m2', 'm1'])->default('m2');
            $table->decimal('base_price_min', 14, 2);
            $table->decimal('base_price_max', 14, 2);
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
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
