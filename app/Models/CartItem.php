<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $table = 'carrito_items';
    protected $fillable = ['carrito_id', 'producto_id', 'cantidad'];

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'carrito_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'producto_id');
    }

    public function getSubtotalAttribute()
    {
        return $this->cantidad * $this->product->precio;
    }
}
