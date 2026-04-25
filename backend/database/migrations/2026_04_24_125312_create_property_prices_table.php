<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->decimal('price_try', 20, 2)->nullable();
            $table->decimal('price_usd', 20, 2)->nullable();
            $table->decimal('price_eur', 20, 2)->nullable();
            $table->decimal('price_gold_gram', 20, 4)->nullable();
            $table->decimal('price_per_m2_try', 20, 2)->nullable();
            $table->json('rates_snapshot')->nullable();
            $table->text('notes')->nullable();
            $table->date('effective_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_prices');
    }
};
