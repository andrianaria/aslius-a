<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovementLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'destination_warehouse_id',
        'product_id',
        'quantity',
        'status',
        'remarks',
        'created_at',
        'created_by',
        'updated_by'
    ];

    // Define the relationship with the source warehouse
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    // Define the relationship with the destination warehouse
    public function destinationWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'destination_warehouse_id');
    }

    // Define the relationship with the product
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Other methods or relationships as needed
}
