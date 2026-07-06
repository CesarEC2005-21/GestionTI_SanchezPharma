<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageContact extends Model
{
    use HasFactory;

    protected $table = 'mensajes_contacto';

    protected $fillable = [
        'nombre',
        'correo',
        'asunto',
        'mensaje',
        'sede_id',
        'fecha',
        'mostrar_publico',
        'titulo_publico'
    ];

    public $timestamps = true;

    protected $casts = [
        'fecha' => 'datetime',
    ];

    // Relación con la Sede
    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}
