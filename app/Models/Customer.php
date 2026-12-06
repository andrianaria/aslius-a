<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'address', 'bank_name', 'account_number', 'account_name', 'bank_branch', 'merchant_id', 'postal_code', 'shipping_fee', 'customer_id', 'city',
        'created_by',
        'updated_by'
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function masterDeposit()
    {
        return $this->hasOne(MasterDeposit::class);
    }

    public function getDepositBalance()
    {
        return $this->masterDeposit->balance ?? 0;
    }

    // App\Models\Customer.php
    public function salesOrders()
    {
        return $this->hasMany(\App\Models\SalesOrder::class, 'customer_id');
    }
}
