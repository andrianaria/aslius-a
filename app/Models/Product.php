<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'barcode',
        'internal_barcode',
        'category_id',
        'brand_id',
        'color',
        'size',
        'description',
        'dimension',
        'currency',
        'purchase_price',
        'price_po',
        'price_live',
        'price_ig',
        'picture_url',
        'barcode_url',
        'is_active',
        'merchant_id',
        'picture_url',
        'barcode_url',
        'upc',
        'remarks',
        'created_by',
        'updated_by'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class)
            ->where('is_canceled', false);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
