@extends('templates.appAdmin')
@section('title', 'IndexUser')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/users/indexStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Gestión de Usuarios</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Tu panel de administración de usuarios.</p>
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
            <a href="{{ route('users.create') }}" class="add-btn">
                <i class="fas fa-plus"></i> Nuevo Usuario
            </a>
            <a href="{{ route('homeAdmin') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Panel
            </a>
            <a href="{{ route('users.index') }}" class="btn-secondary">
                <i class="fa-solid fa-users"></i> Usuarios
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <i class="fas fa-users"></i> Listado de Usuarios
                </div>
                <div class="search-form">
                    <form method="GET" action="{{ route('users.index') }}">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Buscar usuarios...">
                        <button type="submit">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        @if (request('search'))
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            @if (request('search'))
                <div class="alert alert-info mt-2">
                    Se encontraron {{ $users->total() }} usuarios con el nombre:
                    "<strong>{{ request('search') }}</strong>"
                </div>
            @else
                <div class="alert alert-secondary mt-2">
                    Total de usuarios: <strong>{{ $users->total() }}</strong>
                </div>
            @endif

            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>DNI</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td><span class="badge badge-primary">#{{ $user->id }}</span></td>
                                <td>
                                    <a href="{{ route('users.show', $user) }}" class="user-link">
                                        {{ $user->name }}
                                    </a>
                                </td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->dni }}</td>
                                <td>
                                    <span class="role-badge role-{{ strtolower($user->rol) }}">
                                        {{ $user->rol }}
                                    </span>
                                </td>
                                <td class="actions">
                                    <a href="{{ route('users.show', $user) }}">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('users.edit', $user) }}">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                            <i class="fas fa-trash-alt"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-user-slash"></i>
                                        <h4>No se encontraron usuarios</h4>
                                        <p>Intenta con otros términos de búsqueda o crea un nuevo usuario</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Paginación --}}
                @if ($users->hasPages())
                    <nav class="custom-pagination">
                        <ul>
                            {{-- Botón anterior --}}
                            @if ($users->onFirstPage())
                                <li class="disabled"><span>&laquo; Anterior</span></li>
                            @else
                                <li><a href="{{ $users->previousPageUrl() }}">&laquo; Anterior</a></li>
                            @endif

                            {{-- Números de página --}}
                            @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                @if ($page == $users->currentPage())
                                    <li class="active"><span>{{ $page }}</span></li>
                                @else
                                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach

                            {{-- Botón siguiente --}}
                            @if ($users->hasMorePages())
                                <li><a href="{{ $users->nextPageUrl() }}">Siguiente &raquo;</a></li>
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
                            '¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.'
                        )) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush
