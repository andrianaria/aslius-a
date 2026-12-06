<?php

// app/Models/SalesRefund.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesRefund extends Model
{
    use HasFactory;

    protected $table = 'sales_refunds';

    protected $fillable = [
        'sales_order_id',
        'customer_id',
        'is_refunded',
        'is_deposit',
        'refunded_at',
        'proof_of_refund_url',
        'amount',
        'created_by',
        'updated_by',
        'remarks',
        'deposit_amount'
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
