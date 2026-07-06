@extends('templates.appAdmin')

@section('title', 'Dashboard')

@push('styles')
    @vite('resources/css/Admin/homeAdmin.css')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <section class="homeAdmin">
        <h1>Bienvenido, {{ Auth::user()->name }}</h1>

        @auth
            <div class="welcome-section">
                <div class="welcome-content">
                    <h2>Panel de Control</h2>
                    <p>Desde aquí puedes gestionar todos los aspectos de tu aplicación. Revisa las estadísticas rápidas y accede
                        a las diferentes secciones de administración.</p>
                    <p>Último acceso: {{ now()->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <!-- Estadísticas rápidas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Usuarios Clientes</h4>
                    <div class="stat-value">{{ number_format($totalClientes) }}</div>
                    <div class="stat-change {{ $clienteChange >= 0 ? 'positive' : 'negative' }}">
                        {{ $clienteChange >= 0 ? '+' : '' }}{{ $clienteChange }}%
                    </div>
                </div>
                <div class="stat-card">
                    <h4>Productos Activos</h4>
                    <div class="stat-value">{{ number_format($totalProductos) }}</div>
                    <div class="stat-change {{ $productChange >= 0 ? 'positive' : 'negative' }}">
                        {{ $productChange >= 0 ? '+' : '' }}{{ $productChange }}%
                    </div>
                </div>
                <div class="stat-card">
                    <h4>Pedidos Hoy</h4>
                    <div class="stat-value">{{ $ordersToday }}</div>
                    <div class="stat-change {{ $orderChange >= 0 ? 'positive' : 'negative' }}">
                        {{ $orderChange >= 0 ? '+' : '' }}{{ $orderChange }}%
                    </div>
                </div>
                <div class="stat-card">
                    <h4>Ganancias de hoy</h4>
                    <div class="stat-value">S/. {{ number_format($dailyTotal, 2) }}</div>
                    <div class="stat-change {{ $earningChange >= 0 ? 'positive' : 'negative' }}">
                        {{ $earningChange >= 0 ? '+' : '' }}S/. {{ number_format(abs($earningAmountChange), 2) }}
                        ({{ $earningChange >= 0 ? '+' : '' }}{{ $earningChange }}%)
                    </div>
                </div>
            </div>

            <!-- Funcionalidades -->
            <h2 style="color: #2c3e50; margin-bottom: 1.5rem; text-align: center;">Tus Funcionalidades</h2>
            <div class="functionalities-grid">
                <div class="functionality-card">
                    <h3><i class="fas fa-user-cog"></i> Perfil</h3>
                    <p>Gestiona tu perfil de administrador, actualiza tu información personal y cambia tu contraseña.</p>
                    <a href="{{ route('profileAdmin') }}" class="card-link">Acceder</a>
                </div>
                <div class="functionality-card">
                    <h3><i class="fas fa-users"></i> Usuarios</h3>
                    <p>Administra todos los usuarios registrados en el sistema, sus permisos y estados.</p>
                    <a href="{{ route('users.index') }}" class="card-link">Administrar</a>
                </div>
                <div class="functionality-card">
                    <h3><i class="fas fa-user-cog"></i> Ordenes</h3>
                    <p>Gestiona las ordenes y confirma los pedidos realizados por los clientes</p>
                    <a href="{{ route('orders.index') }}" class="card-link">Ordenes</a>
                </div>
                <div class="functionality-card">
                    <h3><i class="fas fa-users"></i> Ventas</h3>
                    <p>Obtén el reporte de tus ventas.</p>
                    <a href="{{ route('admin.reports.sales') }}" class="card-link">Ventas</a>
                </div>
                <div class="functionality-card">
                    <h3><i class="fas fa-tags"></i> Categorías</h3>
                    <p>Crea y gestiona las categorías de productos para organizar tu catálogo.</p>
                    <a href="{{ route('categories.index') }}" class="card-link">Gestionar</a>
                </div>
                <div class="functionality-card">
                    <h3><i class="fas fa-box-open"></i> Productos</h3>
                    <p>Administra el inventario de productos, precios, descuentos y disponibilidad.</p>
                    <a href="{{ route('products.index') }}" class="card-link">Ver productos</a>
                </div>
                <div class="functionality-card">
                    <h3><i class="fas fa-store"></i> Sedes</h3>
                    <p>Gestiona las diferentes sedes o sucursales de tu organización.</p>
                    <a href="{{ route('sedes.index') }}" class="card-link">Ver sedes</a>
                </div>
                <div class="functionality-card">
                    <h3><i class="fas fa-store"></i> Contacto</h3>
                    <p>Gestiona los mensajes de los clientes y responde.</p>
                    <a href="{{ route('messageContact') }}" class="card-link">Ver mensajes de contacto</a>
                </div>
            </div>
        @endauth
    </section>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
@endpush
