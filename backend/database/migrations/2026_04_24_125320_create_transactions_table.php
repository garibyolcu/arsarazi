<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->enum('transaction_type', ['alim', 'satim']);
            $table->foreignId('buyer_investor_id')->nullable()->constrained('investors')->nullOnDelete();
            $table->foreignId('seller_investor_id')->nullable()->constrained('investors')->nullOnDelete();
            $table->string('buyer_name_manual')->nullable();
            $table->string('seller_name_manual')->nullable();
            $table->date('transaction_date');
            $table->decimal('actual_price_try', 20, 2)->nullable();
            $table->decimal('deed_price_try', 20, 2)->nullable();
            $table->decimal('actual_price_usd', 20, 2)->nullable();
            $table->decimal('actual_price_eur', 20, 2)->nullable();
            $table->decimal('actual_price_gold', 20, 4)->nullable();
            $table->json('rates_snapshot')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
