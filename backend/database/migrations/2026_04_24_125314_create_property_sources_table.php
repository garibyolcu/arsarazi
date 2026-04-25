<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('source_name');
            $table->string('source_contact')->nullable();
            $table->string('source_phone', 20)->nullable();
            $table->string('source_email')->nullable();
            $table->text('notes')->nullable();
            $table->date('introduced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_sources');
    }
};
