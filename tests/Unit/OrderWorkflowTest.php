<?php

namespace Tests\Unit;

use App\Http\Livewire\CreateSalesOrder;
use App\Http\Livewire\JktReceiving;
use App\Http\Livewire\StockList;
use App\Models\PackingLabel;
use App\Models\PackingLabelItem;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Support\Facades\DB;
use Tests\Support\BusinessTestCase;

class OrderWorkflowTest extends BusinessTestCase
{
    public static function totals(): array
    {
        return ['empty' => [[], 0, 0, 0, 0],
            'items and fees' => [[['price' => 100, 'quantity' => 2]], 25, 5, 50, 230],
            'cancel excluded' => [[['price' => 100, 'quantity' => 2, 'is_canceled' => true]], 25, 5, 0, 30],
            'decimal' => [[['price' => 12.5, 'quantity' => 3]], 0, 0, 0, 37.5]];
    }

    /** @dataProvider totals */
    public function test_sales_order_total_and_remaining_balance(array $items, $shipping, $insurance, $paid, $total): void
    {
        $component = new CreateSalesOrder();
        $component->items = $items;
        $component->shipping_price = $shipping;
        $component->insurance = $insurance;
        $component->sumPayments = $paid;
        $component->downPaymentConfirmed = false;
        $method = new \ReflectionMethod($component, 'calculateTotalAmount');
        $method->setAccessible(true);
        $method->invoke($component);
        $this->assertEquals($total, $component->totalAmount);
        $this->assertEquals($total - $paid, $component->remainingAmount);
        $this->assertEquals(round($total * 0.5), $component->downPaymentAmount);
    }

    public function test_confirmed_downpayment_is_not_recalculated(): void
    {
        $component = new CreateSalesOrder();
        $component->items = [['price' => 100, 'quantity' => 2]];
        $component->downPaymentConfirmed = true;
        $component->downPaymentAmount = 75;
        $method = new \ReflectionMethod($component, 'calculateTotalAmount');
        $method->setAccessible(true);
        $method->invoke($component);
        $this->assertEquals(75, $component->downPaymentAmount);
    }

    public function test_purchase_order_deletion_removes_only_its_items(): void
    {
        $order = PurchaseOrder::create([]);
        PurchaseOrderItem::create(['purchase_order_id' => $order->id, 'quantity' => 3]);
        $other = PurchaseOrderItem::create(['purchase_order_id' => 99, 'quantity' => 2]);
        $order->deleteWithItems();
        $this->assertNull($order->fresh());
        $this->assertSame(1, PurchaseOrderItem::count());
        $this->assertNotNull($other->fresh());
    }

    public function test_canceled_sales_order_items_are_excluded_from_active_relation(): void
    {
        $order = SalesOrder::create([]);
        SalesOrderItem::create(['sales_order_id' => $order->id, 'is_canceled' => false]);
        SalesOrderItem::create(['sales_order_id' => $order->id, 'is_canceled' => true]);
        $this->assertSame(2, $order->salesOrderItems()->count());
        $this->assertSame(1, $order->salesOrderItemsWithoutCanceled()->count());
    }

    public function test_stock_sort_toggle_and_change_column(): void
    {
        $component = new StockList();
        $component->sortBy('name');
        $this->assertSame('asc', $component->sortDirection);
        $component->sortBy('name');
        $this->assertSame('desc', $component->sortDirection);
        $component->sortBy('upc');
        $this->assertSame('upc', $component->sortBy);
        $this->assertSame('asc', $component->sortDirection);
    }

    public static function nonEmptyReceivings(): array
    {
        return ['planned quantity' => [5, false], 'actual received' => [0, true]];
    }

    /** @dataProvider nonEmptyReceivings */
    public function test_nonempty_receiving_cannot_be_deleted(int $quantity, bool $received): void
    {
        $label = PackingLabel::create(['packing_label_number' => 'TEST']);
        $item = PackingLabelItem::create(['packing_label_id' => $label->id, 'quantity' => $quantity]);
        if ($received) {
            DB::table('jkt_receiving')->insert(['packing_label_id' => $label->id, 'packing_label_item_id' => $item->id]);
        }
        (new JktReceiving())->deleteZeroQuantityReceiving($label->id);
        $this->assertNotNull($label->fresh());
    }

    public function test_empty_receiving_can_be_deleted(): void
    {
        $label = PackingLabel::create(['packing_label_number' => 'EMPTY']);
        (new JktReceiving())->deleteZeroQuantityReceiving($label->id);
        $this->assertNull($label->fresh());
    }
}
