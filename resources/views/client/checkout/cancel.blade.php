@extends('templates.app')

@section('title', 'Pago Cancelado')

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

        .checkout-cancel {
            max-width: 600px;
            width: 100%;
            padding: 2.5rem;
            border-radius: 12px;
            background-color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
            border-top: 5px solid var(--error);
        }

        .cancel-icon {
            margin-bottom: 1.5rem;
            animation: shake 0.5s ease-in-out;
        }

        .checkout-cancel h2 {
            color: var(--error);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .checkout-cancel p {
            color: var(--gris-oscuro);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .error-message {
            background-color: rgba(231, 76, 60, 0.1);
            padding: 1.25rem;
            border-radius: 8px;
            margin: 1.5rem 0;
            border-left: 4px solid var(--error);
        }

        .error-message p,
        .error-message ul {
            margin-bottom: 0.5rem;
        }

        .error-message ul {
            text-align: left;
            margin-top: 0.5rem;
        }

        .cancel-actions {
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

        /* Animación */
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .checkout-cancel {
                padding: 1.5rem;
            }

            .checkout-cancel h2 {
                font-size: 1.5rem;
            }

            .cancel-actions {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .checkout-container {
                padding: 1rem;
            }

            .checkout-cancel {
                padding: 1.25rem;
            }

            .error-message {
                padding: 1rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="checkout-container">
        <div class="checkout-cancel">
            <div class="cancel-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none"
                    stroke="#e74c3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <h2>Pago Cancelado</h2>

            {{-- Mensaje específico de error o motivo de cancelación --}}
            <div class="error-message mt-4 mb-4">
                @if (session('error'))
                    <p class="text-lg font-medium text-red-600">Motivo: {{ session('error') }}</p>
                @elseif($errors->any())
                    <p class="text-lg font-medium text-red-600">Hubo errores al procesar tu solicitud:</p>
                    <ul class="list-disc list-inside text-red-600">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>El proceso de pago ha sido cancelado. No se ha realizado ningún cargo.</p>
                @endif
            </div>

            <p>Si fue un error o deseas intentarlo de nuevo, por favor regresa al carrito o contacta a soporte.</p>

            <div class="cancel-actions mt-6">
                <a href="{{ route('mycart') }}" class="btn btn-primary mr-2">Volver al Carrito</a>
                <a href="{{ route('homeClient') }}" class="btn btn-secondary">Volver a Inicio</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
