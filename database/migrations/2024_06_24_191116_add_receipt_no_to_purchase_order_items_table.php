<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReceiptNoToPurchaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->string('receipt_no')->nullable()->after('product_id');
            $table->decimal('buying_price', 15, 2)->nullable()->after('price');
            $table->decimal('buying_tax', 15, 2)->nullable()->after('buying_price');
            $table->decimal('buying_total', 15, 2)->nullable()->after('buying_tax');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropColumn('receipt_no');
            $table->dropColumn('buying_price');
            $table->dropColumn('buying_tax');
            $table->dropColumn('buying_total');
        });
    }
};
