@extends('templates.appAdmin')

@section('title', 'Gestión de Productos')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/products/indexStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
    <style>

    </style>
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Gestión de Productos</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Aquí puedes administrar todos los productos del sistema.</p>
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

        <div class="admin-actions">
            <a href="{{ route('products.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> Nuevo Producto
            </a>
            <a href="{{ route('homeAdmin') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Panel
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-users"></i> Listado de Productos
                <div class="search-form">
                    <form method="GET" action="{{ route('products.index') }}" style="display: flex; gap: 8px;">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Buscar productos...">

                        <button type="submit">
                            <i class="fas fa-search"></i> Buscar
                        </button>

                        @if (request('search'))
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        @endif
                    </form>
                </div>
            </div>
            @if (request('search'))
                <div class="alert alert-info mt-2">
                    Se encontraron {{ $productos->total() }} productos para el término:
                    "<strong>{{ request('search') }}</strong>"
                </div>
            @else
                <div class="alert alert-secondary mt-2">
                    Total de productos: <strong>{{ $productos->total() }}</strong>
                </div>
            @endif
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Categoría</th>
                                <th>Nombre</th>
                                <th>Slug</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Imagen</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productos as $producto)
                                <tr>
                                    <td><span class="badge badge-primary">#{{ $producto->id }}</span></td>
                                    <td>{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</td>
                                    <td>{{ $producto->nombre }}</td>
                                    <td>{{ $producto->slug }}</td>
                                    <td class="price-tag">S/. {{ number_format($producto->precio, 2) }}</td>
                                    <td class="stock-info {{ $producto->stock <= 10 ? 'stock-low' : 'stock-ok' }}">
                                        {{ $producto->stock }} unidades
                                    </td>
                                    <td>
                                        @if ($producto->imagen)
                                            <img src="{{ asset('storage/' . $producto->imagen) }}"
                                                alt="Imagen del producto" class="product-image">
                                        @else
                                            <div class="no-image">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($producto->activo)
                                            <span class="badge badge-success">Activo</span>
                                        @else
                                            <span class="badge badge-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('products.show', $producto) }}" class="btn btn-info btn-sm"
                                                title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('products.edit', $producto) }}"
                                                class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $producto) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="from" value="index">
                                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"
                                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                                    <i class="fas fa-trash-alt"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fas fa-box-open"></i>
                                            <h4>No hay productos registrados</h4>
                                            <p>Comienza agregando tu primer producto</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                @if ($productos->hasPages())
                    <nav class="custom-pagination">
                        <ul>
                            {{-- Botón anterior --}}
                            @if ($productos->onFirstPage())
                                <li class="disabled"><span>&laquo; Anterior</span></li>
                            @else
                                <li><a href="{{ $productos->previousPageUrl() }}">&laquo; Anterior</a></li>
                            @endif

                            {{-- Números de página --}}
                            @foreach ($productos->getUrlRange(1, $productos->lastPage()) as $page => $url)
                                @if ($page == $productos->currentPage())
                                    <li class="active"><span>{{ $page }}</span></li>
                                @else
                                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach

                            {{-- Botón siguiente --}}
                            @if ($productos->hasMorePages())
                                <li><a href="{{ $productos->nextPageUrl() }}">Siguiente &raquo;</a></li>
                            @else
                                <li class="disabled"><span>Siguiente &raquo;</span></li>
                            @endif
                        </ul>
                    </nav>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        // Confirmación antes de eliminar
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('form[action*="destroy"]');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm(
                            '¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.'
                        )) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush
