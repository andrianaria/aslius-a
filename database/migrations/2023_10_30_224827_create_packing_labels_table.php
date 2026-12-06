<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('packing_labels', function (Blueprint $table) {
            $table->id();
            $table->string('packing_label_number');
            $table->string('remarks')->nullable();
            $table->string('shipping_tracking_number')->nullable();
            $table->string('logistics_name')->nullable();
            $table->decimal('shipping_price', 20, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('packing_labels');
    }
};
