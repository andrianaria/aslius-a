<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'master_deposit_id',
        'sales_order_id',
        'type',
        'source',
        'description',
        'amount',
        'balance_after',
        'created_by',
        'updated_by'
    ];

    public function masterDeposit()
    {
        return $this->belongsTo(MasterDeposit::class);
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }
}
