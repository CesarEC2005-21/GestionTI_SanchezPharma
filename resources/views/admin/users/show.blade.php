@extends('templates.appAdmin')
@section('title', 'ShowUser')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/users/showStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="user-detail-container">
        <div class="welcome-section">
            <p>Bienvenido, {{ Auth::user()->name }}</p>
            <h1>Detalles de Usuario</h1>
            <p>Estás autenticado como Administrador</p>
        </div>

        <div class="quick-actions">
            <h4>Acciones rápidas:</h4>
            <a href="{{ route('users.index') }}">Volver a Usuarios</a>
            <a href="{{ route('homeAdmin') }}">Panel Principal</a>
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

        <div class="detail-card">
            <h1>{{ $user->name }}</h1>
            
            <div class="user-detail">
                <strong>ID:</strong>
                <span>{{ $user->id }}</span>
            </div>
            
            <div class="user-detail">
                <strong>Username:</strong>
                <span>{{ $user->username }}</span>
            </div>
            
            <div class="user-detail">
                <strong>Email:</strong>
                <span>{{ $user->email }}</span>
            </div>
            
            <div class="user-detail">
                <strong>Teléfono:</strong>
                <span>{{ $user->telefono ?? 'No especificado' }}</span>
            </div>
            
            <div class="user-detail">
                <strong>DNI:</strong>
                <span>{{ $user->dni ?? 'No especificado' }}</span>
            </div>
            
            <div class="user-detail">
                <strong>Rol:</strong>
                <span class="role-badge role-{{ $user->rol }}">{{ $user->rol }}</span>
            </div>
            
            <div class="user-detail">
                <strong>Último Login:</strong>
                <span>{{ $user->ultimo_login ? $user->ultimo_login->format('d/m/Y H:i') : 'Nunca' }}</span>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar Usuario
                </a>
                <form action="{{ route('users.destroy', $user) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                        <i class="fas fa-trash-alt"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        // Confirmación antes de eliminar
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.querySelector('form[action*="destroy"]');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    if (!confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush
