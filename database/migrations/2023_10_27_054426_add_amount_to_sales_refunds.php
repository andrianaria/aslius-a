<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sales_refunds', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0.00); // Adjust the data type and default value as needed
        });
    }

    public function down()
    {
        Schema::table('sales_refunds', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
    }
};
