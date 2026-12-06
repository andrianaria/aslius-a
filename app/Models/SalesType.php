<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'merchant_id',
        'created_by',
        'updated_by'
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
