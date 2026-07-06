<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Product $product)
    {
        $user = Auth::user();

        // Solo permitir si está autenticado
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Debes iniciar sesión o registrarte para agregar productos al carrito.',
                'login_url' => route('login'),
                'register_url' => route('register'),
            ]);
        }

        // Obtener o crear el carrito solo para el usuario logueado
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // Verificar si el producto ya está en el carrito
        $existingItem = $cart->items()->where('producto_id', $product->id)->first();

        if ($existingItem) {
            $existingItem->increment('cantidad');
        } else {
            $cart->items()->create([
                'producto_id' => $product->id,
                'cantidad' => 1
            ]);
        }

        $cartCount = $cart->items()->sum('cantidad');

        return response()->json([
            'success' => true,
            'cartCount' => $cartCount,
            'message' => 'Producto agregado al carrito'
        ]);
    }
    
    public function content()
    {
        $user = Auth::user();

        // Si no hay usuario autenticado, retorna carrito vacío
        if (!$user) {
            return response()->json([
                'items' => [],
                'subtotal' => 0,
                'igv' => 0,
                'total' => 0,
                'isAuthenticated' => false,
                'cartCount' => 0
            ]);
        }

        $cart = Cart::with(['items.product'])->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'items' => [],
                'subtotal' => 0,
                'igv' => 0,
                'total' => 0,
                'isAuthenticated' => true,
                'cartCount' => 0
            ]);
        }

        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product->id,
                'name' => $item->product->nombre,
                'price' => $item->product->precio,
                'quantity' => $item->cantidad,
                'image' => $item->product->imagen_url ?? asset('images/default-product.png'),
                'subtotal' => $item->subtotal,
            ];
        });

        $total = $cart->total; // el total ya incluye IGV
        $igv = $total * 18 / 118; // desglosar IGV incluido
        $subtotal = $total - $igv;

        return response()->json([
            'items' => $items,
            'subtotal' => $subtotal,
            'igv' => $igv,
            'total' => $total,
            'isAuthenticated' => true,
            'cartCount' => $cart->items->sum('cantidad')
        ]);
    }

    public function update(CartItem $item, Request $request)
    {
        $action = $request->input('action');

        if ($action === 'increase') {
            $item->increment('cantidad');
        } elseif ($action === 'decrease' && $item->cantidad > 1) {
            $item->decrement('cantidad');
        }

        $cart = $item->cart;
        $cartCount = $cart->items()->sum('cantidad');

        return response()->json([
            'success' => true,
            'cartCount' => $cartCount
        ]);
    }

    public function remove(CartItem $item)
    {
        $cart = $item->cart;
        $item->delete();

        $cartCount = $cart->items()->sum('cantidad');

        return response()->json([
            'success' => true,
            'cartCount' => $cartCount
        ]);
    }

    public function mycart()
    {
        $user = Auth::user();

        // Si no está logueado, mándalo al login (opcional, puedes redirigir al catálogo si prefieres)
        if (!$user) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para ver tu carrito.');
        }

        $cart = Cart::with(['items.product'])->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('catalogo')->with('error', 'Tu carrito está vacío');
        }

        return view('client.mycart', compact('cart'));
    }

    public function partial()
    {
        $user = Auth::user();

        // Si no está logueado, devuelve vista vacía o mensaje personalizado
        if (!$user) {
            // Puedes devolver un partial que diga "Debes iniciar sesión para ver el carrito"
            $cart = null;
            return view('client.cart_partial', compact('cart'));
        }

        $cart = Cart::with(['items.product'])->where('user_id', $user->id)->first();
        return view('client.cart_partial', compact('cart'));
    }
}
