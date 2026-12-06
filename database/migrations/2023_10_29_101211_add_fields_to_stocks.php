<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->decimal('safety_stock', 10, 2)->default(0);
            $table->decimal('stock_expired', 10, 2)->default(0);
            $table->decimal('stock_rejected', 10, 2)->default(0);
            $table->decimal('stock_broken', 10, 2)->default(0);
            $table->string('remarks')->nullable();
            // Add other fields here
        });
    }

    public function down()
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->dropColumn('safety_stock')->default(0);
            $table->dropColumn('stock_expired')->default(0);
            $table->dropColumn('stock_rejected')->default(0);
            $table->dropColumn('stock_broken')->default(0);
            $table->dropColumn('remarks');
            // Drop other columns here if needed
        });
    }
};
