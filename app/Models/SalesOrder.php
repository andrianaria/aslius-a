<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'event_id',
        'sales_order_number',
        'sales_type_id',
        'status',
        'address',
        'phone_number',
        'is_shipped',
        'shipped_at',
        'shipping_price',
        'total_amount',
        'logistics',
        'delivery_status',
        'tracking_id',
        'is_paid',
        'paid_at',
        'received_at',
        'is_canceled',
        'canceled_at',
        'canceled_reason',
        'is_installment',
        'installment',
        'due_date',
        'created_at',
        'created_by',
        'is_printed',
        'updated_by',
        'order_date',
        'insurance',
        'is_confirmed_paid'
    ];

    // Define relationships as per your schema

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function salesType()
    {
        return $this->belongsTo(SalesType::class);
    }

    // Define the one-to-many relationship with SalesOrderItem
    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class, 'sales_order_id')
            ->with('product');
    }

    // Define the one-to-many relationship with SalesOrderItem
    public function salesOrderItemsWithoutCanceled()
    {
        return $this->hasMany(SalesOrderItem::class, 'sales_order_id')
            ->where('is_canceled', false)
            ->with('product');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'sales_order_id');
    }

    public function refunds()
    {
        return $this->hasMany(SalesRefund::class, 'sales_order_id');
    }

    public function isRefunded()
    {
        return SalesRefund::where('sales_order_id', $this->id)
            ->orderBy('refunded_at', 'asc')
            ->limit(1)
            ->value('is_refunded') === 1;
    }

    public function isDpConfirmed()
    {
        return Payment::where('sales_order_id', $this->id)
            ->where('is_dp', true)
            ->orderBy('payment_date', 'asc')
            ->limit(1)
            ->value('is_confirmed') === 1;
    }

    public function totalPayments()
    {
        $payments = $this->payments()->sum('amount');
        $refunds = $this->refunds()->sum('amount');

        return $payments - $refunds;
    }

    public function totalDownPaymentNotDeposit()
    {
        return $this->payments()
            ->where('is_dp', true)
            ->where('is_deposit', false)
            ->sum('amount');
    }

    public function totalPaymentNotDepositAndNotDP()
    {
        $payments = $this->payments()
            ->where('is_dp', false)
            ->where('is_deposit', false)
            ->sum('amount');

        $refunds = $this->refunds()
            ->where('is_deposit', false)
            ->sum('amount');

        return $payments - $refunds;
    }

    public function totalDeposit()
    {
        $payments = $this->payments()
            ->where('is_deposit', true)
            ->sum('amount');
        return $payments;
    }

    public function remainingBill()
    {
        return $this->total_amount - $this->totalPayments();
    }
}
