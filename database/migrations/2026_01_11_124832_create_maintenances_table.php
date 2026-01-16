<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id(); // 1
            $table->foreignId('car_id')->constrained()->onDelete('cascade'); // 2 (FK)
            $table->date('date'); // 3
            $table->text('description'); // 4
            $table->decimal('cost', 12, 2); // 5
            $table->string('status')->default('scheduled'); // 6 (scheduled, done, cancelled)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
