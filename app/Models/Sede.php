<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sede extends Model
{
    protected $table = 'sedes';

    protected $fillable = [
        'nombre',
        'direccion',
        'latitud',
        'longitud',
        'telefono',
        'estado',
    ];

    protected $casts = [
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
        'estado' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Constantes para estados
    public const ESTADO_ABIERTO = 'abierto';
    public const ESTADO_CERRADO = 'cerrado';

    /**
     * Relación con órdenes
     */
    public function ordenes(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relación con mensajes de contacto
     */
    public function mensajesContacto(): HasMany
    {
        return $this->hasMany(MessageContact::class);
    }

    /**
     * Obtener los estados disponibles
     */
    public static function getEstados(): array
    {
        return [
            self::ESTADO_ABIERTO => 'Abierto',
            self::ESTADO_CERRADO => 'Cerrado',
        ];
    }

    /**
     * Verificar si la sede está abierta
     */
    public function estaAbierta(): bool
    {
        return $this->estado === self::ESTADO_ABIERTO;
    }

    /**
     * Obtener coordenadas como array
     */
    public function getCoordenadas(): array
    {
        return [
            'latitud' => $this->latitud,
            'longitud' => $this->longitud
        ];
    }

    /**
     * Verificar si tiene coordenadas
     */
    public function tieneCoordenadas(): bool
    {
        return !is_null($this->latitud) && !is_null($this->longitud);
    }

}
