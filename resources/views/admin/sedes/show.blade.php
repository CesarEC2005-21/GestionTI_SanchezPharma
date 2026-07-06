@extends('templates.appAdmin')
@section('title', 'Detalles de Sede')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/sedes/showStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="sede-detail-container">
    <div class="sede-header">
        <p>Bienvenido, {{ Auth::user()->name }}</p>
        <h1>Detalles de Sede: {{ $sede->nombre }}</h1>
        <p>Estás autenticado como Administrador</p>
    </div>

    <div class="sede-navigation">
        <h4>Acciones rápidas:</h4>
        <a href="{{ route('sedes.index')}}">Todas las Sedes</a>
        <a href="{{ route('homeAdmin')}}">Panel Principal</a>
    </div>

    <div class="sede-info">
        <div class="info-row">
            <span class="info-label">ID:</span>
            <span class="info-value">{{ $sede->id }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Nombre:</span>
            <span class="info-value">{{ $sede->nombre }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Dirección:</span>
            <span class="info-value">{{ $sede->direccion ?? 'No especificada' }}</span>
        </div>
        
        @if($sede->latitud && $sede->longitud)
        <div class="info-row">
            <span class="info-label">Coordenadas:</span>
            <span class="info-value">Lat: {{ $sede->latitud }}, Lng: {{ $sede->longitud }}</span>
        </div>
        @endif
        
        <div class="info-row">
            <span class="info-label">Teléfono:</span>
            <span class="info-value">{{ $sede->telefono ?? 'No especificado' }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Estado:</span>
            <span class="info-value {{ $sede->estado == 'abierto' ? 'status-open' : 'status-closed' }}">
                {{ $sede->estado == 'abierto' ? 'Abierto' : 'Cerrado' }}
            </span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Creado:</span>
            <span class="info-value">{{ $sede->created_at->format('d/m/Y H:i') }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Actualizado:</span>
            <span class="info-value">{{ $sede->updated_at->format('d/m/Y H:i') }}</span>
        </div>

        <div class="sede-actions">
            <a href="{{ route('sedes.edit', $sede->id) }}" class="btn btn-edit">
                <i class="fas fa-edit"></i> Editar Sede
            </a>
            <form action="{{ route('sedes.destroy', $sede->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete"
                         onclick="return confirm('¿Estás seguro de eliminar esta sede?')">
                    <i class="fas fa-trash-alt"></i> Eliminar Sede
                </button>
            </form>
        </div>
    </div>
    
    @if($sede->latitud && $sede->longitud)
    <div class="map-container">
        <h3><i class="fas fa-map-marked-alt"></i> Ubicación en el mapa</h3>
        <div id="map"></div>
    </div>
    @else
    <div class="no-coordinates">
        <i class="fas fa-map-marker-alt"></i> No se han registrado coordenadas para esta sede
    </div>
    @endif
    
    <a href="{{ route('sedes.index') }}" class="btn btn-back">
        <i class="fas fa-arrow-left"></i> Volver al listado
    </a>
</div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    @if($sede->latitud && $sede->longitud)
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar el mapa
            const map = L.map('map').setView([{{ $sede->latitud }}, {{ $sede->longitud }}], 15);
            
            // Añadir capa de mapa base
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Añadir marcador
            L.marker([{{ $sede->latitud }}, {{ $sede->longitud }}], {
                title: "{{ $sede->nombre }}"
            }).addTo(map).bindPopup(`
                <b>{{ $sede->nombre }}</b><br>
                {{ $sede->direccion ?? 'Dirección no disponible' }}
            `).openPopup();
        });
    </script>
    @endif
    <script>
        // Confirmación antes de eliminar
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.querySelector('form[action*="destroy"]');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    if (!confirm('¿Estás seguro de eliminar esta sede? Esta acción no se puede deshacer.')) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush
