<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity'
    ];

    protected $appends = ['subtotal'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productIncludingTrashed()
    {
        return $this->belongsTo(Product::class,'product_id')->withTrashed();
    }

    protected function subtotal(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->productIncludingTrashed->price * $this->quantity
        );
    }
}
