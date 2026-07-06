@extends('templates.appAdmin')

@section('title', 'Gestión de Órdenes')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/orders/indexStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Gestión de Órdenes</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Aquí puedes administrar todas las órdenes del sistema.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <i class="fas fa-shopping-cart"></i> Listado de Órdenes
                <div class="search-form">
                    <form method="GET" action="{{ route('orders.index') }}" style="display: flex; gap: 8px;">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Buscar cliente, DNI o username...">

                        {{-- Campo de búsqueda por fecha con ícono --}}
                        <div style="position: relative;">
                            <input type="date" name="fecha" value="{{ request('fecha') }}" style="padding-left: 30px;">
                            <i class="fas fa-calendar-alt"
                                style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: gray;"></i>
                        </div>

                        <button type="submit">
                            <i class="fas fa-search"></i> Buscar
                        </button>

                        @if (request()->has('search') || request()->has('fecha'))
                            <a href="{{ route('orders.index', request()->except('search', 'fecha', 'page')) }}"
                                class="btn btn-secondary">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        @endif
                    </form>
                </div>
            </div>
            @if (request('search'))
                <div class="alert alert-info mt-2">
                    Se encontraron {{ $orders->total() }} ordenes para el término:
                    "<strong>{{ request('search') }}</strong>"
                </div>
            @else
                <div class="alert alert-secondary mt-2">
                    Total de ordenes: <strong>{{ $orders->total() }}</strong>
                </div>
            @endif
            <div class="card-body">
                <!-- Filtros por estado -->
                <div class="status-filter">
                    <a href="{{ route('orders.index') }}" class="{{ !request('status') ? 'active' : '' }}">Todas</a>
                    <a href="{{ route('orders.index', ['status' => 'pendiente']) }}"
                        class="{{ request('status') == 'pendiente' ? 'active' : '' }}">Pendientes</a>
                    <a href="{{ route('orders.index', ['status' => 'pagado']) }}"
                        class="{{ request('status') == 'pagado' ? 'active' : '' }}">Pagadas</a>
                    <a href="{{ route('orders.index', ['status' => 'enviado']) }}"
                        class="{{ request('status') == 'enviado' ? 'active' : '' }}">Enviadas</a>
                    <a href="{{ route('orders.index', ['status' => 'completado']) }}"
                        class="{{ request('status') == 'completado' ? 'active' : '' }}">Completadas</a>
                    <a href="{{ route('orders.index', ['status' => 'cancelado']) }}"
                        class="{{ request('status') == 'cancelado' ? 'active' : '' }}">Canceladas</a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Sede</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><span class="badge badge-primary">#{{ $order->id }}</span></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->fecha->format('d/m/Y H:i') }}</td>
                                    <td class="price-tag">S/.{{ number_format($order->total, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $order->estado }}">
                                            {{ ucfirst($order->estado) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->sede->nombre ?? 'N/A' }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-primary btn-sm"
                                                title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if ($order->estado === 'cancelado')
                                                <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"
                                                        onclick="return confirm('¿Estás seguro de eliminar esta orden cancelada?')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fas fa-shopping-cart"></i>
                                            <h4>No hay órdenes registradas</h4>
                                            <p>No se encontraron órdenes con los filtros seleccionados</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                @if ($orders->hasPages())
                    <nav class="custom-pagination">
                        <ul>
                            {{-- Botón anterior --}}
                            @if ($orders->onFirstPage())
                                <li class="disabled"><span>&laquo; Anterior</span></li>
                            @else
                                <li><a href="{{ request()->fullUrlWithQuery(['page' => $orders->currentPage() - 1]) }}">
                                        &laquo; Anterior </a></li>
                            @endif

                            {{-- Números de página --}}
                            @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                                @if ($page == $orders->currentPage())
                                    <li class="active"><span>{{ $page }}</span></li>
                                @else
                                    <li><a
                                            href="{{ request()->fullUrlWithQuery(['page' => $page]) }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach

                            {{-- Botón siguiente --}}
                            @if ($orders->hasMorePages())
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $orders->currentPage() + 1]) }}">
                                        Siguiente &raquo;
                                    </a>
                                </li>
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
                            '¿Estás seguro de eliminar permanentemente esta orden cancelada?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush
