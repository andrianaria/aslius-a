<?php

namespace Tests\Unit;

use App\Http\Livewire\DevSalesOrderList;
use App\Models\Payment;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\Auth;
use Tests\Support\BusinessTestCase;

class DeveloperSalesOrderTest extends BusinessTestCase
{
    public function test_uncancel_clears_cancel_metadata(): void
    {
        Auth::shouldReceive('id')->andReturn(1);
        $order = SalesOrder::create(['is_canceled' => true, 'canceled_at' => now(), 'canceled_reason' => 'Test']);
        (new DevSalesOrderList())->toggleCanceled($order->id);
        $order->refresh();
        $this->assertEquals(0, $order->is_canceled);
        $this->assertNull($order->canceled_at);
        $this->assertNull($order->canceled_reason);
    }

    public function test_paid_toggle_clears_confirmation_and_timestamp(): void
    {
        Auth::shouldReceive('id')->andReturn(1);
        $order = SalesOrder::create(['is_paid' => true, 'is_confirmed_paid' => true, 'paid_at' => now()]);
        $component = new DevSalesOrderList();
        $component->togglePaid($order->id);
        $order->refresh();
        $this->assertEquals(0, $order->is_paid);
        $this->assertEquals(0, $order->is_confirmed_paid);
        $this->assertNull($order->paid_at);
        $component->togglePaid($order->id);
        $order->refresh();
        $this->assertEquals(1, $order->is_paid);
        $this->assertEquals(1, $order->is_confirmed_paid);
        $this->assertNotNull($order->paid_at);
    }

    public function test_delete_last_payment_uses_date_then_id_and_preserves_other_orders(): void
    {
        $order = SalesOrder::create([]);
        $old = Payment::create(['sales_order_id' => $order->id, 'payment_date' => '2026-01-01']);
        $first = Payment::create(['sales_order_id' => $order->id, 'payment_date' => '2026-02-01']);
        $last = Payment::create(['sales_order_id' => $order->id, 'payment_date' => '2026-02-01']);
        $other = Payment::create(['sales_order_id' => 99, 'payment_date' => '2026-03-01']);
        (new DevSalesOrderList())->deleteLastPayment($order->id);
        $this->assertNull($last->fresh());
        foreach ([$old, $first, $other] as $payment) {
            $this->assertNotNull($payment->fresh());
        }
    }

    public function test_delete_last_payment_handles_empty_history(): void
    {
        $order = SalesOrder::create([]);
        (new DevSalesOrderList())->deleteLastPayment($order->id);
        $this->assertSame(0, Payment::count());
        $this->assertNotNull($order->fresh());
    }
}
