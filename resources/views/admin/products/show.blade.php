@extends('templates.appAdmin')
@section('title', 'ShowProduct')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/products/showStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="product-detail-container">
        <div class="welcome-section">
            <p>Bienvenido, {{ Auth::user()->name }}</p>
            <h1>Detalle de Producto</h1>
            <p>Estás autenticado como Administrador</p>
        </div>

        <div class="quick-actions">
            <h4>Acciones rápidas:</h4>
            <a href="{{ route('products.index') }}">Productos</a>
            <a href="{{ route('homeAdmin') }}">Panel Principal</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="detail-card">
            <h1>{{ $product->nombre }}</h1>
            
            <!-- Agregar sección de valoraciones promedio -->
            <div class="product-detail">
                <strong>Valoración promedio:</strong>
                @php
                    $promedio = $product->promedioCalificaciones();
                    $calificacionRedondeada = round($promedio * 2) / 2; // Permite medias estrellas
                    $totalValoraciones = $product->contarValoraciones();
                @endphp
                <div class="estrellas-admin">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $calificacionRedondeada)
                            <i class="fas fa-star"></i>
                        @elseif($i - 0.5 <= $calificacionRedondeada)
                            <i class="fas fa-star-half-alt"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                    <span class="valoracion-texto">
                        {{ number_format($promedio, 1) }} ({{ $totalValoraciones }} valoraciones)
                    </span>
                </div>
            </div>

            <div class="product-detail">
                <strong>Categoría:</strong>
                <span>{{ $product->categoria?->nombre ?? 'Sin categoría' }}</span>
            </div>

            <div class="product-detail">
                <strong>Descripción:</strong>
                <p>{{ $product->descripcion }}</p>
            </div>

            <div class="product-detail">
                <strong>Slug (URL Amigable):</strong>
                <span>{{ $product->slug }}</span>
            </div>

            <div class="product-detail">
                <strong>Precio:</strong>
                <span>S/. {{ number_format($product->precio, 2) }}</span>
            </div>

            <div class="product-detail">
                <strong>Stock disponible:</strong>
                <span @if($product->stock <= 10) data-stock-low="true" @endif>{{ $product->stock }} unidades</span>
            </div>

            <div class="product-detail">
                <strong>Estado:</strong>
                @if ($product->activo)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-secondary">Inactivo</span>
                @endif
            </div>

            <div class="product-detail">
                <strong>Imagen:</strong>
                @if ($product->imagen)
                    <img src="{{ asset('storage/' . $product->imagen) }}" alt="Imagen del producto" class="product-image">
                @else
                    <span class="text-muted">No hay imagen disponible</span>
                @endif
            </div>

            <div class="action-buttons">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar producto
                </a>
            </div>

            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <input type="hidden" name="from" value="show">
                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"
                    onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                    <i class="fas fa-trash-alt"></i> Eliminar
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        // Confirmación antes de eliminar
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.querySelector('form[action*="destroy"]');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    if (!confirm('¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.')) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush
