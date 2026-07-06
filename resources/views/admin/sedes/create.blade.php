@extends('templates.appAdmin')

@section('title', 'Crear Nueva Sede')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/sedes/createStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Crear Nueva Sede</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Estás autenticado como Administrador.</p>
        </div>

        <div class="admin-actions">
            <a href="{{ route('sedes.index')}}" class="btn-secondary">
                <i class="fas fa-building"></i> Todas las Sedes
            </a>
            <a href="{{ route('homeAdmin')}}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Panel Principal
            </a>
        </div>

        <div class="card">
            <form action="{{ route('sedes.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required
                           placeholder="Ej. Sede Principal" value="{{ old('nombre') }}">
                    @error('nombre') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" required
                           placeholder="Dirección completa" value="{{ old('direccion') }}">
                    @error('direccion') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="map-container">
                    <h3><i class="fas fa-map-marked-alt"></i> Ubicación en el mapa</h3>
                    <div id="map"></div>
                    <div class="coordinates-info">
                        <p><i class="fas fa-info-circle"></i> Haz clic en el mapa para establecer la ubicación o usa tu ubicación actual:</p>
                        <button type="button" id="geolocate-btn" class="location-btn">
                            <i class="fas fa-location-arrow"></i> Usar mi ubicación actual
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="latitud">Latitud</label>
                    <input type="number" step="0.0000001" id="latitud" name="latitud" required
                            class="form-control coordinate-input" value="{{ old('latitud') }}"
                           placeholder="Ej. -12.046374">
                    @error('latitud') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="longitud">Longitud</label>
                    <input type="number" step="0.0000001" id="longitud" name="longitud" required
                            class="form-control coordinate-input" value="{{ old('longitud') }}"
                           placeholder="Ej. -77.042793">
                    @error('longitud') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" class="form-control"
                           maxlength="9" placeholder="Ej. 987654321" value="{{ old('telefono') }}"
                           oninput="this.value = this.value.replace(/\D/g, '')" />
                    @error('telefono') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="estado">Estado *</label>
                    <select id="estado" name="estado" class="form-select" required>
                        @foreach($estados as $valor => $texto)
                            <option value="{{ $valor }}" {{ old('estado') == $valor ? 'selected' : '' }}>
                                {{ $texto }}
                            </option>
                        @endforeach
                    </select>
                    @error('estado') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-actions">
                    <a href="{{ route('sedes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Crear Sede
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Coordenadas iniciales (centro de Lima por defecto)
            const defaultLat = -12.0464;
            const defaultLng = -77.0428;
            
            // Inicializar el mapa
            const map = L.map('map').setView([defaultLat, defaultLng], 13);
            
            // Añadir capa de mapa base
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Crear marcador arrastrable
            const marker = L.marker([defaultLat, defaultLng], {
                draggable: true
            }).addTo(map).bindPopup("Ubicación de la nueva sede");

            // Actualizar campos al mover marcador
            marker.on('dragend', function(e) {
                const pos = marker.getLatLng();
                document.getElementById('latitud').value = pos.lat.toFixed(7);
                document.getElementById('longitud').value = pos.lng.toFixed(7);
                
                // Actualizar dirección aproximada
                updateAddressFromCoordinates(pos.lat, pos.lng);
            });

            // Actualizar marcador y campos al hacer clic en el mapa
            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                document.getElementById('latitud').value = e.latlng.lat.toFixed(7);
                document.getElementById('longitud').value = e.latlng.lng.toFixed(7);
                
                // Actualizar dirección aproximada
                updateAddressFromCoordinates(e.latlng.lat, e.latlng.lng);
            });

            // Actualizar marcador cuando se editan manualmente las coordenadas
            document.querySelectorAll('.coordinate-input').forEach(input => {
                input.addEventListener('change', function() {
                    const lat = parseFloat(document.getElementById('latitud').value) || defaultLat;
                    const lng = parseFloat(document.getElementById('longitud').value) || defaultLng;
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], 15);
                });
            });

            // Botón para geolocalización
            document.getElementById('geolocate-btn').addEventListener('click', function() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            
                            marker.setLatLng([lat, lng]);
                            map.setView([lat, lng], 15);
                            document.getElementById('latitud').value = lat.toFixed(7);
                            document.getElementById('longitud').value = lng.toFixed(7);
                            
                            // Actualizar dirección aproximada
                            updateAddressFromCoordinates(lat, lng);
                        },
                        function(error) {
                            alert('No se pudo obtener tu ubicación: ' + error.message);
                        }
                    );
                } else {
                    alert('Geolocalización no es soportada por tu navegador');
                }
            });

            // Función para actualizar dirección desde coordenadas
            function updateAddressFromCoordinates(lat, lng) {
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        if(data.address) {
                            let address = '';
                            if(data.address.road) address += data.address.road + ', ';
                            if(data.address.suburb) address += data.address.suburb + ', ';
                            if(data.address.city_district) address += data.address.city_district + ', ';
                            if(data.address.city) address += data.address.city + ', ';
                            if(data.address.country) address += data.address.country;
                            document.getElementById('direccion').value = address;
                        }
                    })
                    .catch(error => console.error('Error al obtener dirección:', error));
            }
        });
    </script>
@endpush
