@extends('templates.appAdmin')

@section('title', 'CreateUser')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/users/createStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Crear Nuevo Usuario</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Estás autenticado como Administrador.</p>
        </div>

        <div class="admin-actions">
            <a href="{{ route('users.index') }}" class="btn-secondary">
                <i class="fas fa-users"></i> Usuarios
            </a>
            <a href="{{ route('homeAdmin') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Panel
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-plus"></i> Formulario de Nuevo Usuario
            </div>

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

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nombre Completo</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                        required placeholder="Ej. Juan Pérez">
                </div>

                <div class="form-group">
                    <label for="username">Nombre de Usuario</label>
                    <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}"
                        required placeholder="Ej. juan.perez">
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                        required placeholder="Ej. juan@example.com">
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" class="form-control"
                           maxlength="9" placeholder="Ej. 987654321" value="{{ old('telefono') }}"
                           oninput="this.value = this.value.replace(/\D/g, '')" />
                    @error('telefono') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="dni">DNI</label>
                    <input type="text" id="dni" name="dni" class="form-control"
                           maxlength="8" placeholder="Ej. 87654321" value="{{ old('dni') }}"
                           oninput="this.value = this.value.replace(/\D/g, '')" />
                    @error('dni') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol" class="form-select" required>
                        <option value="">Selecciona un rol</option>
                        <option value="admin" {{ old('rol') == 'admin' ? 'selected' : '' }}>
                            <span class="role-badge role-admin">Admin</span>
                        </option>
                        <option value="cliente" {{ old('rol') == 'cliente' ? 'selected' : '' }}>
                            <span class="role-badge role-cliente">Cliente</span>
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar Contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                        required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Crear Usuario
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
@endpush
