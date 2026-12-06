<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'merchant_id', 'created_by',
        'updated_by'
    ];

    // Define the relationship with the 'payments' table
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
