<header class="admin-header">
    <div class="header-container">
        <!-- Logo y título -->
        <div class="branding">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a href="{{ route('homeAdmin') }}" class="logo-link">
                <i class="fas fa-shield-alt logo-icon"></i>
                <span class="site-name">AdminPanel</span>
            </a>
        </div>

        <!-- Área de usuario -->
        <div class="user-area">
            <!-- Hora local -->
            <div class="local-time" id="local-time">
                <i class="fas fa-clock"></i>
                <span id="time-display"></span>
            </div>

            <!-- Notificaciones -->
            <!-- Notificaciones -->
            <div class="notification-bell">
                <i class="fas fa-bell"></i>
                @if ($totalNotifications > 0)
                    <span class="notification-count">{{ $totalNotifications }}</span>
                @endif
                <div class="notification-dropdown">
                    @if ($newOrders > 0)
                        <div class="notification-item new-order">
                            <i class="fas fa-shopping-cart"></i>
                            <span>{{ $newOrders }} nuevo(s) pedido(s)</span>
                        </div>
                    @endif
                    @if ($lowStockProducts > 0)
                        <div class="notification-item low-stock">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ $lowStockProducts }} producto(s) con bajo stock</span>
                        </div>
                    @endif
                    @if ($outOfStockProducts > 0)
                        <div class="notification-item out-of-stock">
                            <i class="fas fa-times-circle"></i>
                            <span>{{ $outOfStockProducts }} producto(s) sin stock</span>
                        </div>
                    @endif
                    @if ($totalNotifications == 0)
                        <div class="notification-item empty">
                            <i class="fas fa-check-circle"></i>
                            <span>No hay notificaciones</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Perfil del usuario -->
            <div class="user-profile">
                <div class="profile-dropdown">
                    <button class="profile-btn">
                        <img src="{{ asset('images/avatar.jpg') }}" alt="User Avatar" class="user-avatar">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="profile-menu">
                        <a href="{{ route('profileAdmin') }}" class="profile-menu-item">
                            <i class="fas fa-user"></i> Mi Perfil
                        </a>
                        <a href="{{ route('logout') }}" class="profile-menu-item"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menú lateral -->
    <aside class="sidebar-menu" id="sidebarMenu">
        <nav class="admin-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="{{ route('homeAdmin') }}" class="nav-link">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-users"></i>
                        <span>Usuarios</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('users.index') }}">Listar Usuarios</a></li>
                        <li><a href="{{ route('users.create') }}">Crear Usuario</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fa-solid fa-bell"></i>
                        <span>Ordenes</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('orders.index') }}">Listar Ordenes</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Sedes</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('sedes.index') }}">Listar Sedes</a></li>
                        <li><a href="{{ route('sedes.create') }}">Crear Sede</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-boxes"></i>
                        <span>Categorías</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('categories.index') }}">Listar Categorías</a></li>
                        <li><a href="{{ route('categories.create') }}">Crear Categorías</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-boxes"></i>
                        <span>Productos</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('products.index') }}">Listar Productos</a></li>
                        <li><a href="{{ route('products.create') }}">Crear Producto</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fa-solid fa-message"></i>
                        <span>Mensages</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('messageContact') }}">Listar Mensages</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-chart-line"></i>
                        <span>Reportes</span>
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('admin.reports.sales') }}">Ventas</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </aside>
    <!-- Mini barra lateral siempre visible -->
    <div class="mini-sidebar" id="miniSidebar">
        <ul>
            <li>
                <a href="{{ route('homeAdmin') }}" title="Dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('users.index') }}" title="Usuarios">
                    <i class="fas fa-users"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('orders.index') }}" title="Ordenes">
                    <i class="fa-solid fa-bell"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('sedes.index') }}" title="Sedes">
                    <i class="fas fa-map-marker-alt"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('messageContact') }}" title="Mensajes">
                    <i class="fa-solid fa-message"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('products.index') }}" title="Productos">
                    <i class="fas fa-boxes"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports.sales') }}" title="Reportes">
                    <i class="fas fa-chart-line"></i>
                </a>
            </li>
        </ul>
    </div>
</header>
