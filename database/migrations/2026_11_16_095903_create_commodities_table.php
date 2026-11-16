<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('commodities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('unit'); // kg, ton, karung, ikat, dll
            $table->decimal('price', 15, 2)->nullable(); // Harga indikasi (opsional)
            $table->string('location')->nullable(); // Lokasi asal komoditas
            $table->string('image')->nullable(); // Path foto utama
            $table->json('images')->nullable(); // Array foto tambahan
            $table->string('quality_grade')->nullable(); // Grade A, B, C, Premium, dll
            $table->integer('min_order')->nullable(); // Minimum pemesanan
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false); // Tampilkan di homepage
            $table->integer('view_count')->default(0);
            $table->timestamps();
            
            $table->index(['category_id', 'is_available']);
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commodities');
    }
};
