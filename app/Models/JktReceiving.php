<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JktReceiving extends Model
{
    use HasFactory;

    protected $table = 'jkt_receiving';

    protected $fillable = [
        'product_id',
        'product_name',
        'product_upc',
        'description',
        'packing_label_id',
        'packing_label_item_id',
        'received_at',
        'received_by',
        'created_by',
        'updated_by',
    ];

    // Define the relationship to PackingLabel
    public function packingLabel()
    {
        return $this->belongsTo(PackingLabel::class, 'packing_label_id');
    }

    // Define the relationship to PackingLabelItem
    public function packingLabelItem()
    {
        return $this->belongsTo(PackingLabelItem::class, 'packing_label_item_id');
    }
}
