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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            // Brand ID will be added in updated migration or here. 
            // Let's keep it simple and rely on the update migration, BUT
            // we need the 'name' column which the Factory uses.
            // 'model' -> 'name'
            $table->string('name'); 
            $table->string('slug')->unique(); // Added slug
            $table->string('license_plate')->unique(); // plate_number -> license_plate
            $table->integer('year'); // string -> integer
            $table->decimal('price_per_day', 12, 2);
            $table->string('status')->default('available');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            // $table->string('transmission'); // Optional, removed for simplicity or add later
            // $table->integer('seats'); // Optional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
