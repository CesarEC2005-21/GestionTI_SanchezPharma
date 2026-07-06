<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Valoracion extends Model
{
    use HasFactory;

    protected $table = 'valoraciones';

    protected $fillable = [
        'producto_id',
        'user_id',
        'calificacion',
        'comentario',
        'fecha'
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    // Relación con el producto
    public function producto()
    {
        return $this->belongsTo(Product::class, 'producto_id');
    }

    // Relación con el usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
