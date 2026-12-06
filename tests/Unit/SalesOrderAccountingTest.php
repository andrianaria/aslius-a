<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\MasterDeposit;
use App\Models\Payment;
use App\Models\SalesOrder;
use App\Models\SalesRefund;
use Tests\Support\BusinessTestCase;

class SalesOrderAccountingTest extends BusinessTestCase
{
    public static function balances(): array
    {
        return ['unpaid' => [1000, 0, 0, 1000], 'partial' => [1000, 400, 0, 600],
            'paid' => [1000, 1000, 0, 0], 'overpaid' => [1000, 1200, 0, -200],
            'refunded' => [1000, 1000, 200, 200], 'fractional' => [100.5, 50.25, 0, 50.25]];
    }

    /** @dataProvider balances */
    public function test_bill_balance(float $total, float $payment, float $refund, float $remaining): void
    {
        $order = SalesOrder::create(['total_amount' => $total]);
        Payment::create(['sales_order_id' => $order->id, 'amount' => $payment]);
        SalesRefund::create(['sales_order_id' => $order->id, 'amount' => $refund]);
        $this->assertEqualsWithDelta($remaining, $order->remainingBill(), 0.001);
        $this->assertEqualsWithDelta($payment - $refund, $order->totalPayments(), 0.001);
    }

    public function test_payment_categories_do_not_mix_deposit_downpayment_and_regular_payment(): void
    {
        $order = SalesOrder::create(['total_amount' => 1000]);
        foreach ([[200, true, false], [100, true, true], [300, false, false], [50, false, true]] as [$amount, $dp, $deposit]) {
            Payment::create(['sales_order_id' => $order->id, 'amount' => $amount, 'is_dp' => $dp, 'is_deposit' => $deposit]);
        }
        SalesRefund::create(['sales_order_id' => $order->id, 'amount' => 25, 'is_deposit' => false]);
        SalesRefund::create(['sales_order_id' => $order->id, 'amount' => 10, 'is_deposit' => true]);
        $this->assertEquals(200, $order->totalDownPaymentNotDeposit());
        $this->assertEquals(275, $order->totalPaymentNotDepositAndNotDP());
        $this->assertEquals(150, $order->totalDeposit());
    }

    public function test_other_orders_payments_are_excluded(): void
    {
        $order = SalesOrder::create(['total_amount' => 1000]);
        $other = SalesOrder::create(['total_amount' => 500]);
        Payment::create(['sales_order_id' => $other->id, 'amount' => 500]);
        $this->assertEquals(0, $order->totalPayments());
        $this->assertEquals(1000, $order->remainingBill());
    }

    public function test_customer_without_deposit_has_zero_balance(): void
    {
        $customer = Customer::create(['name' => 'Test']);
        $this->assertEquals(0, $customer->getDepositBalance());
    }

    public function test_customer_deposit_balance_is_scoped_to_customer(): void
    {
        $customer = Customer::create(['name' => 'Test']);
        MasterDeposit::create(['customer_id' => $customer->id, 'balance' => 125.5]);
        MasterDeposit::create(['customer_id' => 99, 'balance' => 999]);
        $this->assertEquals(125.5, $customer->getDepositBalance());
    }
}
