<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date',
        'merchant_id',
        'is_active',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function orders()
    {
        return $this->hasMany(SalesOrder::class, 'event_id');
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
