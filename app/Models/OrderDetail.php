<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $table = 'orden_detalle';
    protected $fillable = [
        'orden_id', 
        'producto_id', 
        'cantidad', 
        'precio_unitario',
        'subtotal'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'orden_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'producto_id');
    }
}
