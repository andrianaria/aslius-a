<?php

namespace Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

abstract class BusinessTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Focused model fixtures, not production migrations or seeders.
        foreach (['SalesOrder', 'SalesOrderItem', 'Payment', 'SalesRefund', 'Customer', 'MasterDeposit', 'DepositTransaction', 'Product', 'Stock', 'Warehouse', 'Brand', 'Category', 'PurchaseOrder', 'PurchaseOrderItem', 'StockMovementLog', 'PackingLabel', 'PackingLabelItem', 'JktReceiving'] as $name) {
            $class = 'App\\Models\\'.$name;
            $model = new $class();
            $columns = array_unique(array_merge($model->getFillable(), ['created_at', 'updated_at']));
            Schema::create($model->getTable(), function (Blueprint $table) use ($columns) {
                $table->id();
                foreach ($columns as $column) {
                    if ($column === 'id' || str_contains($column, ',')) {
                        continue;
                    }
                    if (str_starts_with($column, 'is_') || str_starts_with($column, 'stock_') || in_array($column, ['quantity', 'amount', 'total_amount', 'price', 'balance', 'total_in', 'total_out', 'deposit_amount', 'shipping_fee', 'shipping_price', 'insurance'], true)) {
                        $table->decimal($column, 18, 2)->default(0);
                    } else {
                        $table->string($column)->nullable();
                    }
                }
            });
        }
    }
}
