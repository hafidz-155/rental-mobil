<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); // 1
            $table->foreignId('booking_id')->constrained()->onDelete('cascade'); // 2 (Foreign Key)
            $table->string('payment_method'); // 3 (e.g., Transfer, Credit Card)
            $table->decimal('amount', 12, 2); // 4
            $table->date('payment_date'); // 5
            $table->string('transaction_id')->nullable(); // 6 (Manual/Dummy ID)
            $table->string('status')->default('pending'); // 7 (pending, approved, rejected)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
