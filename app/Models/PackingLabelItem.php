<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackingLabelItem extends Model
{
    protected $table = 'packing_label_items';
    protected $fillable = [
        'product_id',
        'product_name',
        'product_upc',
        'box',
        'quantity',
        'remarks',
        'packing_label_id',
        'stock_received',
        'jkt_received',
        'created_by',
        'updated_by',
        'subtotal_cogs',
        'total_tax',
        'total_cogs',
        'total_us_price',
        'purchase_order_item_id',
        'subtotal_cogs_in_idr',
        'total_tax_in_idr',
        'total_cogs_in_idr',
        'total_us_price_in_idr'
        // Add other fillable fields
    ];

    public function packingLabel()
    {
        return $this->belongsTo(PackingLabel::class, 'packing_label_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Add relationships or other methods as needed
}
