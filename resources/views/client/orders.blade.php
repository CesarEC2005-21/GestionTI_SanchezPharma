@extends('templates.app')

@section('title', 'Mis Órdenes')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    <style>
        /* Contenedor principal */
        .orders-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Estado cuando no hay órdenes */
        .empty-orders {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4rem 2rem;
            text-align: center;
            background-color: var(--fondo-gris);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .empty-orders svg {
            width: 80px;
            height: 80px;
            margin-bottom: 1.5rem;
            color: var(--gris-medio);
        }

        /* Tarjeta de orden */
        .order-card {
            background-color: var(--fondo-claro);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        /* Encabezado de la orden */
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background-color: var(--fondo-gris);
            border-bottom: 1px solid var(--gris-claro);
        }

        /* Cuerpo de la orden */
        .order-body {
            padding: 1.5rem;
        }

        /* Producto individual en la orden */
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

        /* Resumen de la orden */
        .order-summary {
            padding: 1.5rem;
            background-color: var(--fondo-gris);
            border-top: 1px solid var(--gris-claro);
        }

        .order-summary a {
            color: var(--verde-principal);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .order-summary a:hover {
            color: var(--verde-oscuro);
            text-decoration: underline;
        }

        .order-summary a::after {
            content: "→";
            transition: transform 0.3s ease;
        }

        .order-summary a:hover::after {
            transform: translateX(4px);
        }

        /* Estados de la orden */
        .status {
            padding: 0.35rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pendiente {
            background-color: #FFF3CD;
            color: #856404;
        }

        .status-procesando {
            background-color: #CCE5FF;
            color: #004085;
        }

        .status-completado {
            background-color: #D4EDDA;
            color: #155724;
        }

        .status-cancelado {
            background-color: #F8D7DA;
            color: #721C24;
        }

        /* Paginación personalizada */
        .custom-pagination {
            margin: 3rem 0 2rem;
            display: flex;
            justify-content: center;
        }

        .custom-pagination ul {
            display: flex;
            gap: 0.5rem;
            list-style: none;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
            justify-content: center;
        }

        .custom-pagination li {
            margin: 0;
        }

        .custom-pagination li a,
        .custom-pagination li span {
            display: inline-block;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.95rem;
            min-width: 40px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .custom-pagination li.active span {
            background-color: var(--verde-principal);
            color: white;
            font-weight: 600;
            border: 1px solid var(--verde-principal);
        }

        .custom-pagination li.disabled span {
            color: var(--gris-medio);
            background-color: var(--gris-claro);
            border: 1px solid var(--gris-medio);
            cursor: not-allowed;
        }

        .custom-pagination li a {
            color: var(--verde-principal);
            background-color: white;
            border: 1px solid var(--gris-medio);
        }

        .custom-pagination li a:hover {
            background-color: var(--verde-claro);
            color: white;
            border-color: var(--verde-claro);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .order-header>div:last-child {
                width: 100%;
                justify-content: space-between;
            }

            .order-product {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .product-info {
                min-width: 60%;
            }

            .order-summary>div {
                flex-direction: column;
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .orders-container {
                padding: 0 1rem;
            }

            .order-product {
                flex-direction: column;
                align-items: flex-start;
            }

            .product-image {
                width: 100%;
                height: auto;
                max-height: 200px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="orders-container">
        <h1 class="text-2xl font-bold mb-6">Mis Órdenes</h1>

        @if ($orders->isEmpty())
            <div class="empty-orders">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h2 class="text-xl font-semibold text-gray-600">No has realizado ninguna orden</h2>
                <p class="text-gray-500 mt-2">Cuando hagas un pedido, aparecerá aquí.</p>
            </div>
        @else
            @foreach ($orders as $order)
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="font-semibold">Orden #{{ $order->id }}</span>
                            <span class="text-sm text-gray-500 ml-2">{{ $order->fecha->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-4">
                            @if(!$order->sede_id)
                                <span class="text-sm text-gray-600">
                                    Envío: S/. {{ number_format($order->total - $order->items->sum('subtotal'), 2) }}
                                </span>
                            @endif
                            <span class="font-semibold">Total: S/. {{ number_format($order->total, 2) }}</span>
                            <span class="status status-{{ strtolower($order->estado) }}">
                                {{ ucfirst($order->estado) }}
                            </span>
                        </div>
                    </div>

                    <div class="order-body">
                        @foreach ($order->items as $item)
                            <div class="order-product">
                                @if ($item->product->imagen)
                                    <img src="{{ asset('storage/' . $item->product->imagen) }}"
                                        alt="{{ $item->product->nombre }}" class="product-image">
                                @else
                                    <div class="product-image bg-gray-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="product-info">
                                    <h3 class="font-medium">{{ $item->product->nombre }}</h3>
                                    <p class="text-sm text-gray-600">Cantidad: {{ $item->cantidad }}</p>
                                    <p class="text-sm text-gray-600">Precio unitario:
                                        S/. {{ number_format($item->precio_unitario, 2) }}</p>
                                </div>
                                <div class="font-medium">${{ number_format($item->subtotal, 2) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="order-summary">
                        <div class="flex justify-between items-center">
                            <div>
                                @if ($order->pago)
                                    <p class="text-sm">
                                        <span class="font-medium">Método de pago:</span>
                                        {{ ucfirst($order->pago->metodo_pago) }}
                                        @if ($order->pago->confirmado)
                                            <span class="text-green-600 ml-2">(Confirmado)</span>
                                        @else
                                            <span class="text-yellow-600 ml-2">(Pendiente)</span>
                                        @endif
                                    </p>
                                @endif
                                @if ($order->sede)
                                    <p class="text-sm"><span class="font-medium">Sede:</span> {{ $order->sede->nombre }}
                                    </p>
                                @else
                                    <p>Dirección: {{ $order->shipping_address ?? 'No especificado' }}</p>
                                    <p>Distrito: {{ $order->shipping_city ?? 'No especificado' }}</p>
                                    <p>Provincia: {{ $order->shipping_state ?? 'No especificado' }}</p>
                                    <p>Código Postal: {{ $order->shipping_zip_code ?? 'No especificado' }}</p>
                                    @if($order->shipping_cost > 0)
                                            <p class="text-sm">
                                                <span class="font-medium">Costo de envío:</span> 
                                                S/. {{ number_format($order->shipping_cost, 2) }}
                                                ({{ $order->shipping_state == 'Chiclayo' ? 'Envío estándar' : 'Envío extendido' }})
                                            </p>
                                        @endif
                                @endif
                            </div>
                            <a href="{{ route('client.orders.show', $order) }}" …>Ver orden completa</a>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Paginación --}}
            @if ($orders->hasPages())
                <nav class="custom-pagination">
                    <ul>
                        {{-- Botón anterior --}}
                        @if ($orders->onFirstPage())
                            <li class="disabled"><span>&laquo; Anterior</span></li>
                        @else
                            <li><a href="{{ $orders->previousPageUrl() }}">&laquo; Anterior</a></li>
                        @endif

                        {{-- Números de página --}}
                        @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                            @if ($page == $orders->currentPage())
                                <li class="active"><span>{{ $page }}</span></li>
                            @else
                                <li><a href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        {{-- Botón siguiente --}}
                        @if ($orders->hasMorePages())
                            <li><a href="{{ $orders->nextPageUrl() }}">Siguiente &raquo;</a></li>
                        @else
                            <li class="disabled"><span>Siguiente &raquo;</span></li>
                        @endif
                    </ul>
                </nav>
            @endif
        @endif
    </div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
