<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Establecer el idioma de Carbon a español
        \Carbon\Carbon::setLocale('es');

        // Compartir las categorías con la vista del header
        view()->composer('layouts.header', function ($view) {
            $view->with('categorias', Category::all());
        });

        View::composer('templates.appAdmin', function ($view) {
            $newOrders = Order::whereIn('estado', ['pendiente', 'pagado', 'enviado'])
                ->whereNull('viewed_at')
                ->count();

            $lowStockProducts = Product::where('activo', true)
                ->where('stock', '<=', 10)
                ->where('stock', '>', 0)
                ->count();

            $outOfStockProducts = Product::where('activo', true)
                ->where('stock', '<=', 0)
                ->count();

            $view->with([
                'newOrders' => $newOrders,
                'lowStockProducts' => $lowStockProducts,
                'outOfStockProducts' => $outOfStockProducts,
                'totalNotifications' => $newOrders + $lowStockProducts + $outOfStockProducts
            ]);
        });
    }
}
