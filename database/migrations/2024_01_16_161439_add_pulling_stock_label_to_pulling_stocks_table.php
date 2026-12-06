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
            $table->string('pulling_stock_label')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pulling_stocks', function (Blueprint $table) {
            $table->dropColumn('pulling_stock_label');
        });
    }
};
