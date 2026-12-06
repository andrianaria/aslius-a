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
        Schema::table('packing_labels', function (Blueprint $table) {
            $table->decimal('subtotal_cogs', 15, 2)->after('shipping_price')->nullable();
            $table->decimal('total_tax', 15, 2)->after('subtotal_cogs')->nullable();
            $table->decimal('total_cogs', 15, 2)->after('total_tax')->nullable();
            $table->decimal('total_us_price', 15, 2)->after('total_cogs')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packing_labels', function (Blueprint $table) {
            $table->dropColumn(['subtotal_cogs', 'total_tax', 'total_cogs', 'total_us_price']);
        });
    }
};
