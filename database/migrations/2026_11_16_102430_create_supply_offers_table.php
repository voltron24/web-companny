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
        Schema::create('supply_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('commodity_id')->nullable()->constrained('commodities')->onDelete('set null');
            
            $table->string('commodity_name'); // Nama komoditas yang ditawarkan
            $table->decimal('quantity', 15, 2); // Jumlah yang tersedia
            $table->string('unit'); // Satuan
            $table->string('area'); // Area asal
            $table->string('quality_grade')->nullable(); // Grade/kualitas
            $table->date('harvest_date')->nullable(); // Tanggal panen
            $table->date('available_from')->nullable(); // Tersedia mulai tanggal
            $table->date('available_until')->nullable(); // Tersedia sampai tanggal
            
            $table->text('description')->nullable(); // Deskripsi untuk publik
            $table->text('internal_notes')->nullable(); // Catatan internal (tidak dipublikasi)
            
            $table->enum('status', ['pending', 'approved', 'matched', 'expired', 'cancelled'])->default('pending');
            $table->boolean('is_public')->default(false); // Apakah ditampilkan di halaman publik
            
            $table->timestamps();
            
            $table->index(['status', 'is_public']);
            $table->index('area');
            $table->index(['available_from', 'available_until']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supply_offers');
    }
};
