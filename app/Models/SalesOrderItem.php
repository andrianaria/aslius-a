<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderItem extends Model
{
    use HasFactory;

    protected $table = 'sales_order_items'; // Set the table name if it's different from the model's name

    protected $fillable = [
        'sales_order_id',
        'product_id',
        'quantity',
        'price',
        'total_amount',
        'stock_fulfilled',
        'is_fulfilled',
        'created_by',
        'updated_by',
        'notes',
        'is_canceled',
        'cancel_reason'
    ];

    // Define the relationships
    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function salesOrderItemPullStocks()
    {
        return $this->hasMany(SalesOrderItemPullStock::class);
    }
}
