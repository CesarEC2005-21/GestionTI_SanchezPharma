@extends('templates.appAdmin')

@section('title', 'CreateCategory')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/categories/createStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Crear Nueva Categoría</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Estás autenticado como Administrador.</p>
        </div>

        <div class="admin-actions">
            <a href="{{ route('categories.index') }}" class="btn-secondary">
                <i class="fas fa-tags"></i> Categorías
            </a>
            <a href="{{ route('homeAdmin') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Panel
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i> Formulario de Nueva Categoría
            </div>
            <div class="form-container">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-triangle"></i> Por favor corrige los siguientes
                            errores:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nombre">Nombre de la categoría</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}"
                            maxlength="40" required placeholder="Ej. Electrónica, Ropa, Hogar">
                    </div>

                    <div class="form-group">
                        <label for="slug">Slug (URL amigable)</label>
                        <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug') }}"
                            maxlength="80" readonly required>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" placeholder="Descripción opcional de la categoría">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Guardar Categoría
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nombreInput = document.getElementById('nombre');
            const slugInput = document.getElementById('slug');

            function string_to_slug(str) {
                return str
                    .toLowerCase()
                    .normalize('NFD') // Quita acentos
                    .replace(/[\u0300-\u036f]/g, '') // Quita diacríticos
                    .replace(/[^a-z0-9]+/g, '-') // Reemplaza todo menos a-z y 0-9 por guiones
                    .replace(/(^-|-$)+/g, '') // Quita guiones al inicio/final
                    .replace(/-{2,}/g, '-'); // Quita guiones dobles
            }

            nombreInput.addEventListener('input', function() {
                slugInput.value = string_to_slug(this.value);
            });

            // Si hay un valor al cargar la página, genera el slug
            if (nombreInput.value) {
                slugInput.value = string_to_slug(nombreInput.value);
            }
        });
    </script>
@endpush
