<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_order_id', // Reference to the Sales Order
        'proof_of_payment_url',
        'amount',
        'payment_date',
        'account_name',
        'account_number',
        'is_dp',
        'is_confirmed',
        'is_deposit',
        'confirmed_by',
        'confirmed_at',
        'created_by',
        'updated_by',
        'remarks',
        'deposit_amount'
    ];

    protected $casts = [
        'payment_date' => 'datetime'
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class, 'payment_type_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
