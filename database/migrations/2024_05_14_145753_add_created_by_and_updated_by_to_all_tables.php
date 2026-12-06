<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $tables = [
            'users', 'roles', 'merchants', 'warehouses', 'categories', 'brands', 'products', 'customers',
            'sales_types', 'payment_types', 'sales_order_items',
            'purchase_order_items', 'suppliers', 'events', 'sales_refunds', 'stock_movement_logs',
            'stocks', 'packing_labels', 'packing_label_items', 'pulling_stocks', 'cities', 'provinces', 'countries'
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->integer('created_by')->nullable()->after('updated_at');
                $table->integer('updated_by')->nullable()->after('created_by');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tables = [
            'users', 'roles', 'merchants', 'warehouses', 'categories', 'brands', 'products', 'customers',
            'sales_types', 'payment_types', 'sales_order_items',
            'purchase_order_items', 'suppliers', 'events', 'sales_refunds', 'stock_movement_logs',
            'stocks', 'packing_labels', 'packing_label_items', 'pulling_stocks', 'cities', 'provinces', 'countries'
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('created_by');
                $table->dropColumn('updated_by');
            });
        }
    }
};
