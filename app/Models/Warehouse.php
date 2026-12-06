<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'name',
        'slug',
        'address',
        'pic_name',
        'phone',
        'created_by',
        'updated_by'
    ];

    // Define the relationship between Warehouse and StockMovementLog
    public function stockMovementLogs()
    {
        return $this->hasMany(StockMovementLog::class, 'warehouse_id');
    }

    // Define the relationship for destination warehouse in StockMovementLog
    public function destinationWarehouse()
    {
        return $this->hasMany(StockMovementLog::class, 'destination_warehouse_id');
    }

    // Define the relationship with Merchant
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
