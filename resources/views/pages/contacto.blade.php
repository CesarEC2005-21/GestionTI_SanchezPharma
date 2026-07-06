@extends('templates.app')

@section('title', 'Contacto')

@push('styles')
    @vite('resources/css/pages/style-contacto.css')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@section('content')
    <section class="contacto">
        <div class="contacto-container">
            <div class="contacto-form">
                <h1>Contáctanos</h1>
                <p>¿Tienes alguna duda, consulta o comentario sobre nosotros? <br>
                    Completa el siguiente formulario y nos pondremos en contacto contigo lo antes posible. <br>
                    Todos los campos marcados con * son obligatorios.</p>

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contacto.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nombre">Nombre completo *</label>
                        <input type="text" id="nombre" name="nombre" required value="{{ old('nombre') }}"
                            maxlength="50" placeholder="Ingresa tu nombre completo">
                        @error('nombre')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="correo">Correo electrónico *</label>
                        <input type="email" id="correo" name="correo" required value="{{ old('correo') }}"
                            maxlength="100" placeholder="ejemplo@correo.com">
                        @error('correo')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="asunto">Asunto *</label>
                        <input type="text" id="asunto" name="asunto" required maxlength="75"
                            value="{{ old('asunto') }}" maxlength="255" placeholder="¿Sobre qué quieres contactarnos?">
                        @error('asunto')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="sede_id">Sucursal de interés (opcional)</label>
                        <select id="sede_id" name="sede_id">
                            <option value="">Seleccione una sucursal</option>
                            @foreach ($sedes as $sede)
                                <option value="{{ $sede->id }}" {{ old('sede_id') == $sede->id ? 'selected' : '' }}>
                                    {{ $sede->nombre }} - {{ $sede->direccion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" required maxlength="255" placeholder="Escribe aquí tu mensaje...">{{ old('mensaje') }}</textarea>
                        @error('mensaje')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-enviar">
                        <i class="fas fa-paper-plane"></i> Enviar mensaje
                    </button>
                </form>

                <div class="info-adicional">
                    <h3>Otras formas de contacto</h3>
                    <p>Si prefieres, también puedes comunicarte con nosotros a través de los siguientes medios:</p>

                    <div class="contacto-directo">
                        <div class="contacto-item">
                            <i class="fas fa-phone-alt"></i>
                            <h4>Teléfono</h4>
                            <p>+51 987 987 980</p>
                            <p>Lunes a Viernes: 9am - 6pm</p>
                        </div>

                        <div class="contacto-item">
                            <i class="fas fa-envelope"></i>
                            <h4>Correo electrónico</h4>
                            <p>sanchezpharma14@gmail.com</p>
                            <p>Respuesta en 24 horas</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contacto-info">
                <h2>Nuestras sucursales</h2>
                <p>Contamos con {{ $sedes->count() }} locales estratégicamente ubicados para brindarte el mejor servicio:
                </p>

                <div id="mapa-sedes"></div>

                <div class="sedes-lista-container">
                    @foreach ($sedes as $sede)
                        <div class="sede-item">
                            <h3>{{ $sede->nombre }}</h3>
                            <p><i class="fas fa-map-marker-alt"></i> {{ $sede->direccion }}</p>
                            @if ($sede->telefono)
                                <p><i class="fas fa-phone"></i> {{ $sede->telefono }}</p>
                            @endif

                            <span class="estado {{ $sede->estado }}">
                                <i class="fas fa-{{ $sede->estado == 'abierto' ? 'check-circle' : 'times-circle' }}"></i>
                                {{ $sede->estado == 'abierto' ? 'Abierto ahora' : 'Cerrado' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar mapa
            const map = L.map('mapa-sedes').setView([-12.0464, -77.0428], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Agregar marcadores personalizados
            const greenIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            const redIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            // Agregar marcadores de sedes
            @foreach ($sedes as $sede)
                @if ($sede->latitud && $sede->longitud)
                    L.marker([{{ $sede->latitud }}, {{ $sede->longitud }}], {
                            icon: '{{ $sede->estado }}' === 'abierto' ? greenIcon : redIcon
                        }).addTo(map)
                        .bindPopup(`
                        <b>{{ $sede->nombre }}</b><br>
                        {{ $sede->direccion }}<br>
                        <small>Estado: <strong>{{ $sede->estado == 'abierto' ? 'Abierto' : 'Cerrado' }}</strong></small>
                    `);
                @endif
            @endforeach

            // Ajustar vista para mostrar todos los marcadores
            @if ($sedes->whereNotNull('latitud')->isNotEmpty())
                const markers = [
                    @foreach ($sedes as $sede)
                        @if ($sede->latitud && $sede->longitud)
                            [{{ $sede->latitud }}, {{ $sede->longitud }}],
                        @endif
                    @endforeach
                ];
                const bounds = L.latLngBounds(markers);
                map.fitBounds(bounds, {
                    padding: [50, 50]
                });
            @endif

            // Efecto de scroll suave para las sedes
            const sedeItems = document.querySelectorAll('.sede-item');
            sedeItems.forEach(item => {
                item.addEventListener('click', function() {
                    const sedeId = this.getAttribute('data-sede-id');
                    if (sedeId) {
                        document.getElementById('sede_id').value = sedeId;
                    }
                });
            });
        });
    </script>
@endpush
