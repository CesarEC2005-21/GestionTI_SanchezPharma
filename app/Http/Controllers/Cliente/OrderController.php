<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.product', 'pago', 'sede'])
            ->where('user_id', Auth::id())
            ->orderBy('fecha', 'desc')
            ->paginate(10);

        return view('client.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.product', 'pago', 'sede']);

        return view('client.orderDetail', compact('order'));
    }

public function cancel(Request $request, Order $order)
{
    if ($order->user_id !== Auth::id()) {
        abort(403);
    }

    // Validar el estado de la orden
    if ($order->estado === 'enviado') {
        return back()->with('error', 'No puedes cancelar una orden que ya ha sido enviada.');
    }

    if ($order->estado === 'cancelado') {
        return back()->with('error', 'Esta orden ya está cancelada.');
    }

    DB::beginTransaction();

    try {
        // 1. Restaurar el stock de todos los productos
        $order->restoreStock();

        // 2. Actualizar el estado a cancelado y guardar fecha
        $order->estado = 'cancelado';
        $order->fecha_cancelacion = now();
        $order->save();

        // 3. Registrar en el historial
        if (class_exists('App\Models\OrderHistory')) {
            OrderHistory::create([
                'orden_id' => $order->id,
                'estado_anterior' => $order->getOriginal('estado'),
                'estado_nuevo' => 'cancelado',
                'comentario' => 'Cancelado por el cliente'
            ]);
        }

        DB::commit();

        // Mensaje diferente según el estado anterior
        if ($order->getOriginal('estado') === 'pagado') {
            return back()->with('success', 'Orden cancelada. Su reembolso se realizará en un plazo de 3-5 días hábiles.');
        }

        return back()->with('success', 'Orden cancelada con éxito.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error al cancelar la orden: '.$e->getMessage());
    }
}

}
