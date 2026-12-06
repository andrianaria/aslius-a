<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterDeposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'total_in',
        'total_out',
        'balance',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function transactions()
    {
        return $this->hasMany(DepositTransaction::class);
    }
}
