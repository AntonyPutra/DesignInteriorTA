<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('portfolios', 'embedding_vector')) {
            Schema::table('portfolios', function (Blueprint $table) {
                $table->longText('embedding_vector')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('portfolios', 'embedding_vector')) {
            Schema::table('portfolios', function (Blueprint $table) {
                $table->dropColumn('embedding_vector');
            });
        }
    }
};
