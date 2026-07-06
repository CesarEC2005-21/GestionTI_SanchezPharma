<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Muestra el formulario de envío (Paso 1)
     */
    public function showCheckout()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('mycart')
                ->with('error', 'Tu carrito está vacío');
        }

        return view('client.checkout.step1', compact('cart'));
    }

    /**
     * Muestra el formulario de envío (Paso 2)
     */
    public function showShipping()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('mycart')
                ->with('error', 'Tu carrito está vacío');
        }

        // Retornamos la vista step2 (envío)
        return view('client.checkout.step2', compact('cart'));
    }

    /**
     * Guarda la información de envío y redirige al paso de pago (Paso 2)
     */
    public function saveShipping(Request $request)
    {
        $validated = $request->validate([
            'sede_id'        => 'nullable|exists:sedes,id',
            'name'           => 'required_without:sede_id|string|max:255',
            'address'        => 'required_without:sede_id|string|max:255',
            'city'           => 'required_without:sede_id|string|max:100',
            'state'          => 'required_without:sede_id|string|max:100',
            'zip_code'       => 'required_without:sede_id|string|max:20',
            'phone'          => 'required_without:sede_id|string|max:20',
            'email'          => 'required_without:sede_id|email|max:255',
            'shipping_notes' => 'nullable|string|max:500',
            'shipping_cost'  => 'required_without:sede_id|numeric|min:0',
        ]);

        $request->session()->put('shipping_data', $validated);
        return redirect()->route('checkout.payment');
    }

    /**
     * Muestra el formulario de pago
     */
    public function showPayment(Request $request)
    {
        if (! $request->session()->has('shipping_data')) {
            return redirect()->route('checkout');
        }

        $shippingData = $request->session()->get('shipping_data');
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
        $grandTotal = $cart->items->sum(fn($i) => $i->cantidad * $i->product->precio); // total con IGV incluido
        $igv        = round($grandTotal * 18 / 118, 2); // desglosa el IGV
        $subtotal   = round($grandTotal - $igv, 2);     // total sin IGV

        // Agregar costo de envío si es a domicilio
        if (empty($shippingData['sede_id']) && isset($shippingData['shipping_cost'])) {
            $grandTotal += $shippingData['shipping_cost'];
        }

        return view('client.checkout.step3', compact('cart', 'subtotal', 'igv', 'grandTotal', 'shippingData'));
    }

    /**
     * Procesa el pago, crea la orden, detalles, pago e historial
     */
    public function processPayment(Request $request)
    {
        // Validación común
        $validated = $request->validate([
            'payment_method' => 'required|in:efectivo,tarjeta,transferencia,yape,plin,paypal',
        ]);

        // Validaciones específicas por método
        $methodValidations = [
            'tarjeta' => [
                'card_number' => 'required|regex:/^[0-9\s]{16,19}$/',
                'card_expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\/([0-9]{2})$/'],
                'card_cvv' => 'required|regex:/^[0-9]{3,4}$/',
            ],
            'transferencia' => [
                'transferencia_numero' => 'required|string|min:8|max:20',
                'transferencia_fecha' => 'required|date',
            ],
            'yape' => [
                'yape_numero' => 'required|digits:8',
                'yape_codigo' => 'required|digits:3',
            ],
            'plin' => [
                'plin_numero' => 'required|digits:7',
            ],
            'paypal' => [
                'paypal_transaction' => 'required|string|min:10|max:20',
            ],
        ];

        if (isset($methodValidations[$validated['payment_method']])) {
            $request->validate($methodValidations[$validated['payment_method']]);
        }

        $shippingData = $request->session()->get('shipping_data');
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        // Verificar stock antes de proceder
        foreach ($cart->items as $item) {
            if ($item->cantidad > $item->product->stock) {
                return redirect()->route('checkout.cancel')
                    ->with('error', "Stock insuficiente para el producto: {$item->product->nombre}");
            }
        }

        $order = DB::transaction(function () use ($cart, $shippingData, $validated, $request) {
            $total = $cart->items->sum(fn($i) => $i->cantidad * $i->product->precio); // ya incluye IGV
            $igv = round($total * 18 / 118, 2); // desglosa
            $subtotal = round($total - $igv, 2);

            // Agregar costo de envío si es a domicilio
            if (empty($shippingData['sede_id'])) {
                $total += $shippingData['shipping_cost'];
            }

            // Determinar estado inicial
            // Determinar estado inicial
            $metodosPagoInmediato = ['tarjeta', 'yape', 'plin', 'paypal'];
            $initialStatus = in_array($validated['payment_method'], $metodosPagoInmediato)
                ? 'pagado'
                : 'pendiente';

            $pagoConfirmado = in_array($validated['payment_method'], $metodosPagoInmediato);

            $order = Order::create([
                'user_id' => Auth::id(),
                'sede_id' => $shippingData['sede_id'] ?? null,
                'total' => $total,
                'estado' => $initialStatus,
                'shipping_name' => $shippingData['name'] ?? null,
                'shipping_address' => $shippingData['address'] ?? null,
                'shipping_city' => $shippingData['city'] ?? null,
                'shipping_state' => $shippingData['state'] ?? null,
                'shipping_zip_code' => $shippingData['zip_code'] ?? null,
                'shipping_phone' => $shippingData['phone'] ?? null,
                'shipping_email' => $shippingData['email'] ?? null,
                'shipping_notes' => $shippingData['shipping_notes'] ?? null,
                'shipping_cost' => $shippingData['shipping_cost'] ?? null,
            ]);

            // Crear detalles y disminuir stock
            foreach ($cart->items as $item) {
                OrderDetail::create([
                    'orden_id' => $order->id,
                    'producto_id' => $item->producto_id,
                    'cantidad' => $item->cantidad,
                    'precio_unitario' => $item->product->precio,
                    'subtotal' => $item->cantidad * $item->product->precio,
                ]);
                // Disminuir stock
                $item->product->decrement('stock', $item->cantidad);
            }

            // Preparar datos de pago
            $paymentData = [
                'orden_id' => $order->id,
                'metodo_pago' => $validated['payment_method'],
                'monto' => $total,
                'confirmado' => $pagoConfirmado,
            ];
            // Agregar campos específicos según método
            switch ($validated['payment_method']) {
                case 'tarjeta':
                    $paymentData['numero_tarjeta'] = substr($request->card_number, -4);
                    $paymentData['fecha_expiracion'] = $request->card_expiry;
                    $paymentData['codigo_seguridad'] = $request->card_cvv;
                    break;
                case 'transferencia':
                    $paymentData['numero_transaccion'] = $request->transferencia_numero;
                    $paymentData['fecha_transaccion'] = $request->transferencia_fecha;
                    break;
                case 'yape':
                    $paymentData['numero_transaccion'] = $request->yape_numero;
                    $paymentData['codigo_seguridad'] = $request->yape_codigo;
                    break;
                case 'plin':
                    $paymentData['numero_transaccion'] = $request->plin_numero;
                    $paymentData['codigo_seguridad'] = $request->plin_codigo;
                    break;
                case 'paypal':
                    $paymentData['numero_transaccion'] = $request->paypal_transaction;
                    break;
            }

            Payment::create($paymentData);

            OrderHistory::create([
                'orden_id' => $order->id,
                'estado_anterior' => 'pendiente',
                'estado_nuevo' => $initialStatus,
                'comentario' => $pagoConfirmado
                    ? 'Pago confirmado automáticamente'
                    : 'Pendiente de confirmación',
            ]);

            $cart->items()->delete();
            return $order;
        });

        $request->session()->forget('shipping_data');
        return redirect()->route('checkout.success', ['order' => $order->id]);
    }

    /**
     * Muestra la página de éxito
     */
    public function success(Order $order)
    {
        $order->load(['pago', 'sede']);
        return view('client.checkout.success', compact('order'));
    }

    /**
     * Muestra la página de cancelación
     */
    public function cancel()
    {
        return view('client.checkout.cancel');
    }
}
