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
        Schema::create('packing_list_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('packing_label_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('purchase_order_item_id')->nullable();
            $table->string('action');
            $table->decimal('quantity', 15, 2);
            $table->decimal('us_price_tag', 15, 2)->nullable();;
            $table->decimal('total_cogs', 15, 2)->nullable();;
            $table->decimal('total_tax', 15, 2)->nullable();;
            $table->decimal('buying_total', 15, 2)->nullable();;
            $table->timestamps();

            $table->foreign('packing_label_id')->references('id')->on('packing_labels')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('purchase_order_item_id')->references('id')->on('purchase_order_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packing_list_log');
    }
};
