<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    use HasFactory;

    protected $table = 'ordenes_historial';
    protected $fillable = [
        'orden_id',
        'estado_anterior',
        'estado_nuevo',
        'comentario'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'orden_id');
    }
}
