<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderItemLog extends Model
{
    use HasFactory;

    protected $table = 'sales_order_item_logs'; // Set the table name if it's different from the model's name

    protected $fillable = [
        'sales_order_id',
        'sales_order_item_id',
        'product_id',
        'action',
        'reason',
        'user_id',
    ];

    // Define the relationships
    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItem::class, 'sales_order_item_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
