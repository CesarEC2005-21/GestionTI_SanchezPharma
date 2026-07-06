@extends('templates.appAdmin')
@section('title', 'EditProduct')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/products/editStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
<div class="admin-product-container">
    <div class="superior-section">
        <p>Bienvenido, {{ Auth::user()->name }}</p>
        <h1>EDITAR PRODUCTO</h1>
        <p>Estás autenticado como Admin</p>
    </div>

    <div class="quick-navigation">
        <h4>Todas tus funcionalidades:</h4>
        <a href="{{ route('products.index')}}"> Volcer a Productos</a>
        <a href="{{ route('homeAdmin')}}">Panel</a>
    </div>

    <div class="container">
        <h1>Editar Producto</h1>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select name="categoria_id" id="categoria_id" class="form-select" required>
                    <option value="">Seleccione una categoría</option>
                    @foreach($category as $cat)
                        <option value="{{ $cat->id }}" {{ old('categoria_id', $product->categoria_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" maxlength="200" required value="{{ old('nombre', $product->nombre) }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Slug (URL amigable)</label>
                <input type="text" name="slug" id="slug" class="form-control"
                    value="{{ old('slug', $product->slug) }}" maxlength="80" readonly required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control">{{ old('descripcion', $product->descripcion) }}</textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Precio (S/.)</label>
                <input type="number" name="precio" class="form-control" min="0" step="0.01" required value="{{ old('precio', $product->precio) }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" min="0" required value="{{ old('stock', $product->stock) }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Imagen</label>
                <input type="file" name="imagen" class="form-control" accept="image/*" onchange="previewImage(event)">
                <div class="image-preview-container mt-2">
                    @if($product->imagen)
                        <img id="preview" src="{{ asset('storage/' . $product->imagen) }}" alt="Previa actual" style="max-height:120px;">
                    @else
                        <img id="preview" src="#" alt="Previa de la imagen" style="display:none; max-height:120px;">
                    @endif
                </div>
            </div>
            
            <div class="form-check mb-3">
                {{-- Campo oculto para garantizar que siempre se envíe el valor "0" si el checkbox está desmarcado --}}
                <input type="hidden" name="activo" value="0">
                <div class="checkbox-item">
                    <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1" {{ old('activo', $product->activo) ? 'checked' : '' }}>
                    <label class="form-check-label" for="activo">Activo</label>
                </div>
                
                <input type="hidden" name="destacado" value="0">
                <div class="checkbox-item">
                    <input 
                        class="form-check-input"
                        type="checkbox"
                        name="destacado"
                        id="destacado"
                        value="1"
                        {{ old('destacado', $product->destacado) ? 'checked' : '' }}
                        {{ $product->destacado || $destacadosCount < 10 ? '' : 'disabled' }}
                    >
                    <label class="form-check-label" for="destacado">Destacar producto (máx. 10)</label>
                    @if($destacadosCount >= 10 && !$product->destacado)
                        <small class="text-danger d-block">Límite de productos destacados alcanzado.</small>
                    @endif
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>

    <!-- Nueva sección para gestión de valoraciones -->
    <div class="valoraciones-section mt-5">
        <h2>Gestión de Valoraciones</h2>
                
        <!-- Mostrar promedio de valoraciones -->
        <div class="valoracion-promedio mb-3">
            <h4>Valoración promedio del producto:</h4>
            @php
                $promedio = $product->promedioCalificaciones();
                $calificacionRedondeada = round($promedio * 2) / 2;
                $totalValoraciones = $product->contarValoraciones();
            @endphp
            <div class="estrellas-admin">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $calificacionRedondeada)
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
        
        <!-- Listado de valoraciones -->
        <div class="valoraciones-list">
            <h4>Comentarios de clientes:</h4>
                        
            @forelse($product->valoraciones()->with('usuario')->latest()->get() as $valoracion)
                <div class="valoracion-item card mb-3">
                    <div class="card-body">
                        <div class="valoracion-header d-flex justify-content-between">
                            <div class="valoracion-info">
                                <strong>{{ $valoracion->usuario->name }}</strong>
                                <div class="valoracion-estrellas">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $valoracion->calificacion)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                                <small class="text-muted">{{ $valoracion->fecha->format('d/m/Y H:i') }}</small>
                            </div>
                                                        
                            <!-- Botón para eliminar valoración -->
                            <form action="{{ route('admin.valoraciones.destroy', $valoracion) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                     onclick="return confirm('¿Estás seguro de eliminar esta valoración?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </div>
                                                
                        @if($valoracion->comentario)
                            <div class="valoracion-comentario mt-2">
                                <p class="mb-0">{{ $valoracion->comentario }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    Este producto no tiene valoraciones aún.
                </div>
            @endforelse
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
    const nombreInput = document.querySelector('input[name="nombre"]');
    const slugInput = document.getElementById('slug');
    
    function string_to_slug(str) {
        return str
            .toLowerCase()
            .normalize('NFD')                 // Quita acentos
            .replace(/[\u0300-\u036f]/g, '')  // Quita diacríticos
            .replace(/[^a-z0-9]+/g, '-')      // Reemplaza todo menos a-z y 0-9 por guiones
            .replace(/(^-|-$)+/g, '')         // Quita guiones al inicio/final
            .replace(/-{2,}/g, '-');          // Quita guiones dobles
    }
    
    nombreInput.addEventListener('input', function () {
        slugInput.value = string_to_slug(this.value);
    });
    
    // Si hay valor al cargar, genera el slug por si acaso
    if (nombreInput.value) {
        slugInput.value = string_to_slug(nombreInput.value);
    }
});
</script>
@endpush
