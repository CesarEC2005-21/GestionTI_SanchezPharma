<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'pagos';
    protected $fillable = [
        'orden_id',
        'metodo_pago',
        'monto',
        'confirmado',
        'numero_transaccion',
        'numero_tarjeta',
        'fecha_expiracion',
        'codigo_seguridad',
        'fecha_transaccion',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'fecha_transaccion' => 'date',
        'confirmado' => 'boolean',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'orden_id');
    }
}
