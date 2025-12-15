<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
    'seller_id',
    'name',
    'price',
    'weight',
    'stock',
    'image',
    'description'
];

    public function seller()
    {
         return $this->belongsTo(User::class, 'seller_id');
    }
}
