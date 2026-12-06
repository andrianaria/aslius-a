<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use HasFactory;

    protected $table = 'merchants';

    protected $fillable = [
        'name',
        'address',
        'email',
        'pic_name',
        'phone',
        'allow_registration',
        'created_by',
        'updated_by'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
