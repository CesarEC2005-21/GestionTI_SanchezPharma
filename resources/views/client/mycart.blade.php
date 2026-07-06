@extends('templates.app')

@section('title', 'Mi Carrito')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    <style>
        /* Título centrado */
        .cart-title {
            text-align: center;
            margin-bottom: 1.5rem;
            position: relative;
            padding-top: 1rem;
            font-size: 1.8rem;
        }

        .cart-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 3px;
            background: var(--verde-principal);
            margin: 0.5rem auto 0;
            border-radius: 3px;
        }

        /* Contenedor del botón centrado */
        .back-button-container {
            padding-left: 10%;
        }

        /* Botón de volver */
        .back-to-catalog {
            display: inline-block;
            margin: 0 auto 0.5rem;
            padding: 0.5rem 1rem;
            background-color: var(--fondo-claro);
            color: var(--verde-principal);
            border: 2px solid var(--verde-principal);
            border-radius: 50px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .back-to-catalog:hover {
            background-color: var(--verde-principal);
            color: var(--fondo-claro);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(8, 193, 138, 0.3);
        }

        /* Loader animado */
        .loader {
            display: inline-block;
            width: 24px;
            height: 24px;
            border: 3px solid var(--gris-medio);
            border-top: 3px solid var(--verde-principal);
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
            vertical-align: middle;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Contenedor principal */
        #cartMainList {
            margin: 0 auto;
            width: 90%;
            background-color: var(--fondo-claro);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        /* Alertas */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-danger {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid var(--error);
            color: var(--error);
        }

        /* Lista de productos */
        #cartMainList ul {
            list-style: none;
            padding: 0;
            margin: 0 0 2rem 0;
        }

        #cartMainList li {
            display: flex;
            align-items: center;
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--gris-claro);
            gap: 1.5rem;
        }

        #cartMainList li:last-child {
            border-bottom: none;
        }

        /* Imagen del producto */
        #cartMainList li img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Información del producto */
        .product-info {
            flex-grow: 1;
        }

        .product-info h3 {
            font-size: 1.1rem;
            color: var(--texto-oscuro);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .product-info .price {
            font-size: 1.1rem;
            color: var(--verde-oscuro);
            font-weight: 700;
        }

        /* Controles de cantidad */
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background-color: var(--gris-claro);
            color: var(--texto-oscuro);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .quantity-btn:hover {
            background-color: var(--verde-principal);
            color: white;
        }

        .quantity-display {
            min-width: 30px;
            text-align: center;
            font-weight: 600;
        }

        /* Botón eliminar */
        .remove-item {
            background-color: transparent;
            border: none;
            color: var(--error);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 4px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remove-item:hover {
            background-color: rgba(231, 76, 60, 0.1);
        }

        /* Resumen de compra */
        .cart-summary {
            background-color: var(--fondo-gris);
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        .cart-summary p {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            font-size: 1rem;
        }

        .cart-summary .total {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--verde-oscuro);
            border-top: 1px solid var(--gris-medio);
            padding-top: 1rem;
            margin-top: 1rem;
        }

        /* Carrito vacío */
        .empty-cart {
            text-align: center;
            padding: 3rem;
            color: var(--gris-oscuro);
        }

        .empty-cart svg {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            opacity: 0.6;
        }

        .empty-cart h3 {
            color: var(--gris-oscuro);
            margin-bottom: 0.5rem;
            text-transform: none;
        }

        /* Botón de pago */
        .checkout-actions {
            text-align: right;
            margin: 1rem 0;
        }

        .btn {
            display: inline-block;
            margin: 0 10%;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 1rem;
            border: none;
        }

        .btn-primary {
            background-color: var(--verde-principal);
            color: white;
            box-shadow: 0 4px 12px rgba(8, 193, 138, 0.3);
        }

        .btn-primary:hover {
            background-color: var(--verde-oscuro);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(8, 193, 138, 0.4);
        }

        /* Loader de actualización */
        #cartMainListLoader {
            display: none;
            text-align: center;
            margin: 2rem 0;
            padding: 1.5rem;
            background-color: var(--fondo-gris);
            border-radius: 8px;
            color: var(--gris-oscuro);
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .back-button-container {
                text-align: center;
                margin-bottom: 1rem;
            }

            #cartMainList li {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .quantity-controls {
                margin-left: auto;
            }

            .checkout-actions {
                text-align: center;
            }

            .btn {
                width: 100%;
                padding: 1rem;
            }
        }
    </style>
@endpush

@section('content')
    <h1 class="cart-title">Mi Carrito de Compras</h1>
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="back-button-container">
        <a href="{{ route('catalogo') }}" class="back-to-catalog">&larr; Volver al catálogo general</a>
    </div>
    {{-- PON TODO EL BLOQUE DEL CARRITO EN ESTE DIV --}}
    <div id="cartMainList" data-url-partial="{{ route('mycart.partial') }}">
        @include('client.cart_partial', ['cart' => $cart])
    </div>

    @if ($cart && $cart->items->count())
        <div class="checkout-actions">
            <a href="{{ route('checkout') }}" class="btn btn-primary">Proceder al Pago</a>
        </div>
    @endif

    <hr>
    <div id="cartMainListLoader" style="display:none;text-align:center;margin-top:1rem;">
        <span class="loader"></span>
        <span style="margin-left:10px;">Actualizando carrito...</span>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
