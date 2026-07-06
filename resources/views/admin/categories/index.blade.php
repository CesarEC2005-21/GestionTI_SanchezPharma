@extends('templates.appAdmin')

@section('title', 'Gestión de Categorías')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/categories/indexStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Gestión de Categorías</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Aquí puedes administrar todas las categorías del sistema.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="admin-actions">
            <a href="{{ route('categories.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> Nueva Categoría
            </a>
            <a href="{{ route('homeAdmin') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Panel
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <i class="fas fa-list"></i> Listado de Categorías
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Slug</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $categoria)
                            <tr>
                                <td><span class="badge badge-primary">#{{ $categoria->id }}</span></td>
                                <td>
                                    <span class="category-name">{{ $categoria->nombre }}</span>
                                </td>
                                <td>
                                    <span class="category-slug">{{ $categoria->slug }}</span>
                                </td>
                                <td>
                                    @if($categoria->descripcion)
                                        <span class="category-description" title="{{ $categoria->descripcion }}">
                                            {{ $categoria->descripcion }}
                                        </span>
                                    @else
                                        <span class="category-description no-description">Sin descripción</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('categories.show', $categoria) }}" class="btn btn-info btn-sm" title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('categories.edit', $categoria) }}" class="btn btn-warning btn-sm" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('categories.destroy', $categoria) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="fas fa-tags"></i>
                                            <h4>No hay categorías registradas</h4>
                                            <p>Comienza agregando tu primera categoría</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                @if ($categorias->hasPages())
                    <nav class="custom-pagination">
                        <ul>
                            {{-- Botón anterior --}}
                            @if ($categorias->onFirstPage())
                                <li class="disabled"><span>&laquo; Anterior</span></li>
                            @else
                                <li><a href="{{ $categorias->previousPageUrl() }}">&laquo; Anterior</a></li>
                            @endif

                            {{-- Números de página --}}
                            @foreach ($categorias->getUrlRange(1, $categorias->lastPage()) as $page => $url)
                                @if ($page == $categorias->currentPage())
                                    <li class="active"><span>{{ $page }}</span></li>
                                @else
                                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach

                            {{-- Botón siguiente --}}
                            @if ($categorias->hasMorePages())
                                <li><a href="{{ $categorias->nextPageUrl() }}">Siguiente &raquo;</a></li>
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
                    if (!confirm('¿Estás seguro de eliminar esta categoría? Esta acción no se puede deshacer.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush