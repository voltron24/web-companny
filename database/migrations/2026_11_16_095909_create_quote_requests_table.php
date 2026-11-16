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
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commodity_id')->nullable()->constrained('commodities')->onDelete('set null');
            
            // Data pembeli/pemohon
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('phone');
            $table->string('address')->nullable();
            
            // Detail permintaan
            $table->string('commodity_name'); // Nama komoditas yang diminta
            $table->decimal('quantity', 15, 2); // Jumlah
            $table->string('unit'); // Satuan
            $table->text('message')->nullable(); // Pesan tambahan
            $table->date('expected_delivery_date')->nullable();
            
            // Status tracking
            $table->enum('status', ['pending', 'processing', 'quoted', 'completed', 'cancelled'])->default('pending');
            $table->text('admin_notes')->nullable(); // Catatan internal admin
            
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index('commodity_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
