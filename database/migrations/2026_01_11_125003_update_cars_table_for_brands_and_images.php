<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            // Only add brand_id if not exists (though this is a fresh migration logic)
            if (!Schema::hasColumn('cars', 'brand_id')) {
                 $table->foreignId('brand_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
             if (Schema::hasColumn('cars', 'brand_id')) {
                $table->dropForeign(['brand_id']);
                $table->dropColumn(['brand_id']);
            }
        });
    }
};
