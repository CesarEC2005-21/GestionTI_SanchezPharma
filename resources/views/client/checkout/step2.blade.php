@extends('templates.app')

@section('title', 'Checkout - Envío')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    @vite('resources/css/Cliente/checkout.css')
    <style>
        .shipping-cost-message {
            margin: 1em 0;
            padding: 1em;
            background-color: #f8f9fa;
            border-radius: 4px;
            display: none;
        }
    </style>
@endpush

@section('content')
    <h2 class="cart-title">Información de Envío</h2>

    <div class="checkout-container">
        <div class="checkout-steps">
            <div class="step completed">1. Resumen</div>
            <div class="step active">2. Envío</div>
            <div class="step">3. Pago</div>
        </div>

        <form action="{{ route('checkout.shipping') }}" method="POST" class="shipping-form">
            @csrf

            {{-- Selección de modo --}}
            <div class="form-group">
                <label for="sede_id">¿Dónde quieres recibir tu pedido?</label>
                <select name="sede_id" id="sede_id" class="form-control">
                    <option value="">— A domicilio —</option>
                    @foreach (\App\Models\Sede::where('estado', 'abierto')->get() as $sede)
                        <option value="{{ $sede->id }}" {{ old('sede_id') == $sede->id ? 'selected' : '' }}>
                            {{ $sede->nombre }} — {{ $sede->direccion }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Información de sede cuando se elige recogida --}}
            <div id="sede-info" style="display:none; margin:1em 0; padding:1em; border:1px solid #ddd; border-radius:4px;">
                <h3>Recoger en Sede</h3>
                <p id="sede-name" class="font-bold"></p>
                <p id="sede-address"></p>
                <p id="sede-phone"></p>
                <div id="sede-map" style="margin-top:0.5em;">
                    <iframe id="sede-map-iframe" width="100%" height="250" frameborder="0" style="border:0"
                        src="" allowfullscreen></iframe>
                </div>
            </div>

            {{-- Campos de domicilio --}}
            <div id="domicilio-fields">
                <div class="form-group">
                    <label for="name">Nombre Completo</label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="{{ old('name', Auth::user()->name ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="address">Dirección</label>
                    <input type="text" id="address" name="address" class="form-control" value="{{ old('address') }}">
                </div>

                <div class="form-row">
                    <div class="form-group col">
                        <label for="province">Provincia</label>
                        <select id="province" name="state" class="form-control" required>
                            <option value="">Seleccione una provincia</option>
                            <option value="Chiclayo" {{ old('state') == 'Chiclayo' ? 'selected' : '' }}>Chiclayo</option>
                            <option value="Lambayeque" {{ old('state') == 'Lambayeque' ? 'selected' : '' }}>Lambayeque
                            </option>
                            <option value="Ferreñafe" {{ old('state') == 'Ferreñafe' ? 'selected' : '' }}>Ferreñafe</option>
                        </select>
                    </div>
                    <div class="form-group col">
                        <label for="city">Distrito</label>
                        <select id="city" name="city" class="form-control" required>
                            <option value="">Primero seleccione una provincia</option>
                        </select>
                    </div>
                    <div class="form-group col">
                        <label for="zip_code">Código Postal</label>
                        <input type="text" id="zip_code" name="zip_code" class="form-control"
                            value="{{ old('zip_code') }}" pattern="[0-9]{5}" maxlength="5" inputmode="numeric"
                            title="Ingrese 5 dígitos numéricos"
                            onkeypress="return event.charCode >= 48 && event.charCode <= 57" required>
                    </div>
                </div>

                <div class="shipping-cost-message" id="shipping-cost-message">
                    <strong>Costo de envío:</strong> <span id="shipping-cost-amount"></span>
                </div>

                <div class="form-row">
                    <div class="form-group col">
                        <label for="phone">Teléfono</label>
                        <input type="tel" id="phone" name="phone" class="form-control"
                            value="{{ old('phone', Auth::user()->telefono ?? '') }}" pattern="[0-9]{9}" maxlength="9"
                            inputmode="numeric" title="Ingrese 9 dígitos numéricos (sin letras o símbolos)"
                            onkeypress="return event.charCode >= 48 && event.charCode <= 57" required>
                    </div>
                    <div class="form-group col">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email', Auth::user()->email ?? '') }}"
                            title="Ingrese un email válido (ejemplo: usuario@dominio.com)" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="shipping_notes">Notas de Envío (Opcional)</label>
                    <textarea id="shipping_notes" name="shipping_notes" class="form-control">{{ old('shipping_notes') }}</textarea>
                </div>
            </div>

            <input type="hidden" id="shipping_cost" name="shipping_cost" value="0">

            <div class="checkout-actions">
                <a href="{{ route('checkout') }}" class="btn btn-secondary">Volver</a>
                <button type="submit" class="btn btn-primary">Continuar con Pago</button>
            </div>
        </form>
    </div>

    @push('scripts')
        @php
            // Preparar los datos de sedes para JS
            $sedesJson = \App\Models\Sede::where('estado', 'abierto')
                ->get()
                ->keyBy('id')
                ->map(function ($s) {
                    return [
                        'nombre' => $s->nombre,
                        'direccion' => $s->direccion,
                        'telefono' => $s->telefono,
                        'latitud' => $s->latitud,
                        'longitud' => $s->longitud,
                    ];
                })
                ->toArray();
        @endphp
        <script>
            const sedes = @json($sedesJson);

            // Datos de distritos por provincia
            const districtsByProvince = {
                'Chiclayo': [
                    'Chiclayo', 'Chongoyape', 'Eten', 'Eten Puerto', 'José Leonardo Ortiz',
                    'La Victoria', 'Lagunas', 'Monsefú', 'Nueva Arica', 'Oyotún',
                    'Picsi', 'Pimentel', 'Reque', 'Santa Rosa', 'Saña',
                    'Cayaltí', 'Patapo', 'Pomalca', 'Pucalá', 'Tuman'
                ],
                'Lambayeque': [
                    'Lambayeque', 'Chochope', 'Illimo', 'Jayanca', 'Mochumí',
                    'Morrope', 'Motupe', 'Olmos', 'Pacora', 'Salas',
                    'San José', 'Túcume'
                ],
                'Ferreñafe': [
                    'Ferreñafe', 'Cañaris', 'Incahuasi', 'Manuel Antonio Mesones Muro',
                    'Pitipo', 'Pueblo Nuevo'
                ]
            };

            function toggleDomicilio() {
                const select = document.getElementById('sede_id');
                const sedeId = select.value;
                const dom = document.getElementById('domicilio-fields');
                const info = document.getElementById('sede-info');
                const inputs = dom.querySelectorAll('input, textarea, select');

                if (sedeId) {
                    dom.style.display = 'none';
                    info.style.display = 'block';
                    inputs.forEach(i => {
                        i.disabled = true;
                        i.removeAttribute('required');
                    });
                    document.getElementById('shipping-cost-message').style.display = 'none';
                    document.getElementById('shipping_cost').value = '0';

                    const s = sedes[sedeId];
                    document.getElementById('sede-name').textContent = s.nombre;
                    document.getElementById('sede-address').textContent = s.direccion;
                    document.getElementById('sede-phone').textContent = 'Tel: ' + s.telefono;
                    const iframe = document.getElementById('sede-map-iframe');
                    if (s.latitud && s.longitud) {
                        iframe.src = `https://www.google.com/maps?q=${s.latitud},${s.longitud}&z=15&output=embed`;
                    } else {
                        iframe.src = `https://www.google.com/maps?q=${encodeURIComponent(s.direccion)}&output=embed`;
                    }
                } else {
                    info.style.display = 'none';
                    dom.style.display = 'block';
                    inputs.forEach(i => {
                        i.disabled = false;
                        i.setAttribute('required', 'required');
                    });
                }
            }

            function updateDistricts() {
                const provinceSelect = document.getElementById('province');
                const citySelect = document.getElementById('city');
                const selectedProvince = provinceSelect.value;

                // Limpiar opciones actuales
                citySelect.innerHTML = '<option value="">Seleccione un distrito</option>';

                if (selectedProvince && districtsByProvince[selectedProvince]) {
                    // Agregar distritos para la provincia seleccionada
                    districtsByProvince[selectedProvince].forEach(district => {
                        const option = document.createElement('option');
                        option.value = district;
                        option.textContent = district;
                        citySelect.appendChild(option);
                    });
                }

                updateShippingCost();
            }

            function updateShippingCost() {
                const provinceSelect = document.getElementById('province');
                const selectedProvince = provinceSelect.value;
                const shippingMessage = document.getElementById('shipping-cost-message');
                const shippingAmount = document.getElementById('shipping-cost-amount');
                const shippingCostInput = document.getElementById('shipping_cost');

                if (selectedProvince === 'Chiclayo') {
                    shippingMessage.style.display = 'block';
                    shippingAmount.textContent = 'S/ 5.00';
                    shippingCostInput.value = '5';
                } else if (selectedProvince === 'Lambayeque' || selectedProvince === 'Ferreñafe') {
                    shippingMessage.style.display = 'block';
                    shippingAmount.textContent = 'S/ 8.00';
                    shippingCostInput.value = '8';
                } else {
                    shippingMessage.style.display = 'none';
                    shippingCostInput.value = '0';
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('sede_id').addEventListener('change', toggleDomicilio);
                document.getElementById('province').addEventListener('change', updateDistricts);
                document.getElementById('province').addEventListener('change', updateShippingCost);

                // Inicializar
                toggleDomicilio();

                // Si hay valores antiguos (por validación fallida), cargar los distritos
                const oldProvince = "{{ old('state') }}";
                if (oldProvince) {
                    document.getElementById('province').value = oldProvince;
                    updateDistricts();
                    const oldCity = "{{ old('city') }}";
                    if (oldCity) {
                        setTimeout(() => {
                            document.getElementById('city').value = oldCity;
                        }, 100);
                    }
                    updateShippingCost();
                }
            });
        </script>
    @endpush
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
