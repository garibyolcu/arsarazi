<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('ada')->nullable();
            $table->string('parsel')->nullable();
            $table->decimal('area_m2', 12, 2)->nullable();
            $table->string('parcel_query_url', 1000)->nullable();
            $table->foreignId('province_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('neighborhood_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('property_type', ['arsa', 'tarla', 'bina', 'daire', 'dükkan', 'depo', 'villa', 'diğer'])->default('arsa');
            $table->enum('zoning_status', ['imarsiz', 'imarlı', 'belirsiz'])->default('belirsiz');
            $table->json('zoning_details')->nullable();
            $table->text('description')->nullable();
            $table->enum('source_type', ['oz_portfoy', 'harici'])->default('oz_portfoy');
            $table->enum('portfolio_status', ['aktif', 'potansiyel', 'sadece_data', 'satildi'])->default('aktif');
            $table->boolean('is_published')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
