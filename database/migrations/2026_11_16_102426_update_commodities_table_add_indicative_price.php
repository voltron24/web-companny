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
        Schema::table('commodities', function (Blueprint $table) {
            $table->timestamp('price_updated_at')->nullable()->after('price');
            $table->text('price_notes')->nullable()->after('price_updated_at'); // Catatan harga (misal: "Harga dapat berubah tergantung volume dan kualitas")
            $table->string('area')->nullable()->after('location'); // Area/wilayah yang lebih spesifik
        });
    }

    public function down(): void
    {
        Schema::table('commodities', function (Blueprint $table) {
            $table->dropColumn(['price_updated_at', 'price_notes', 'area']);
        });
    }
};
