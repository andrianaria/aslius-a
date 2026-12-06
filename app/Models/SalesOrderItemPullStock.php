<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderItemPullStock extends Model
{
    use HasFactory;

    protected $table = 'sales_order_item_pull_stock';

    protected $fillable = [
        'sales_order_item_id',
        'jkt_receiving_id',
        'pulling_stock_id',
        'packing_label_item_id',
        'created_by',
    ];

    /**
     * Get the sales order item that owns the pull stock.
     */
    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItem::class);
    }

    /**
     * Get the JKT receiving that owns the pull stock.
     */
    public function jktReceiving()
    {
        return $this->belongsTo(JktReceiving::class);
    }

    /**
     * Get the pulling stock that owns the pull stock.
     */
    public function pullingStock()
    {
        return $this->belongsTo(PullingStock::class);
    }

    /**
     * Get the packing label item that owns the pull stock.
     */
    public function packingLabelItem()
    {
        return $this->belongsTo(PackingLabelItem::class);
    }
}
