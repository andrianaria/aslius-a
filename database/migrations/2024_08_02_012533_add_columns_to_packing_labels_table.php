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
            $table->integer('total_box')->nullable();
            $table->string('total_weight')->nullable();
            $table->date('shipping_date')->nullable();
            $table->string('shipping_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packing_labels', function (Blueprint $table) {
            $table->dropColumn('total_box');
            $table->dropColumn('total_weight');
            $table->dropColumn('shipping_date');
            $table->dropColumn('shipping_address');
        });
    }
};
