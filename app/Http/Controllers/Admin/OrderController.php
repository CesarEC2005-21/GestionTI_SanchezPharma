<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $status = request('status');
        $search = request('search');
        $fecha = request('fecha');

        $query = Order::with(['user', 'sede', 'items.product'])
            ->orderBy('fecha', 'desc');

        // Filtro por estado
        if ($status && in_array($status, ['pendiente', 'pagado', 'enviado', 'completado', 'cancelado'])) {
            $query->where('estado', $status);
        }

        // Filtro por búsqueda
        if ($search) {
            $query->where(function ($q) use ($search) {
                // Buscar por cliente
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('dni', 'like', "%{$search}%");
                });

                // O buscar por fecha exacta (formato YYYY-MM-DD)
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('fecha', $search);
                }
            });
        }

        if ($fecha) {
            $query->whereDate('fecha', $fecha);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(string $id)
    {
        $order = Order::with(['user', 'sede', 'items.product', 'pago', 'history'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,pagado,enviado,completado,cancelado',
            'comentario' => 'nullable|string|max:500'
        ]);

        $order = Order::findOrFail($id);
        $previousStatus = $order->estado;
        $newStatus = $request->estado;

        // Validar transición de estado
        $allowedTransitions = $this->getAllowedTransitions($previousStatus);
        if (!in_array($newStatus, $allowedTransitions)) {
            return back()->with('error', 'Transición no permitida: No se puede cambiar de ' . $previousStatus . ' a ' . $newStatus);
        }

        DB::beginTransaction();

        try {
            // Actualizar el estado de la orden
            $order->estado = $newStatus;

            // Establecer fechas según el estado
            switch ($newStatus) {
                case 'enviado':
                    $order->fecha_envio = now();
                    break;
                case 'cancelado':
                    $order->fecha_cancelacion = now();
                    $order->restoreStock();
                    break;
                case 'completado':
                    $order->fecha_completado = now();
                    // Si no tenía fecha de envío, establecerla también
                    if (!$order->fecha_envio) {
                        $order->fecha_envio = now();
                    }
                    break;
            }

            $order->save();

            // Registrar en el historial
            OrderHistory::create([
                'orden_id' => $order->id,
                'estado_anterior' => $previousStatus,
                'estado_nuevo' => $newStatus,
                'comentario' => $request->comentario
            ]);

            DB::commit();

            return back()->with('success', 'Estado de la orden actualizado a ' . $newStatus . ' correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al actualizar el estado: ' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        $order = Order::with(['pago', 'history', 'items'])->findOrFail($id);

        // Solo permitir eliminar órdenes canceladas
        if ($order->estado !== 'cancelado') {
            return back()->with('error', 'Solo se pueden eliminar órdenes en estado cancelado');
        }

        DB::beginTransaction();

        try {
            // Primero eliminar manualmente los pagos si es necesario
            if ($order->pago) {
                $order->pago()->delete();
            }

            // Eliminar el historial
            $order->history()->delete();

            // Eliminar los items (ya tiene cascadeOnDelete)

            // Finalmente eliminar la orden
            $order->delete();

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Orden cancelada eliminada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar la orden: ' . $e->getMessage());
        }
    }


    protected function getAllowedTransitions($currentStatus)
    {
        $transitions = [
            'pendiente' => ['pagado'], // Solo a pagado desde pendiente
            'pagado' => ['enviado', 'completado'], // A enviado o directamente a completado
            'enviado' => ['completado', 'cancelado'], // A completado o cancelado
            'completado' => [], // No se permiten cambios
            'cancelado' => [] // No se permiten cambios
        ];

        return $transitions[$currentStatus] ?? [];
    }
}
