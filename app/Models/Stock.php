<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;
    protected $table = 'stocks';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'stock_in_hand',
        'stock_in_transit',
        'stock_needed',
        'safety_stock',
        'stock_expired',
        'stock_lost',
        'stock_rejected',
        'stock_broken',
        'stock_booked',
        'stock_released',
        'stock_expired',
        'remarks',
        'created_by',
        'updated_by'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
}
