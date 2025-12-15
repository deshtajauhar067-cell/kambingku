<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'buyer_id',
        'seller_id',
        'product_id',
        'qty',
        'total_price',
        'status',
        'payment_method',
        'payment_proof',

         // SHIPPING
    'shipping_name',
    'shipping_phone',
    'shipping_address',
    'shipping_city',
    'shipping_province',
    'shipping_postal_code',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
