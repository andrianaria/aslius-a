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
        Schema::table('pulling_stocks', function (Blueprint $table) {
            $table->unsignedBigInteger('sales_order_id')->nullable()->after('product_upc');
            $table->foreign('sales_order_id')->references('id')->on('sales_orders');

            $table->unsignedBigInteger('sales_order_item_id')->nullable()->after('sales_order_id');
            $table->foreign('sales_order_item_id')->references('id')->on('sales_order_items');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pulling_stocks', function (Blueprint $table) {
            $table->dropForeign(['sales_order_item_id']);
            $table->dropColumn('sales_order_item_id');

            $table->dropForeign(['sales_order_id']);
            $table->dropColumn('sales_order_id');
        });
    }
};
