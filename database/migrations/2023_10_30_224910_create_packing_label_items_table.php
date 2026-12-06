<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('packing_label_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('product_name');
            $table->string('product_upc');
            $table->string('box');
            $table->integer('quantity');
            $table->string('remarks')->nullable();
            $table->unsignedBigInteger('packing_label_id');
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('packing_label_id')->references('id')->on('packing_labels');
        });
    }

    public function down()
    {
        Schema::dropIfExists('packing_label_items');
    }
};
