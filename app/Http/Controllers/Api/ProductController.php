<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Listar todos los productos (para la app móvil).
     */
    public function index()
    {
        $products = Product::with('categoria')
            ->where('activo', true)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $products
        ]);
    }

    /**
     * Obtener detalle de un producto.
     */
    public function show($id)
    {
        $product = Product::with('categoria')->find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Producto no encontrado.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $product
        ]);
    }

    /**
     * Listar categorías.
     */
    public function categories()
    {
        $categories = Category::all();

        return response()->json([
            'status' => 'success',
            'data' => $categories
        ]);
    }

    /**
     * Buscar productos.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $products = Product::with('categoria')
            ->where('activo', true)
            ->where('nombre', 'like', "%{$query}%")
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $products
        ]);
    }
}
