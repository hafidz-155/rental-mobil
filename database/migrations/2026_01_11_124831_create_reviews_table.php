<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id(); // 1
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // 2 (FK)
            $table->foreignId('car_id')->constrained()->onDelete('cascade'); // 3 (FK)
            $table->foreignId('booking_id')->constrained()->onDelete('cascade'); // 4 (FK)
            $table->integer('rating')->default(5); // 5 (1-5)
            $table->text('comment')->nullable(); // 6
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
