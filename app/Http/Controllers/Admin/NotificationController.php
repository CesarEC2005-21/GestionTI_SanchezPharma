<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(Request $request)
    {
        // Marcar pedidos como vistos
        Order::whereIn('estado', ['pendiente', 'pagado'])
            ->whereNull('viewed_at')
            ->update(['viewed_at' => now()]);
            
        return response()->json(['success' => true]);
    }
}
