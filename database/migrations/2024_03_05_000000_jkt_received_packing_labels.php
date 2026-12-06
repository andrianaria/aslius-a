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
            $table->boolean('jkt_stock')->default(false)->after('status');
        });

        Schema::table('packing_label_items', function (Blueprint $table) {
            $table->boolean('jkt_received')->default(false)->after('stock_received');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packing_labels', function (Blueprint $table) {
            $table->dropColumn('jkt_stock');
        });

        Schema::table('packing_label_items', function (Blueprint $table) {
            $table->dropColumn('jkt_received');
        });
    }
};
