@extends('templates.appAdmin')
@section('title', 'Editar Sede')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/sedes/editStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="admin-container">
    <div class="apartado-superior">
        <p>Bienvenido, {{ Auth::user()->name }}</p>
        <h1>Editar Sede: {{ $sede->nombre }}</h1>
        <p>Estás autenticado como Admin</p>
    </div>

    <div class="admin-navigation">
        <h4>Acciones rápidas:</h4>
        <a href="{{ route('sedes.index')}}">Todas las Sedes</a>
        <a href="{{ route('homeAdmin')}}">Panel Principal</a>
    </div>

    <form class="edit-form" action="{{ route('sedes.update', $sede->id) }}" method="POST">
        @csrf
        @method('PUT')
                
        <div class="form-group">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $sede->nombre) }}" required>
            @error('nombre') <div class="error">{{ $message }}</div> @enderror
        </div>
                
        <div class="form-group">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $sede->direccion) }}">
            @error('direccion') <div class="error">{{ $message }}</div> @enderror
        </div>
                
        <div class="map-container">
            <h3>Ubicación en el mapa</h3>
            <div id="map"></div>
            <div class="coordinates-info">
                <p>Haz clic en el mapa para establecer la ubicación o edita manualmente las coordenadas:</p>
            </div>
        </div>
                
        <div class="form-group">
            <label for="latitud">Latitud</label>
            <input type="number" step="0.0000001" id="latitud" name="latitud"
                    value="{{ old('latitud', $sede->latitud) }}" class="coordinate-input">
            @error('latitud') <div class="error">{{ $message }}</div> @enderror
        </div>
                
        <div class="form-group">
            <label for="longitud">Longitud</label>
            <input type="number" step="0.0000001" id="longitud" name="longitud"
                    value="{{ old('longitud', $sede->longitud) }}" class="coordinate-input">
            @error('longitud') <div class="error">{{ $message }}</div> @enderror
        </div>
                
        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="9"
                    value="{{ old('telefono', $sede->telefono) }}"
                    oninput="this.value = this.value.replace(/\D/g, '')" />
            @error('telefono') <div class="error">{{ $message }}</div> @enderror
        </div>
                
        <div class="form-group">
            <label for="estado">Estado *</label>
            <select id="estado" name="estado" required>
                @foreach($estados as $valor => $texto)
                    <option value="{{ $valor }}" {{ old('estado', $sede->estado) == $valor ? 'selected' : '' }}>
                        {{ $texto }}
                    </option>
                @endforeach
            </select>
            @error('estado') <div class="error">{{ $message }}</div> @enderror
        </div>
                
        <div class="btn-container">
            <a href="{{ route('sedes.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Actualizar Sede</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
        
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Coordenadas iniciales (de la sede o por defecto)
            const initialLat = {{ $sede->latitud ?? -12.0464 }};
            const initialLng = {{ $sede->longitud ?? -77.0428 }};
                        
            // Inicializar el mapa
            const map = L.map('map').setView([initialLat, initialLng], 15);
                        
            // Añadir capa de mapa base
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Crear marcador arrastrable
            const marker = L.marker([initialLat, initialLng], {
                draggable: true
            }).addTo(map).bindPopup("Ubicación de la sede").openPopup();

            // Actualizar campos al mover marcador
            marker.on('dragend', function(e) {
                const pos = marker.getLatLng();
                document.getElementById('latitud').value = pos.lat.toFixed(7);
                document.getElementById('longitud').value = pos.lng.toFixed(7);
            });

            // Actualizar marcador al hacer clic en el mapa
            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                document.getElementById('latitud').value = e.latlng.lat.toFixed(7);
                document.getElementById('longitud').value = e.latlng.lng.toFixed(7);
            });

            // Actualizar marcador cuando se editan manualmente las coordenadas
            document.querySelectorAll('.coordinate-input').forEach(input => {
                input.addEventListener('change', function() {
                    const lat = parseFloat(document.getElementById('latitud').value) || initialLat;
                    const lng = parseFloat(document.getElementById('longitud').value) || initialLng;
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], 15);
                });
            });

            // Geocodificación inversa al hacer clic en el mapa (opcional)
            map.on('click', async function(e) {
                try {
                    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`);
                    const data = await response.json();
                    if(data.address) {
                        let address = '';
                        if(data.address.road) address += data.address.road + ', ';
                        if(data.address.city) address += data.address.city + ', ';
                        if(data.address.country) address += data.address.country;
                        document.getElementById('direccion').value = address;
                    }
                } catch (error) {
                    console.error('Error al obtener dirección:', error);
                }
            });
        });
    </script>
@endpush
