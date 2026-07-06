@extends('templates.appAdmin')

@section('title', 'CreateProduct')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/products/createStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
<div class="admin-dashboard">
    <div class="welcome-section">
        <h1>Crear Nuevo Producto</h1>
        <p>Bienvenido, {{ Auth::user()->name }}. Estás autenticado como Administrador.</p>
    </div>

    <div class="admin-actions">
        <a href="{{ route('products.index')}}" class="btn-secondary">
            <i class="fas fa-boxes"></i> Productos
        </a>
        <a href="{{ route('homeAdmin')}}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Panel
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-plus-circle"></i> Formulario de Nuevo Producto
        </div>
        
        <div class="form-container">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong><i class="fas fa-exclamation-triangle"></i> Por favor corrige los siguientes errores:</strong>
                    <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="categoria_id">Categoría</label>
                    <select name="categoria_id" id="categoria_id" class="form-select" required>
                        <option value="">Seleccione una categoría</option>
                        @foreach($category as $cat)
                            <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre del Producto</label>
                    <input type="text" name="nombre" id="nombre" class="form-control"
                            maxlength="200" required value="{{ old('nombre') }}"
                           placeholder="Ej. Amoxicilina">
                </div>

                <div class="form-group">
                    <label for="slug">Slug (URL amigable)</label>
                    <input type="text" name="slug" id="slug" class="form-control"
                        value="{{ old('slug') }}" maxlength="80" readonly required>
                </div>
                                                        
                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control"
                              placeholder="Descripción detallada del producto">{{ old('descripcion') }}</textarea>
                </div>
                                    
                <div class="form-group">
                    <label for="precio">Precio (S/.)</label>
                    <input type="number" name="precio" id="precio" class="form-control"
                            min="0" step="0.01" required value="{{ old('precio') }}"
                           placeholder="0.00">
                </div>
                                    
                <div class="form-group">
                    <label for="stock">Stock Disponible</label>
                    <input type="number" name="stock" id="stock" class="form-control"
                            min="0" required value="{{ old('stock', 0) }}">
                </div>
                                    
                <div class="form-group">
                    <label for="imagen">Imagen del Producto</label>
                    <input type="file" name="imagen" id="imagen" class="form-control"
                            accept="image/*" onchange="previewImage(event)">
                    <div class="mt-2">
                        <img id="preview" src="#" alt="Previa de la imagen" style="display:none;">
                    </div>
                </div>
                                    
                <div class="form-check">
                    <input type="hidden" name="activo" value="0">
                    <input class="form-check-input" type="checkbox" name="activo" id="activo"
                            value="1" {{ old('activo', 1) ? 'checked' : '' }}>
                    <label class="form-check-label" for="activo">Producto Activo</label>
                </div>
                                    
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Guardar Producto
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    let input = event.target;
    let reader = new FileReader();
    reader.onload = function(){
        let img = document.getElementById('preview');
        img.src = reader.result;
        img.style.display = 'block';
    }
    if(input.files && input.files[0]){
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const nombreInput = document.getElementById('nombre');
    const slugInput = document.getElementById('slug');

    function string_to_slug(str) {
        return str
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/(^-|-$)+/g, '')
            .replace(/-{2,}/g, '-');
    }

    nombreInput.addEventListener('input', function () {
        slugInput.value = string_to_slug(this.value);
    });

    // Si ya hay valor al cargar (por old), genera el slug
    if (nombreInput.value) {
        slugInput.value = string_to_slug(nombreInput.value);
    }
});
</script>
@endpush
