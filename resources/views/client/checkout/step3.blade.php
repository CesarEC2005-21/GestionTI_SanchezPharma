@extends('templates.app')

@section('title', 'Checkout - Pago')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    @vite('resources/css/Cliente/checkout.css')
    <style>
        /* Estilos para mejorar la experiencia de pago */
        .payment-method.selected {
            border: 2px solid #4CAF50;
            background-color: #f8f9fa;
        }

        .credit-card-icons {
            display: flex;
            gap: 10px;
            margin-top: 5px;
        }

        .credit-card-icons img {
            height: 20px;
        }

        .method-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .qr-code-container {
            text-align: center;
            margin: 15px 0;
        }

        .qr-code-container img {
            max-width: 200px;
            border: 1px solid #ddd;
            padding: 10px;
            background: white;
        }

        .bank-info {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
        }
    </style>
@endpush

@section('content')
    <h2 class="cart-title">Seleccione Método de Pago</h2>

    <div class="checkout-container">
        <div class="checkout-steps">
            <div class="step completed">1. Resumen</div>
            <div class="step completed">2. Envío</div>
            <div class="step active">3. Pago</div>
        </div>

        <form action="{{ route('checkout.process') }}" method="POST" class="payment-form" id="payment-form">
            @csrf
            <div class="payment-methods">
                {{-- Efectivo --}}
                <div class="payment-method">
                    <input type="radio" id="efectivo" name="payment_method" value="efectivo"
                        {{ old('payment_method') == 'efectivo' ? 'checked' : '' }}>
                    <label for="efectivo">
                        <img src="{{ asset('images/payment/efectivo.png') }}" alt="Pago en efectivo">
                        <span>Pago en Efectivo</span>
                    </label>
                    <div class="method-description" style="display: none;">
                        <p>Paga en efectivo al momento de recibir tu pedido.</p>
                    </div>
                </div>

                {{-- Tarjeta --}}
                <div class="payment-method">
                    <input type="radio" id="tarjeta" name="payment_method" value="tarjeta"
                        {{ old('payment_method', 'tarjeta') == 'tarjeta' ? 'checked' : '' }}>
                    <label for="tarjeta">
                        <img src="{{ asset('images/payment/tarjeta-credito-debito.png') }}" alt="Tarjeta de Crédito/Débito">
                        <span>Tarjeta de Crédito/Débito</span>
                    </label>
                </div>

                {{-- Transferencia --}}
                <div class="payment-method">
                    <input type="radio" id="transferencia" name="payment_method" value="transferencia"
                        {{ old('payment_method') == 'transferencia' ? 'checked' : '' }}>
                    <label for="transferencia">
                        <img src="{{ asset('images/payment/bank-transfer.jpg') }}" alt="Transferencia Bancaria">
                        <span>Transferencia Bancaria</span>
                    </label>
                </div>

                {{-- Yape --}}
                <div class="payment-method">
                    <input type="radio" id="yape" name="payment_method" value="yape"
                        {{ old('payment_method') == 'yape' ? 'checked' : '' }}>
                    <label for="yape">
                        <img src="{{ asset('images/payment/yape.png') }}" alt="Transferencia Bancaria">
                        <span>Yape</span>
                    </label>
                </div>

                {{-- Plin --}}
                <div class="payment-method">
                    <input type="radio" id="plin" name="payment_method" value="plin"
                        {{ old('payment_method') == 'plin' ? 'checked' : '' }}>
                    <label for="plin">
                        <img src="{{ asset('images/payment/plin.jpg') }}" alt="Transferencia Bancaria">
                        <span>Plin</span>
                    </label>
                </div>

                {{-- PayPal --}}
                <div class="payment-method">
                    <input type="radio" id="paypal" name="payment_method" value="paypal"
                        {{ old('payment_method') == 'paypal' ? 'checked' : '' }}>
                    <label for="paypal">
                        <img src="{{ asset('images/payment/paypal.png') }}" alt="PayPal">
                        <span>PayPal</span>
                    </label>
                </div>
            </div>

            {{-- Formulario Tarjeta --}}
            <div class="credit-card-form" id="credit-card-form" style="display:none;">
                <div class="form-group">
                    <label for="card_number">Número de Tarjeta</label>
                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456"
                        value="{{ old('card_number') }}" maxlength="19" pattern="[0-9\s]{16,19}">
                    <small class="form-text text-muted">Ingrese los 16 dígitos de su tarjeta</small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="card_expiry">Fecha de Expiración</label>
                        <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/AA"
                            value="{{ old('card_expiry') }}" maxlength="5" pattern="(0[1-9]|1[0-2])\/([0-9]{2})">
                    </div>

                    <div class="form-group">
                        <label for="card_cvv">Código de Seguridad (CVV)</label>
                        <input type="text" id="card_cvv" name="card_cvv" placeholder="123"
                            value="{{ old('card_cvv') }}" maxlength="4" pattern="[0-9]{3,4}">
                        <small class="form-text text-muted">3 o 4 dígitos en el reverso de su tarjeta</small>
                    </div>
                </div>
            </div>

            {{-- Formulario para transacción / QR --}}
            <div class="transaction-form" id="transaction-form" style="display:none;">
                {{-- Transferencia --}}
                <div id="transferencia-info" class="method-info" style="display:none;">
                    <div class="bank-info">
                        <h4>Datos para Transferencia Bancaria</h4>
                        <p><strong>Banco:</strong> Banco de Crédito del Perú (BCP)</p>
                        <p><strong>Tipo de Cuenta:</strong> Cuenta Corriente en Soles</p>
                        <p><strong>Número de Cuenta:</strong> 193-12345678-1-23</p>
                        <p><strong>CCI:</strong> 002-193-12345678-123-45</p>
                        <p><strong>Razón Social:</strong> Sánchez PHARMA SAC</p>
                        <p><strong>RUC:</strong> 20123456789</p>
                    </div>
                    <div class="form-group">
                        <label for="transferencia_numero">Número de Operación</label>
                        <input type="text" id="transferencia_numero" name="transferencia_numero"
                            placeholder="Ej: 123456789" value="{{ old('transferencia_numero') }}" maxlength="20"
                            pattern="[0-9]+">
                        <small class="form-text text-muted">Número de operación proporcionado por tu banco</small>
                    </div>
                    <div class="form-group">
                        <label for="transferencia_fecha">Fecha de Transferencia</label>
                        <input type="date" id="transferencia_fecha" name="transferencia_fecha"
                            value="{{ old('transferencia_fecha') }}" max="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label for="transferencia_monto">Monto Transferido</label>
                        <input type="text" id="transferencia_monto" name="transferencia_monto"
                            placeholder="Ej: 150.00" value="{{ old('transferencia_monto') }}"
                            pattern="[0-9]+(\.[0-9]{1,2})?">
                        <small class="form-text text-muted">Ingrese el monto exacto de la transferencia</small>
                    </div>
                </div>

                {{-- Yape --}}
                <div id="yape-info" class="method-info" style="display:none;">
                    <div class="qr-code-container">
                        <img src="{{ asset('images/yape-qr.png') }}" alt="QR Yape">
                        <p>Escanea este código con la app de Yape</p>
                    </div>
                    <p><strong>Número Yape:</strong> 987 654 321</p>
                    <p><strong>Nombre:</strong> Sánchez PHARMA SAC</p>
                    <div class="form-group">
                        <label for="yape_numero">Número de operación (8 dígitos)</label>
                        <input type="text" id="yape_numero" name="yape_numero" placeholder="Ej: 12345678"
                            value="{{ old('yape_numero') }}">
                    </div>
                    <div class="form-group">
                        <label for="yape_codigo">Código de Seguridad (3 dígitos)</label>
                        <input type="text" id="yape_codigo" name="yape_codigo" placeholder="Ej: 123"
                            value="{{ old('yape_codigo') }}">
                    </div>
                </div>

                {{-- Plin --}}
                <div id="plin-info" class="method-info" style="display:none;">
                    <div class="qr-code-container">
                        <img src="{{ asset('images/plin-qr.png') }}" alt="QR Plin">
                        <p>Escanea este código con la app de Plin</p>
                    </div>
                    <p><strong>Número Plin:</strong> 987 654 321</p>
                    <p><strong>Nombre:</strong> Sánchez PHARMA SAC</p>
                    <div class="form-group">
                        <label for="plin_numero">Código de Operación (7 dígitos)</label>
                        <input type="text" id="plin_numero" name="plin_numero" placeholder="Ej: 1234567"
                            value="{{ old('plin_numero') }}" maxlength="7" pattern="[0-9]{7}">
                        <small class="form-text text-muted">Ingrese su código de operación</small>
                    </div>
                </div>

                {{-- PayPal --}}
                <div id="paypal-info" class="method-info" style="display:none;">
                    <div class="qr-code-container">
                        <img src="{{ asset('images/paypal-qr.png') }}" alt="QR PayPal">
                        <p>O escanea este código con la app de PayPal</p>
                    </div>
                    <p>Paga a través de PayPal a:</p>
                    <p><strong>Correo PayPal:</strong> pagossanchezpharma@gmail.com</p>
                    <div class="form-group">
                        <label for="paypal_transaction">ID de Transacción PayPal</label>
                        <input type="text" id="paypal_transaction" name="paypal_transaction"
                            placeholder="Ej: PAYPAL-123456789" value="{{ old('paypal_transaction') }}"
                            pattern="[A-Z0-9\-]+">
                        <small class="form-text text-muted">Ingrese el ID de transacción proporcionado por PayPal</small>
                    </div>
                </div>
            </div>

            <div class="order-summary">
                <h3>Resumen del Pedido</h3>
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>S/. {{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="total-row">
                    <span>IGV (18%):</span>
                    <span>S/. {{ number_format($igv, 2) }}</span>
                </div>
                @if (empty($shippingData['sede_id']) && isset($shippingData['shipping_cost']) && $shippingData['shipping_cost'] > 0)
                    <div class="total-row">
                        <span>Costo de envío:</span>
                        <span>S/. {{ number_format($shippingData['shipping_cost'], 2) }}</span>
                    </div>
                @endif
                <div class="total-row grand-total">
                    <span>Total:</span>
                    <span>S/. {{ number_format($grandTotal, 2) }}</span>
                </div>
            </div>

            <div class="checkout-actions">
                <a href="{{ route('checkout.shipping.form') }}" class="btn btn-secondary">Volver</a>
                <button type="submit" class="btn btn-primary">Realizar Pago</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const methods = document.querySelectorAll('input[name="payment_method"]');
                const ccForm = document.getElementById('credit-card-form');
                const txForm = document.getElementById('transaction-form');

                // Formatear número de tarjeta (agregar espacios cada 4 dígitos)
                document.getElementById('card_number').addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
                    let formatted = '';
                    for (let i = 0; i < value.length; i++) {
                        if (i > 0 && i % 4 === 0) formatted += ' ';
                        formatted += value[i];
                    }
                    e.target.value = formatted.substring(0, 19);
                });

                // Formatear fecha de expiración (MM/AA)
                document.getElementById('card_expiry').addEventListener('input', function(e) {
                    let value = e.target.value.replace(/[^0-9]/g, '');
                    if (value.length > 2) {
                        value = value.substring(0, 2) + '/' + value.substring(2, 4);
                    }
                    e.target.value = value.substring(0, 5);
                });

                // Validar CVV (solo números)
                document.getElementById('card_cvv').addEventListener('input', function(e) {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 4);
                });

                // Validar números de teléfono (Yape/Plin)
                document.getElementById('yape_numero')?.addEventListener('input', function(e) {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 9);
                });

                document.getElementById('plin_numero')?.addEventListener('input', function(e) {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 9);
                });

                // Validar códigos de confirmación
                document.getElementById('yape_codigo')?.addEventListener('input', function(e) {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 6);
                });

                // Validar número de transferencia
                document.getElementById('transferencia_numero')?.addEventListener('input', function(e) {
                    e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 20);
                });

                // Validar monto de transferencia
                document.getElementById('transferencia_monto')?.addEventListener('input', function(e) {
                    e.target.value = e.target.value.replace(/[^0-9.]/g, '')
                        .replace(/(\..*)\./g, '$1')
                        .replace(/(\.\d{2})\d+/g, '$1');
                });

                function toggleForms() {
                    const selected = document.querySelector('input[name="payment_method"]:checked').value;

                    // Mostrar/ocultar formulario tarjeta
                    ccForm.style.display = selected === 'tarjeta' ? 'block' : 'none';

                    // Mostrar/ocultar formulario transacción
                    const showTransactionForm = ['transferencia', 'yape', 'plin', 'paypal'].includes(selected);
                    txForm.style.display = showTransactionForm ? 'block' : 'none';

                    // Mostrar solo el info correspondiente
                    document.querySelectorAll('.method-info').forEach(el => {
                        el.style.display = el.id === `${selected}-info` ? 'block' : 'none';
                    });

                    // Resaltar método seleccionado
                    document.querySelectorAll('.payment-method').forEach(el => {
                        el.classList.remove('selected');
                    });
                    if (selected) {
                        document.querySelector(`.payment-method input[value="${selected}"]`).closest('.payment-method')
                            .classList.add('selected');
                    }
                }

                methods.forEach(m => m.addEventListener('change', toggleForms));
                toggleForms(); // Ejecutar al cargar
            });
        </script>
    @endpush
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
