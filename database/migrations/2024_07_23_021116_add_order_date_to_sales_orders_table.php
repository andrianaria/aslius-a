<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dateTime('order_date')->nullable();
        });

        // Copy created_at values to order_date
        DB::table('sales_orders')->update(['order_date' => DB::raw('created_at')]);

        // Make the order_date column not nullable after copying the data
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dateTime('order_date')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn('order_date');
        });
    }
};
