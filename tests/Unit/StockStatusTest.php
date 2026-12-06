<?php

namespace Tests\Unit;

use App\Http\Livewire\UpdateStockStatus;
use App\Models\Stock;
use App\Models\StockMovementLog;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Tests\Support\BusinessTestCase;

class StockStatusTest extends BusinessTestCase
{
    public static function statuses(): array
    {
        $cases = [];
        foreach (['lost' => 'stock_lost', 'broken' => 'stock_broken', 'expired' => 'stock_expired', 'entry_mistake' => 'stock_rejected'] as $status => $field) {
            foreach ([1, 2] as $warehouse) {
                $cases["$status-warehouse-$warehouse"] = [$status, $field, $warehouse];
            }
        }

        return $cases;
    }

    /** @dataProvider statuses */
    public function test_status_updates_only_selected_warehouse_and_logs_movement(string $status, string $field, int $warehouse): void
    {
        Auth::shouldReceive('id')->andReturn(1);
        foreach ([1, 2] as $id) {
            Warehouse::create(['name' => 'Warehouse '.$id]);
            Stock::create(['product_id' => 1, 'warehouse_id' => $id, 'stock_in_hand' => 10]);
        }
        $component = new UpdateStockStatus();
        $component->mount(1, 10, 10);
        $component->warehouseId = $warehouse;
        $component->quantity = 2.5;
        $component->status = $status;
        $component->updateStockStatus();
        $stock = Stock::where('warehouse_id', $warehouse)->first();
        $this->assertEquals(7.5, $stock->stock_in_hand);
        $this->assertEquals(2.5, $stock->$field);
        $this->assertEquals(10, Stock::where('warehouse_id', 3 - $warehouse)->value('stock_in_hand'));
        $this->assertSame($status, StockMovementLog::first()->status);
        $this->assertEquals($warehouse, StockMovementLog::first()->warehouse_id);
    }

    public static function invalidInputs(): array
    {
        return [['quantity', 0], ['quantity', -1], ['quantity', 11], ['quantity', 'abc'], ['status', 'invalid'], ['warehouseId', 3]];
    }

    /** @dataProvider invalidInputs */
    public function test_invalid_adjustment_is_rejected_before_writing(string $field, $value): void
    {
        $component = new UpdateStockStatus();
        $component->mount(1, 10, 10);
        $component->quantity = 1;
        $component->$field = $value;
        try {
            $component->updateStockStatus();
            $this->fail('Expected validation rejection');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
            $this->assertSame(0, StockMovementLog::count());
        }
    }
}
