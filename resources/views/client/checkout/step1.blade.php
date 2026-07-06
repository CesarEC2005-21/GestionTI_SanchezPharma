@extends('templates.app')

@section('title', 'Checkout - Resumen')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    @vite('resources/css/Cliente/checkout.css')
@endpush

@section('content')
    <h2 class="cart-title">Resumen de tu Pedido</h2>
    <div class="checkout-container">
        <div class="checkout-steps">
            <div class="step active">1. Resumen</div>
            <div class="step">2. Envío</div>
            <div class="step">3. Pago</div>
        </div>

        <div class="order-summary">
            <ul class="order-items">
                @foreach ($cart->items as $item)
                    <li class="order-item">
                        <img src="{{ $item->product->imagen ? asset('storage/' . $item->product->imagen) : asset('images/default-product.png') }}"
                            width="60">
                        <div class="item-details">
                            <h4>{{ $item->product->nombre }}</h4>
                            <p>S/. {{ number_format($item->product->precio, 2) }} x {{ $item->cantidad }}</p>
                        </div>
                        <div class="item-total">S/. {{ number_format($item->product->precio * $item->cantidad, 2) }}</div>
                    </li>
                @endforeach
            </ul>

            <div class="order-totals">
                @php
                    $total = $cart->items->sum(fn($i) => $i->cantidad * $i->product->precio);
                    $igv = round(($total * 18) / 118, 2);
                    $subtotal = round($total - $igv, 2);
                @endphp

                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>S/. {{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="total-row">
                    <span>IGV (18%):</span>
                    <span>S/. {{ number_format($igv, 2) }}</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total:</span>
                    <span>S/. {{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="checkout-actions">
            <a href="{{ route('mycart') }}" class="btn btn-secondary">Volver al Carrito</a>
            {{-- Enlace al formulario de envío (step2) --}}
            <a href="{{ route('checkout.shipping') }}" class="btn btn-primary">Continuar con Envío</a>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
