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
        Schema::table('packing_label_items', function (Blueprint $table) {
            $table->decimal('subtotal_cogs_in_idr', 15, 2)->default(0)->after('is_received');
            $table->decimal('total_tax_in_idr', 15, 2)->default(0)->after('subtotal_cogs_in_idr');
            $table->decimal('total_cogs_in_idr', 15, 2)->default(0)->after('total_tax_in_idr');
            $table->decimal('total_us_price_in_idr', 15, 2)->default(0)->after('total_cogs_in_idr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packing_label_items', function (Blueprint $table) {
            $table->dropColumn('subtotal_cogs_in_idr');
            $table->dropColumn('total_tax_in_idr');
            $table->dropColumn('total_cogs_in_idr');
            $table->dropColumn('total_us_price_in_idr');
        });
    }
};
