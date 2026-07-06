<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Order extends Model
{
    use HasFactory;

    protected $table = 'ordenes';
    protected $fillable = [
        'user_id',
        'sede_id',
        'total',
        'estado',
        'shipping_name',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_zip_code',
        'shipping_phone',
        'shipping_email',
        'shipping_notes',
        'shipping_cost',
        'fecha_envio',
        'fecha_cancelacion',
        'fecha_completado'
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'fecha_envio' => 'datetime',
        'fecha_cancelacion' => 'datetime',
        'fecha_completado' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function items()
    {
        return $this->hasMany(OrderDetail::class, 'orden_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'orden_id');
    }

    public function pago()
    {
        return $this->hasOne(Payment::class, 'orden_id');
    }

    public function history()
    {
        return $this->hasMany(OrderHistory::class, 'orden_id');
    }

    public static function getStatusBadgeClass($status)
    {
        $classes = [
            'pendiente' => 'warning',
            'pagado' => 'info',
            'enviado' => 'primary',
            'completado' => 'success',
            'cancelado' => 'danger',
            'viewed_at' => 'datetime',
        ];

        return $classes[$status] ?? 'secondary';
    }

    public function scopePendingNotification($query)
    {
        return $query->whereNotIn('estado', ['completado', 'cancelado'])
            ->whereNull('viewed_at');
    }

    public function scopeWithStatus($query, $status)
    {
        return $query->where('estado', $status);
    }

    /**
     * Restaurar el stock de los productos asociados a la orden.
     */
    public function restoreStock()
    {
        foreach ($this->items as $item) {
            $product = Product::find($item->producto_id);
            if ($product) {
                $product->stock += $item->cantidad;
                $product->save();
            }
        }
    }
}
