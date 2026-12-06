<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackingListLog extends Model
{
    use HasFactory;

    protected $table = 'packing_list_log';

    protected $fillable = [
        'packing_label_id',
        'product_id',
        'purchase_order_item_id',
        'action',
        'quantity',
        'us_price_tag',
        'total_cogs',
        'total_tax',
        'buying_total',
    ];

    public function packingLabel()
    {
        return $this->belongsTo(PackingLabel::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }
}
