<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackingLabel extends Model
{
    protected $table = 'packing_labels';
    protected $fillable = [
        'packing_label_number',
        'remarks',
        'shipping_tracking_number',
        'logistics_name',
        'shipping_price',
        'status,',
        'is_received',
        'jkt_stock',
        'created_by',
        'updated_by',
        'subtotal_cogs',
        'total_tax',
        'total_cogs',
        'total_us_price',
        'is_paid',
        'paid_at',
        'paid_by',
        'conversion_rate',
        'total_price_in_idr',
        'total_weight',
        'total_box',
        'shipping_date',
        'shipping_address',
        'eta'
        // Add other fillable fields
    ];

    public function packingLabelItems()
    {
        return $this->hasMany(PackingLabelItem::class, 'packing_label_id', 'id')
            ->orderByRaw('id DESC');
    }

    // Add relationships or other methods as needed
}
