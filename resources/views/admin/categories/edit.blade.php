@extends('templates.appAdmin')
@section('title', 'EditCategory')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/categories/editStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <section class="homeAdmin">
        <div class="superior-section">
            <p>Bienvenido, {{ Auth::user()->name }}</p>
            <h1>EDITAR CATEGORÍA</h1>
            <p>Estás autenticado como Admin</p>
        </div>
        
        <div>
            <h4>Todas tus funcionalidades:</h4>
            <a href="{{ route('categories.index') }}">Categorías</a>
            <a href="{{ route('homeAdmin')}}">Panel</a>
        </div>
        
        <div class="container">
            <h1>Editar Categoría</h1>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $category->nombre) }}"
                        maxlength="40" required>
                </div>
                
                <div class="mb-3">
                    <label>Slug (URL amigable)</label>
                    <input type="text" name="slug" id="slug" class="form-control"
                        value="{{ old('slug', $category->slug) }}" maxlength="80" readonly required>
                </div>
                
                <div class="mb-3">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control">{{ old('descripcion', $category->descripcion) }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nombreInput = document.querySelector('input[name="nombre"]');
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
            
            // Actualiza el slug cuando el nombre cambia
            nombreInput.addEventListener('input', function() {
                slugInput.value = string_to_slug(this.value);
            });
            
            // Si hay valor al cargar, asegura que el slug se muestre correctamente
            if (nombreInput.value) {
                slugInput.value = string_to_slug(nombreInput.value);
            }
        });
    </script>
@endpush
