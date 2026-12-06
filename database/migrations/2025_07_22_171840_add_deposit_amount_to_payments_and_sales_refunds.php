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
        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('deposit_amount', 15, 2)->default(0)->after('amount')->comment('Deposit portion used in this payment');
        });

        Schema::table('sales_refunds', function (Blueprint $table) {
            $table->decimal('deposit_amount', 15, 2)->default(0)->after('amount')->comment('Amount returned as deposit from this refund');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('deposit_amount');
        });

        Schema::table('sales_refunds', function (Blueprint $table) {
            $table->dropColumn('deposit_amount');
        });
    }
};
