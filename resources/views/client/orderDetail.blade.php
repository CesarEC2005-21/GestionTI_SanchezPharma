@extends('templates.app')

@section('title', 'Detalle de Orden')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    <style>
        /* Order Detail Styles */
        .order-detail-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--verde-principal);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1.5rem;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--verde-oscuro);
        }

        .order-card {
            background-color: var(--fondo-claro);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .order-header {
            display: flex;
            flex-direction: column;
            padding: 1.5rem;
            border-bottom: 1px solid var(--gris-claro);
        }

        .order-detalle {
            margin-bottom: 1rem;
        }

        .order-detalle h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: var(--texto-oscuro);
        }

        .order-detalle p {
            color: var(--gris-oscuro);
            margin-bottom: 0.5rem;
        }

        .status {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status[data-status="pendiente"] {
            background-color: #FFF3CD;
            color: #856404;
        }

        .status[data-status="pagado"] {
            background-color: #D1ECF1;
            color: #0C5460;
        }

        .status[data-status="completado"] {
            background-color: #D4EDDA;
            color: #155724;
        }

        .status[data-status="cancelado"] {
            background-color: #F8D7DA;
            color: #721C24;
        }

        .text-right p {
            text-align: right;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .text-right p:first-child {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--texto-oscuro);
        }

        [role="alert"] {
            padding: 1rem;
            margin: 1rem 1.5rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
        }

        .mensaje-success {
            color: #155724;
            background-color: #D4EDDA;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            display: inline-block;
        }

        .mensaje-error {
            color: #721C24;
            background-color: #F8D7DA;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            display: inline-block;
        }

        .cancelar-orden {
            padding: 0 1.5rem 1.5rem;
        }

        .button-cancelar-orden {
            background-color: var(--error);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .button-cancelar-orden:hover {
            background-color: #c0392b;
        }

        .order-body {
            padding: 1.5rem;
        }

        .order-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--texto-oscuro);
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--verde-principal);
        }

        .order-product {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--gris-claro);
            gap: 1.5rem;
        }

        .order-product:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-info {
            flex: 1;
        }

        .product-name {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--texto-oscuro);
        }

        .text {
            color: var(--gris-oscuro);
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .font-medium {
            font-weight: 600;
            color: var(--texto-oscuro);
        }

        .order-summary {
            padding: 1.5rem;
            background-color: var(--fondo-gris);
            border-top: 1px solid var(--gris-claro);
        }

        .summary-subtotal,
        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
        }

        .summary-total {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--texto-oscuro);
            padding-top: 0.8rem;
            border-top: 1px solid var(--gris-medio);
        }

        .shipping-cost {
        margin-top: 0.5rem;
        padding: 0.5rem;
        background-color: #f8f9fa;
        border-radius: 4px;
        display: inline-block;
    }
    
    .shipping-type {
        font-size: 0.9rem;
        color: #666;
    }
    
    .summary-shipping {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .order-section {
        margin-bottom: 2rem;
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #2d3748;
    }

        /* Responsive Design */
        @media (min-width: 768px) {
            .order-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: flex-start;
            }

            .order-detalle {
                margin-bottom: 0;
            }

            .order-section>div {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }
        }

        @media (max-width: 480px) {
            .order-product {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .product-info {
                min-width: 100%;
            }

            .order-detail-container {
                padding: 0 1rem;
            }

            .order-detalle h1 {
                font-size: 1.5rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="order-detail-container">
        <a href="{{ route('client.orders') }}" class="back-link">
            &larr; Volver a mis órdenes
        </a>

        <div class="order-card">
            <div class="order-header">
                <div class="order-detalle">
                    <h1>Orden #{{ $order->id }}</h1>
                    <p>Fecha: {{ $order->fecha->format('d/m/Y H:i') }}</p>
                    <span class="status" data-status="{{ strtolower($order->estado) }}">
                        {{ ucfirst($order->estado) }}
                    </span>
                </div>
                <div class="text-right">
                    <p>Total: ${{ number_format($order->total, 2) }}</p>
                    @if ($order->sede)
                        <p>Sede: {{ $order->sede->nombre }}</p>
                    @endif
                </div>
            </div>

            <!-- Mensaje de éxito para reembolso -->
            @if (session('success'))
                <div role="alert">
                    <span class="mensaje-success">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Mensaje de error -->
            @if (session('error'))
                <div role="alert">
                    <span class="mensaje-error">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Botón de cancelar (solo para estados pendiente o pagado) -->
            @if (in_array($order->estado, ['pendiente', 'pagado']) && $order->estado != 'cancelado')
                <div class="cancelar-orden">
                    <form action="{{ route('client.orders.cancel', $order->id) }}" method="POST"
                        onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta orden?');">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="button-cancelar-orden">
                            Cancelar Orden
                        </button>
                    </form>
                </div>
            @endif

            <div class="order-body">
                <div class="order-section">
                    <h2 class="section-title">Productos</h2>
                    @foreach ($order->items as $item)
                        <div class="order-product">
                            <img src="{{ asset('storage/' . $item->product->imagen) }}" alt="{{ $item->product->nombre }}"
                                class="product-image">
                            <div class="product-info">
                                <h3 class="product-name">{{ $item->product->nombre }}</h3>
                                <p class="text">Cantidad: {{ $item->cantidad }}</p>
                                <p class="text">Precio unitario: ${{ number_format($item->precio_unitario, 2) }}
                                </p>
                            </div>
                            <div>${{ number_format($item->subtotal, 2) }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="order-section">
                    @if ($order->sede)
                        {{-- Recojo en sede --}}
                        <div>
                            <p><span class="font-medium">Sede:</span> {{ $order->sede->nombre }}</p>
                            <p><span class="font-medium">Dirección:</span>
                                {{ $order->sede->direccion ?? 'No especificado' }}</p>
                            <p><span class="font-medium">Teléfono de sede:</span>
                                {{ $order->sede->telefono ?? 'No especificado' }}</p>
                            <p><span class="font-medium">Estado de sede:</span> {{ ucfirst($order->sede->estado) }}</p>
                        </div>
                    @else
                        {{-- Envío a domicilio --}}
                        <div>
                            <h2 class="section-title">Información de Envío</h2>
                            <p><span class="font-medium">Nombre:</span> {{ $order->shipping_name ?? 'No especificado' }}
                            </p>
                            <p><span class="font-medium">Dirección:</span>
                                {{ $order->shipping_address ?? 'No especificado' }}</p>
                            <p><span class="font-medium">Distrito:</span> {{ $order->shipping_city ?? 'No especificado' }}
                            </p>
                        </div>
                        <div>
                            <p><span class="font-medium">Provincia:</span>
                                {{ $order->shipping_state ?? 'No especificado' }}</p>
                            <p><span class="font-medium">Código postal:</span>
                                {{ $order->shipping_zip_code ?? 'No especificado' }}</p>
                            <p><span class="font-medium">Teléfono:</span> 
                                {{ $order->shipping_phone ?? 'No especificado' }}</p>
                            @if ($order->shipping_cost > 0)
                                <p class="shipping-cost">
                                    <span class="font-medium">Costo de envío:</span>
                                    ${{ number_format($order->shipping_cost, 2) }}
                                    <span class="shipping-type">
                                        ({{ $order->shipping_state == 'Chiclayo' ? 'Envío estándar' : 'Envío extendido' }})
                                    </span>
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                @if ($order->pago)
                    <div class="order-section">
                        <h2 class="section-title">Información de pago</h2>
                        <div>
                            <div>
                                <p><span class="font-medium">Método de pago:</span>
                                    {{ ucfirst($order->pago->metodo_pago) }}</p>
                                <p><span class="font-medium">Monto:</span> ${{ number_format($order->pago->monto, 2) }}</p>
                                <p><span class="font-medium">Estado:</span>
                                    @if ($order->pago->confirmado)
                                        <span class="text-green-600">Confirmado</span>
                                    @else
                                        <span class="text-yellow-600">Pendiente</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                @if ($order->pago->numero_transaccion)
                                    <p><span class="font-medium">Número de transacción:</span>
                                        {{ $order->pago->numero_transaccion }}</p>
                                @endif
                                @if ($order->pago->fecha_transaccion)
                                    <p><span class="font-medium">Fecha de transacción:</span>
                                        {{ $order->pago->fecha_transaccion->format('d/m/Y') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="order-summary">
                <div class="summary-subtotal">
                    <span>Subtotal:</span>
                    <span>${{ number_format($order->items->sum('subtotal'), 2) }}</span>
                </div>
                @if(!$order->sede_id && $order->shipping_cost > 0)
                    <div class="summary-shipping">
                        <span>Costo de envío:</span>
                        <span>${{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                @endif
                <div class="summary-total">
                    <span>Total:</span>
                    <span>${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
