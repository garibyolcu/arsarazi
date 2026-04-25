<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('office_expenses', function (Blueprint $table) {
            $table->id();
            $table->enum('expense_type', ['kira', 'fatura', 'maas', 'ekipman', 'pazarlama', 'diger']);
            $table->decimal('amount_try', 20, 2);
            $table->string('currency', 10)->default('TRY');
            $table->decimal('amount_original', 20, 2)->nullable();
            $table->text('description')->nullable();
            $table->date('expense_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_expenses');
    }
};
