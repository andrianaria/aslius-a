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
        Schema::create('pulling_stocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('packing_label_id');
            $table->unsignedBigInteger('product_id');
            $table->string('product_upc');
            $table->timestamp('received_at');
            $table->string('received_by');
            $table->timestamps();

            // Define foreign key constraints
            $table->foreign('packing_label_id')->references('id')->on('packing_labels');
            $table->foreign('product_id')->references('id')->on('products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pulling_stocks');
    }
};
