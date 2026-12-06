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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price_ig', 20, 2)->nullable()->change();
            $table->decimal('price_po', 20, 2)->nullable()->change();
            $table->decimal('price_live', 20, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price_ig', 20, 2)->nullable(false)->change();
            $table->decimal('price_po', 20, 2)->nullable(false)->change();
            $table->decimal('price_live', 20, 2)->nullable(false)->change();
        });
    }
};
