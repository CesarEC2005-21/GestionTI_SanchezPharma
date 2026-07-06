@extends('templates.app')

@section('title', 'Pago Exitoso')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    @vite('resources/css/client/checkout.css')
    <style>
        /* resources/css/client/checkout.css */

.checkout-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 70vh;
    padding: 2rem;
    background-color: var(--fondo-claro);
}

.checkout-success {
    margin: 2rem auto;
    max-width: 800px;
    width: 100%;
    padding: 2.5rem;
    border-radius: 12px;
    background-color: white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    text-align: center;
    border-top: 5px solid var(--verde-principal);
}

.success-icon, .pending-icon {
    margin-bottom: 1.5rem;
    animation: bounce 0.6s ease-in-out;
}

.checkout-success h2 {
    color: var(--verde-principal);
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.pending-icon + h2 {
    color: var(--acento);
}

.checkout-success p {
    color: var(--gris-oscuro);
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.order-details,
.pickup-info,
.shipping-info,
.payment-instructions {
    background-color: var(--fondo-gris);
    padding: 1.5rem;
    border-radius: 8px;
    margin: 1.5rem 0;
    text-align: left;
}

.order-details h3,
.pickup-info h3,
.shipping-info h3,
.payment-instructions h3 {
    color: var(--verde-principal);
    margin-bottom: 1rem;
    font-size: 1.25rem;
    border-bottom: 1px solid var(--gris-medio);
    padding-bottom: 0.5rem;
}

.order-details p,
.pickup-info p,
.shipping-info p {
    margin-bottom: 0.5rem;
    display: flex;
    justify-content: space-between;
}

.order-details p strong,
.pickup-info p strong,
.shipping-info p strong {
    min-width: 150px;
    color: var(--texto-oscuro);
    margin-left: 0px;
}

.status-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-badge.pagado {
    background-color: rgba(8, 193, 138, 0.2);
    color: var(--verde-oscuro);
    margin-right: 0px;
}

.status-badge.pendiente {
    background-color: rgba(255, 191, 0, 0.2);
    color: #b38f00;
}

.payment-instructions {
    border-left: 4px solid var(--acento);
    background-color: rgba(255, 191, 0, 0.05);
}

.payment-instructions h3 {
    color: var(--acento);
}

.success-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
}

.btn {
    display: inline-block;
    padding: 0.8rem 1.8rem;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 1rem;
    cursor: pointer;
    border: none;
}

.btn-primary {
    background-color: var(--verde-principal);
    color: white;
}

.btn-primary:hover {
    background-color: var(--verde-oscuro);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(8, 193, 138, 0.3);
}

.btn-secondary {
    background-color: white;
    color: var(--verde-principal);
    border: 2px solid var(--verde-principal);
}

.btn-secondary:hover {
    background-color: var(--fondo-gris);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(8, 193, 138, 0.2);
}

.shipping-cost {
            font-weight: bold;
            color: #333;
        }
.shipping-details {
        margin-top: 0.5rem;
        padding-left: 0.5rem;
        border-left: 2px solid #e2e8f0;
    }
    .btn-view-order {
        background-color: #4299e1;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
        font-size: 0.875rem;
        transition: background-color 0.2s;
    }
    
    .btn-view-order:hover {
        background-color: #3182ce;
    }

/* Animaciones */
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* Responsive */
@media (max-width: 768px) {
    .checkout-success {
        padding: 1.5rem;
    }
    
    .checkout-success h2 {
        font-size: 1.5rem;
    }
    
    .success-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .order-details p,
    .pickup-info p,
    .shipping-info p {
        flex-direction: column;
    }
    
    .order-details p strong,
    .pickup-info p strong,
    .shipping-info p strong {
        min-width: auto;
        margin-bottom: 0.25rem;
    }
}

@media (max-width: 480px) {
    .checkout-container {
        padding: 1rem;
    }
    
    .checkout-success {
        padding: 1.25rem;
    }
    
    .order-details,
    .pickup-info,
    .shipping-info,
    .payment-instructions {
        padding: 1rem;
    }
}
    </style>
@endpush

@section('content')
<div class="checkout-container">
    <div class="checkout-success">
        @if($order->estado == 'pagado')
            <div class="success-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#08c18a" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <h2>¡Pedido Confirmado!</h2>
            <p>Tu pago ha sido procesado exitosamente. Hemos recibido tu pedido correctamente.</p>
        @else
            <div class="pending-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ffbf00" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h2>¡Pedido Recibido!</h2>
            <p>Tu pedido ha sido registrado correctamente. El estado será actualizado una vez confirmemos el pago.</p>
            
            @if(optional($order->pago)->metodo_pago === 'efectivo')
                <div class="payment-instructions">
                    <h3>Instrucciones para pago en efectivo</h3>
                    <p>Por favor realiza el pago al momento de recibir tu pedido.</p>
                </div>
            @endif
        @endif

        <div class="order-details">
            <h3>Detalles del Pedido</h3>
            <p><strong>Número de Pedido:</strong> #{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</p>
            <p><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
            @if(!$order->sede_id && $order->total != $order->items->sum('subtotal'))
                <p><strong>Subtotal:</strong> S/. {{ number_format($order->items->sum('subtotal'), 2) }}</p>
                <p><strong>Costo de envío:</strong> S/. {{ number_format($order->total - $order->items->sum('subtotal'), 2) }}</p>
            @endif
            <p><strong>Total:</strong> S/. {{ number_format($order->total, 2) }}</p>
            <p><strong>Método de Pago:</strong> {{ ucfirst(optional($order->pago)->metodo_pago ?? 'N/A') }}</p>
            <p><strong>Estado:</strong> 
                <span class="status-badge {{ $order->estado }}">
                    {{ ucfirst($order->estado) }}
                </span>
            </p>
        </div>

        @if($order->sede)
        <div class="pickup-info">
            <h3>Recojo en Sede</h3>
            <p><strong>Sede:</strong> {{ $order->sede->nombre }}</p>
            <p><strong>Dirección:</strong> {{ $order->sede->direccion }}</p>
            {{-- <p><strong>Horario:</strong> {{ $order->sede->horario }}</p> --}}
        </div>
        @else
        <div class="shipping-info">
            <h3>Información de Envío</h3>
            <p><strong>Nombre:</strong> {{ $order->shipping_name }}</p>
            <p><strong>Dirección:</strong> {{ $order->shipping_address }}</p>
            <p><strong>Provincia:</strong> {{ $order->shipping_state }}</p>
            <p><strong>Distrito:</strong> {{ $order->shipping_city }}</p>
            <p><strong>Código Postal:</strong> {{ $order->shipping_zip_code }}</p>
            <p><strong>Teléfono:</strong> {{ $order->shipping_phone }}</p>
            <p><strong>Email:</strong> {{ $order->shipping_email }}</p>
            @if($order->shipping_notes)
                <p><strong>Notas:</strong> {{ $order->shipping_notes }}</p>
            @endif
            @if($order->total != $order->items->sum('subtotal'))
                <p class="shipping-cost">
                    <strong>Costo de envío incluido:</strong> 
                    S/. {{ number_format($order->total - $order->items->sum('subtotal'), 2) }}
                    ({{ $order->shipping_state == 'Chiclayo' ? 'Envío estándar' : 'Envío extendido' }})
                </p>
            @endif
        </div>
        @endif

        <div class="success-actions">
            <a href="{{ route('homeClient') }}" class="btn btn-primary">Volver al Inicio</a>
            <a href="{{ route('client.orders') }}" class="btn btn-secondary">Ver Mis Pedidos</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush