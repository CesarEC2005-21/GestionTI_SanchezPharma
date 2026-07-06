@extends('templates.app')

@section('title', 'Mi Perfil')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 3rem;
            background-color: var(--fondo-claro);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .profile-header h1 {
            font-size: 2.5rem;
            color: var(--verde-oscuro);
            margin-bottom: 0.5rem;
            text-transform: none;
            font-weight: 700;
        }
        
        .profile-header p {
            color: var(--gris-oscuro);
            font-size: 1.1rem;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--verde-principal);
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .profile-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .profile-section {
            background: var(--fondo-claro);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .profile-section h2 {
            color: var(--verde-oscuro);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--gris-claro);
            font-size: 1.5rem;
            text-transform: none;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--verde-oscuro);
            font-weight: 600;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--gris-medio);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--verde-principal);
            box-shadow: 0 0 0 3px rgba(8, 193, 138, 0.2);
            outline: none;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--verde-principal), var(--verde-claro));
            color: white;
            box-shadow: 0 4px 15px rgba(8, 193, 138, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8, 193, 138, 0.4);
        }
        
        .btn-danger {
            background-color: var(--error);
            color: white;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }
        
        .last-login {
            color: var(--gris-oscuro);
            font-style: italic;
            margin-top: 1rem;
            font-size: 0.9rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .profile-container {
                padding: 2rem 1rem;
                margin: 1rem;
            }
            
            .profile-section {
                padding: 1.5rem;
            }
            
            .profile-header h1 {
                font-size: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=08c18a&color=fff&size=120" 
             alt="Avatar" class="profile-avatar">
        <h1>{{ Auth::user()->name }}</h1>
        <p>Administra tu información personal</p>
        @if(Auth::user()->ultimo_login)
            <p class="last-login">Último acceso: {{ Auth::user()->ultimo_login->format('d/m/Y H:i') }}</p>
        @endif
    </div>
    
    <div class="profile-content">
        <form method="POST" action="{{ route('profile.update') }}" class="profile-section">
            @csrf
            @method('PUT')
            
            <h2>Información Personal</h2>
            
            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="{{ old('name', Auth::user()->name) }}" required>
            </div>
            
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="{{ old('email', Auth::user()->email) }}" required>
            </div>
            
            <div class="form-group">
                <label for="username">Nombre de usuario</label>
                <input type="text" id="username" name="username" class="form-control" 
                       value="{{ old('username', Auth::user()->username) }}" required>
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" class="form-control" 
                       value="{{ old('telefono', Auth::user()->telefono) }}">
            </div>
            
            <div class="form-group">
                <label for="dni">DNI</label>
                <input type="text" id="dni" name="dni" class="form-control" 
                       value="{{ old('dni', Auth::user()->dni) }}">
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Guardar cambios
                </button>
            </div>
        </form>
        
        <form method="POST" action="{{ route('profile.password') }}" class="profile-section">
            @csrf
            @method('PUT')
            
            <h2>Cambiar contraseña</h2>
            
            <div class="form-group">
                <label for="current_password">Contraseña actual</label>
                <input type="password" id="current_password" name="current_password" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="new_password">Nueva contraseña</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="new_password_confirmation">Confirmar nueva contraseña</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key mr-2"></i> Cambiar contraseña
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush