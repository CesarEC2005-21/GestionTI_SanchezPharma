<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $table = 'productos'; // El nombre de la tabla real

    protected $fillable = [
        'categoria_id',
        'nombre',
        'slug',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'activo',
        'destacado'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relación con la categoría
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImagenUrlAttribute(): ?string
    {
        if ($this->imagen) {
            return asset('storage/' . $this->imagen);
        }
        return null;
    }

    // MUTADOR: Genera y asegura unicidad del slug automáticamente al asignar nombre
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = $value;

        // Solo genera el slug si el nombre cambia o si el slug está vacío
        if (!isset($this->attributes['slug']) || $this->isDirty('nombre')) {
            $slug = Str::slug($value);
            $original_slug = $slug;
            $i = 2;
            // Si es nuevo, $this->id es null. Si edita, se ignora el propio id
            while (
                static::where('slug', $slug)
                ->where('id', '!=', $this->id ?? 0)
                ->exists()
            ) {
                $slug = $original_slug . '-' . $i;
                $i++;
            }
            $this->attributes['slug'] = $slug;
        }
    }

    // Relación con las valoraciones
    public function valoraciones()
    {
        return $this->hasMany(Valoracion::class, 'producto_id');
    }

    // Método para calcular el promedio de calificaciones
    public function promedioCalificaciones()
    {
        return $this->valoraciones()->avg('calificacion') ?? 0;
    }

    // Método para contar las valoraciones
    public function contarValoraciones()
    {
        return $this->valoraciones()->count();
    }

    // Verificar si el producto está asociado a algún detalle de orden
    public function detallesOrden()
    {
        return $this->hasMany(OrderDetail::class, 'producto_id');
    }
}
