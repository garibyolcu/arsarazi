<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->enum('expense_type', ['tapu_harci', 'kdv', 'belediye_vergisi', 'komisyon', 'noter', 'diger']);
            $table->decimal('amount_try', 20, 2);
            $table->string('currency_original', 10)->default('TRY');
            $table->decimal('amount_original', 20, 2)->nullable();
            $table->string('paid_to')->nullable();
            $table->text('description')->nullable();
            $table->date('expense_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_expenses');
    }
};
