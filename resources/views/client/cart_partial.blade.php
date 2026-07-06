@if ($cart && $cart->items->count())
    <ul>
        @foreach ($cart->items as $item)
            <li>
                <img src="{{ $item->product->imagen ? asset('storage/' . $item->product->imagen) : asset('images/default-product.png') }}"
                    alt="{{ $item->product->nombre }}">
                <div class="product-info">
                    <h3>{{ $item->product->nombre }}</h3>
                    <span class="price">S/. {{ number_format($item->product->precio, 2) }}</span>
                </div>
                <div class="quantity-controls">
                    <button class="quantity-btn decrease-quantity" data-item-id="{{ $item->id }}">-</button>
                    <span class="quantity-display">{{ $item->cantidad }}</span>
                    <button class="quantity-btn increase-quantity" data-item-id="{{ $item->id }}">+</button>
                </div>
                <button class="remove-item" data-item-id="{{ $item->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                    </svg>
                    Eliminar
                </button>
            </li>
        @endforeach
    </ul>

    <div class="cart-summary">
        @php
            $total = $cart->items->sum(fn($i) => $i->cantidad * $i->product->precio);
            $igv = round(($total * 18) / 118, 2);
            $subtotal = round($total - $igv, 2);
        @endphp
        <p><span>Subtotal:</span> <span>S/. {{ number_format($subtotal, 2) }}</span></p>
        <p><span>IGV (18%):</span> <span>S/. {{ number_format($igv, 2) }}</span></p>
        <p class="total"><span>Total:</span> <span>S/. {{ number_format($total, 2) }}</span></p>
    </div>
@else
    <div class="empty-cart">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="10" cy="20.5" r="1"/><circle cx="18" cy="20.5" r="1"/>
            <path d="M2.5 2.5h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6l1.6-8.4H7.1"/>
        </svg>
        <h3>Tu carrito está vacío</h3>
        <p>Agrega productos para comenzar tu compra</p>
    </div>
@endif