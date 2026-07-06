<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $table = 'categorias'; // Porque la tabla se llama 'categorias'

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // RELACIÓN: Una categoría tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Product::class, 'categoria_id');
    }

    // MUTADOR: Genera y asegura unicidad del slug automáticamente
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
}
