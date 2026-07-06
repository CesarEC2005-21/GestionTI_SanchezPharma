<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SalesExport;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function salesReports(Request $request)
    {
        $query = Order::with(['user', 'pago'])
            ->where('estado', 'completado')
            ->orderBy('fecha_completado', 'desc'); // Ordenar por fecha de completado

        // Filtros
        if ($request->filled('year')) {
            $query->whereYear('fecha_completado', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('fecha_completado', $request->month);
        }

        if ($request->filled('day')) {
            $query->whereDay('fecha_completado', $request->day);
        }

        if ($request->filled('customer')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%');
            });
        }

        $orders = $query->paginate(10);

        // Totales
        $dailyTotal = Order::where('estado', 'completado')
            ->whereDate('fecha_completado', Carbon::today())
            ->sum('total');

        $monthlyTotal = Order::where('estado', 'completado')
            ->whereMonth('fecha_completado', Carbon::now()->month)
            ->sum('total');

        $yearlyTotal = Order::where('estado', 'completado')
            ->whereYear('fecha_completado', Carbon::now()->year)
            ->sum('total');

        return view('admin.reports.sales', compact(
            'orders',
            'dailyTotal',
            'monthlyTotal',
            'yearlyTotal'
        ));
    }

public function salesByPeriod(Request $request)
{
    $query = Order::where('estado', 'completado');
    
    // Aplicar filtros temporales
    if ($request->filled('year')) {
        $query->whereYear('fecha_completado', $request->year);
    }
    
    if ($request->filled('month')) {
        $query->whereMonth('fecha_completado', $request->month);
    }
    
    if ($request->filled('day')) {
        $query->whereDay('fecha_completado', $request->day);
    }
    
    // Filtro por cliente (cambia la agrupación)
    if ($request->filled('customer')) {
        $customerName = $request->customer;
        $query->whereHas('user', function($q) use ($customerName) {
            $q->where('name', 'like', '%'.$customerName.'%');
        });
        
        // Agrupar por cliente cuando se aplica este filtro
        return $query->with('user')
            ->select(
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as count'),
                DB::raw('user_id'),
                DB::raw('MAX(users.name) as customer_name')
            )
            ->join('users', 'users.id', '=', 'ordenes.user_id')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'total' => $item->total,
                    'count' => $item->count,
                    'period' => $item->customer_name
                ];
            });
    }

    // Agrupación temporal por defecto
    $groupFormat = "'%Y-%m'"; // Agrupa por año-mes
    
    if ($request->filled('month') && !$request->filled('day')) {
        $groupFormat = "'%Y-%m-%d'"; // Agrupa por día
    } else if ($request->filled('day')) {
        $groupFormat = "'%Y-%m-%d %H'"; // Agrupa por hora
    }

    return $query->select(
            DB::raw('SUM(total) as total'),
            DB::raw('COUNT(*) as count'),
            DB::raw("DATE_FORMAT(fecha_completado, $groupFormat) as period")
        )
        ->groupBy('period')
        ->orderBy('period', 'desc')
        ->limit(12)
        ->get();
}

    public function exportSales(Request $request)
    {
        return Excel::download(
            new SalesExport(
                $request->year,
                $request->month,
                $request->day,
                $request->customer
            ),
            'ventas_' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
