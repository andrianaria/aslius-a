<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PullingStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'product_upc',
        'received_at',
        'received_by',
        'sales_order_id',
        'sales_order_item_id',
        'pulling_stock_label',
        'created_by',
        'updated_by',
        'jkt_receiving_id',
    ];

    protected $dates = [
        'received_at',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Define the relationship with SalesOrder
    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id', 'id');
    }

    // Define the relationship with SalesOrderItem
    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItem::class, 'sales_order_item_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'received_by', 'id');
    }

    public function jktReceiving()
    {
        return $this->belongsTo(JktReceiving::class, 'jkt_receiving_id');
    }
    // Additional methods or custom logic can be added here.
}
