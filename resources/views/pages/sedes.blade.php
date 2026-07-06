@extends('templates.app')

@section('title', 'Nuestras Sedes')

@push('styles')
    @vite('resources/css/pages/style-sedes.css')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@section('content')
    <div class="title">
        <h1>Nuestras Sedes</h1>
        <p class="header-description">Encuentra nuestras ubicaciones y visita la más cercana a ti</p>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="sede-selector">
                <select id="sede-select">
                    <option value="">Selecciona una sede</option>
                    @foreach ($sedes as $sede)
                        <option value="{{ $sede->id }}" data-lat="{{ $sede->latitud }}"
                            data-lng="{{ $sede->longitud }}">
                            {{ $sede->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="sede-list">
                @foreach ($sedes as $sede)
                    <div class="sede-item" data-id="{{ $sede->id }}" data-lat="{{ $sede->latitud }}"
                        data-lng="{{ $sede->longitud }}" onclick="showSede(this, {{ $sede->id }})">
                        <strong>{{ $sede->nombre }}</strong>
                        <div>{{ $sede->direccion ?? 'Dirección no disponible' }}</div>
                        <div>Tel: {{ $sede->telefono ?? 'N/A' }}</div>
                        <div>Estado: {{ $sede->estado == 'abierto' ? '🟢 Abierto' : '🔴 Cerrado' }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="map-container">
            <div id="map"></div>
        </div>
    </div>

    <style>

    </style>

    <script>
        // Esperar a que el DOM esté completamente cargado
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar el mapa
            const map = L.map('map').setView([-12.0464, -77.0428], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Marcadores para cada sede
            const markers = {};
            @foreach ($sedes as $sede)
                @if ($sede->latitud && $sede->longitud)
                    markers[{{ $sede->id }}] = L.marker([{{ $sede->latitud }}, {{ $sede->longitud }}], {
                        title: "{{ $sede->nombre }}"
                    }).addTo(map).bindPopup(`
                <b>{{ $sede->nombre }}</b><br>
                {{ $sede->direccion ?? 'Dirección no disponible' }}<br>
                Tel: {{ $sede->telefono ?? 'N/A' }}<br>
                Estado: {{ $sede->estado == 'abierto' ? 'Abierto' : 'Cerrado' }}
            `);
                @endif
            @endforeach

            // Función para mostrar una sede específica
            window.showSede = function(element, sedeId) {
                // Remover clase active de todos los items
                document.querySelectorAll('.sede-item').forEach(item => {
                    item.classList.remove('active');
                });

                // Añadir clase active al item seleccionado
                element.classList.add('active');

                // Centrar el mapa en la sede seleccionada
                if (markers[sedeId]) {
                    map.setView(markers[sedeId].getLatLng(), 15);
                    markers[sedeId].openPopup();
                }

                // Actualizar el select
                document.getElementById('sede-select').value = sedeId;
            }

            // Manejar cambio en el select
            document.getElementById('sede-select').addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    const sedeId = parseInt(selectedOption.value);
                    const lat = parseFloat(selectedOption.dataset.lat);
                    const lng = parseFloat(selectedOption.dataset.lng);

                    if (markers[sedeId]) {
                        map.setView([lat, lng], 15);
                        markers[sedeId].openPopup();

                        // Resaltar el item en la lista
                        document.querySelectorAll('.sede-item').forEach(item => {
                            item.classList.remove('active');
                            if (parseInt(item.dataset.id) === sedeId) {
                                item.classList.add('active');
                            }
                        });
                    }
                }
            });

            // Mostrar la primera sede por defecto
            @if ($sedes->count() > 0)
                @if ($sedes[0]->latitud && $sedes[0]->longitud)
                    document.querySelector('.sede-item').classList.add('active');
                    map.setView([{{ $sedes[0]->latitud }}, {{ $sedes[0]->longitud }}], 15);
                    markers[{{ $sedes[0]->id }}].openPopup();
                @endif
            @endif
        });
    </script>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
@endpush
