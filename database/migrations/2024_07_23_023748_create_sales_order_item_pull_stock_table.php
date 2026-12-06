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
        Schema::create('sales_order_item_pull_stock', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sales_order_item_id');
            $table->unsignedBigInteger('jkt_receiving_id')->nullable();
            $table->unsignedBigInteger('pulling_stock_id');
            $table->unsignedBigInteger('packing_label_item_id')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('created_by');

            // Add foreign key constraints
            $table->foreign('sales_order_item_id')->references('id')->on('sales_order_items')->onDelete('cascade');
            $table->foreign('pulling_stock_id')->references('id')->on('pulling_stocks')->onDelete('cascade');
            // $table->foreign('packing_label_item_id')->references('id')->on('packing_label_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_item_pull_stock');
    }
};
