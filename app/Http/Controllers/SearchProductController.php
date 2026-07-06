<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchProductController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->input('q');

        $products = Product::with(['categoria:id,id,slug'])
            ->select('id', 'nombre', 'slug', 'precio', 'imagen', 'categoria_id')
            ->where('slug', 'LIKE', "%{$q}%")
            ->orWhere('nombre', 'LIKE', "%{$q}%")
            ->orWhereHas('categoria', function($query) use ($q) {
                $query->where('nombre', 'LIKE', "%{$q}%")
                    ->orWhere('slug', 'LIKE', "%{$q}%");
            })
            ->take(10)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'nombre' => $product->nombre,
                    'slug' => $product->slug,
                    'precio' => $product->precio,
                    'imagen' => $product->imagen_url, // Usa el accessor definido
                    'categoria' => [
                        'slug' => $product->categoria->slug ?? null
                    ]
                ];
            });

        return response()->json($products);
    }
}
