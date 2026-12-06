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
        Schema::table('sales_orders', function (Blueprint $table) {
            // Add 'is_installment' column as boolean
            $table->boolean('is_installment')->default(false);

            // Add 'installment' column as unsigned integer
            $table->unsignedInteger('installment')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            // Remove the added columns if you need to rollback
            $table->dropColumn('is_installment');
            $table->dropColumn('installment');
        });
    }
};
