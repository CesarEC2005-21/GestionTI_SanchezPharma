@extends('templates.appAdmin')
@section('title', 'ShowCategory')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/categories/showStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="category-detail-container">
        <div class="welcome-section">
            <h1>Detalle de Categoría</h1>
            <p>Bienvenido, {{ Auth::user()->name }} - Estás autenticado como Administrador</p>
        </div>

        <div class="quick-actions">
            <h4>Acciones rápidas:</h4>
            <a href="{{ route('categories.index') }}">Categorías</a>
            <a href="{{ route('homeAdmin') }}">Panel Principal</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="detail-card">
            <h1>{{ $category->nombre }}</h1>
            
            <div class="category-detail">
                <strong>ID:</strong>
                <span>{{ $category->id }}</span>
            </div>
            
            <div class="category-detail">
                <strong>Nombre:</strong>
                <span>{{ $category->nombre }}</span>
            </div>
            
            <div class="category-detail">
                <strong>Slug:</strong>
                <span>{{ $category->slug }}</span>
            </div>
            
            <div class="category-detail">
                <strong>Descripción:</strong>
                <p>{{ $category->descripcion ?? '' }}</p>
            </div>

            <div class="action-buttons">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar categoría
                </a>
                <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"
                        onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">
                        <i class="fas fa-trash-alt"></i> Eliminar
                    </button>
                </form>
            </div>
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
                    if (!confirm('¿Estás seguro de eliminar esta categoría? Esta acción no se puede deshacer.')) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush
