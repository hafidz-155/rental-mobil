<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id(); // 1
            $table->string('name'); // 2
            $table->string('slug')->unique(); // 3
            $table->string('logo')->nullable(); // 4
            $table->text('description')->nullable(); // 5
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
