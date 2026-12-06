<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $table = 'purchase_orders';

    protected $dates = ['received_at', 'created_at', 'updated_at'];

    protected $fillable = [
        'order_number',
        'status',
        'total_amount',
        'is_paid',
        'paid_at',
        'is_canceled',
        'canceled_at',
        'canceled_reason',
        'received_at',
        'merchant_id',
        'event_id',
        'shipping_price',
        'products_amount',
        'warehouse_id',
        'is_published',
        'created_by',
        'updated_by'
    ];


    // Define the one-to-many relationship with SalesOrderItem
    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class, 'purchase_order_id')->with('product');;
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function deleteWithItems()
    {
        // Delete associated purchase order items
        $this->purchaseOrderItems()->delete();

        // Delete the purchase order itself
        $this->delete();
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
