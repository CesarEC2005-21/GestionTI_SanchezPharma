@extends('templates.appAdmin')
@section('title', 'EditUser')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/users/editStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="admin-user-container">
        <div class="superior">
            <p>Bienvenido, {{ Auth::user()->name }}</p>
            <h1>Editar Usuario</h1>
            <p>Estás autenticado como Administrador</p>
        </div>

        <div class="quick-links">
            <h4>Acciones rápidas:</h4>
            <a href="{{ route('users.index')}}">Usuarios</a>
            <a href="{{ route('homeAdmin')}}">Panel Principal</a>
        </div>

        <div class="user-form-container">
            <h1>Editar: {{ $user->name }}</h1>
            
            @if($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                            
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                            
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
                </div>
                            
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                            
                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="text" name="telefono" id="telefono" maxlength="9"
                        value="{{ old('telefono', $user->telefono) }}"
                        oninput="this.value = this.value.replace(/\D/g, '')" />
                </div>
                            
                <div class="form-group">
                    <label>DNI:</label>
                    <input type="text" name="dni" id="dni" maxlength="8"
                        value="{{ old('dni', $user->dni) }}"
                        oninput="this.value = this.value.replace(/\D/g, '')" />
                </div>
                            
                <div class="form-group">
                    <label>Rol:</label>
                    @if($user->rol === 'cliente')
                        <input type="text" value="Cliente" readonly>
                        <input type="hidden" name="rol" value="cliente">
                    @else
                        <select name="rol" required>
                            <option value="">Selecciona un rol</option>
                            <option value="admin" {{ old('rol', $user->rol) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="cliente" {{ old('rol', $user->rol) == 'cliente' ? 'selected' : '' }}>Cliente</option>
                        </select>
                    @endif
                </div>
                            
                <div class="form-group">
                    <label>Nueva Contraseña (opcional):</label>
                    <input type="password" name="password" placeholder="Dejar en blanco para no cambiar">
                </div>
                            
                <div class="form-group">
                    <label>Confirmar Contraseña:</label>
                    <input type="password" name="password_confirmation" placeholder="Repite la nueva contraseña">
                </div>
                            
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar Usuario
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
