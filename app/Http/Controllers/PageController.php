<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MessageContact;
use App\Models\Order;
use App\Models\Product;
use App\Models\Sede;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // =================================
    //CONTROLADOR DE RUTAS PUBLICAS
    public function home()
    {
        $testimonios = MessageContact::where('mostrar_publico', true)
            ->orderBy('fecha', 'desc')
            ->limit(6) // Limitar cantidad de testimonios
            ->get();

        $productos_destacados = Product::where('activo', true)
            ->where('destacado', true)
            ->take(10)
            ->get();

        return view('home', compact('testimonios', 'productos_destacados'));
    }

    public function nosotros()
    {
        return view('pages.nosotros');
    }

    public function servicios()
    {
        return view('pages.servicios');
    }

    public function catalogo()
    {
        // Trae todos los productos con su categoría asociada
        $productos = Product::with('categoria', 'valoraciones')->where('activo', true)->paginate(20);
        $categorias = Category::all();
        return view('pages.catalogo', compact('productos', 'categorias'));
    }

    public function catalogoCategoria($categoria)
    {
        // Busca la categoría por su slug
        $categoriaObj = Category::where('slug', $categoria)->firstOrFail();
        // Solo los productos de esa categoría
        $productos = Product::where('categoria_id', $categoriaObj->id)->where('activo', true)->paginate(20);
        $categorias = Category::all();
        return view('pages.catalogo_categoria', compact('categoriaObj', 'productos', 'categorias'));
    }

    public function detalleProducto($categoria, $slug)
    {
        // Busca la categoría primero
        $categoriaObj = Category::where('slug', $categoria)->firstOrFail();
        // Luego el producto por slug y por la categoría encontrada
        $producto = Product::where('slug', $slug)
            ->where('categoria_id', $categoriaObj->id)
            ->where('activo', true)
            ->firstOrFail();

        return view('pages.catalogo_detalle', compact('producto', 'categoriaObj'));
    }

    public function sedes()
    {
        $sedes = Sede::all();
        return view('pages.sedes', compact('sedes'));
    }
    // =================================

    // =================================
    //CONTROLADOR DE RUTAS PARA CLIENTES
    public function indexClient()
    {
        return view('client.homeClient');
    }

    public function orders()
    {
        return view('client.orders');
    }

    public function indexAdmin()
    {
        // Obtener el total de usuarios clientes
        $totalClientes = User::where('rol', 'cliente')->count();

        // Calcular el cambio porcentual respecto al día anterior
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $clientesAyer = User::where('rol', 'cliente')
            ->whereDate('created_at', '<', $today)
            ->count();

        $clienteChange = $this->calculatePercentageChange($totalClientes, $clientesAyer);

        // Obtener estadísticas de productos
        $totalProductos = Product::where('activo', true)->count();

        // Calcular cambio porcentual de productos
        $productsYesterday = Product::where('activo', true)
            ->whereDate('created_at', '<', $today)
            ->count();

        $productChange = $this->calculatePercentageChange($totalProductos, $productsYesterday);

        // Obtener estadísticas de pedidos
        $today = Carbon::today();

        // Pedidos de hoy excluyendo cancelados
        $ordersToday = Order::whereDate('created_at', $today)
            ->where('estado', '!=', 'cancelado')
            ->count();

        // Calcular cambio porcentual respecto a ayer
        $yesterdayOrders = Order::whereDate('created_at', Carbon::yesterday())
            ->where('estado', '!=', 'cancelado')
            ->count();

        $orderChange = $this->calculatePercentageChange($ordersToday, $yesterdayOrders);

        // Ganancias de hoy (solo pedidos completados)
        $today = Carbon::today();
        $dailyTotal = Order::where('estado', 'completado')
            ->whereDate('fecha_completado', $today)
            ->sum('total');

        // Ganancias de ayer para calcular el cambio
        $yesterdayTotal = Order::where('estado', 'completado')
            ->whereDate('fecha_completado', Carbon::yesterday())
            ->sum('total');

        // Calcular cambio porcentual
        $earningChange = $this->calculatePercentageChange($dailyTotal, $yesterdayTotal);
        $earningAmountChange = $dailyTotal - $yesterdayTotal;

        return view('admin.homeAdmin', [
            'totalClientes' => $totalClientes,
            'clienteChange' => $clienteChange,
            'totalProductos' => $totalProductos,
            'productChange' => $productChange,
            'ordersToday' => $ordersToday,
            'orderChange' => $orderChange,
            'dailyTotal' => $dailyTotal,
            'earningChange' => $earningChange,
            'earningAmountChange' => $earningAmountChange
        ]);
    }


    public function settings()
    {
        return view('admin.settings');
    }


    private function calculatePercentageChange($current, $previous)
    {
        if ($previous <= 0) {
            return 0;
        }
        return round(($current - $previous) / $previous * 100, 2);
    }
}
