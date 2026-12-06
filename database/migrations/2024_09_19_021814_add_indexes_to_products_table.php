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
        Schema::table('products', function (Blueprint $table) {
            $table->index('is_active');             // Index for `is_active`
            $table->index('upc');                   // Index for `upc`
            $table->index('internal_barcode');      // Index for `internal_barcode`
            $table->fullText(['name', 'upc', 'internal_barcode']); // Full-text index
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['is_active']);             // Drop index for `is_active`
            $table->dropIndex(['upc']);                   // Drop index for `upc`
            $table->dropIndex(['internal_barcode']);      // Drop index for `internal_barcode`
            $table->dropFullText(['name', 'upc', 'internal_barcode']); // Drop full-text index
        });
    }
};
