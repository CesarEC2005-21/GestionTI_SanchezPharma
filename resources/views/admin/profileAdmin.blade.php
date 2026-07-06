@extends('templates.appAdmin')

@section('title', 'Perfil de Administrador')

@push('styles')
    @vite('resources/css/Admin/homeAdmin.css')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/layouts/footerAdmin.css')
    <style>
/* Importar fuentes modernas */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
/* Contenedor principal */
.profile-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    animation: fadeIn 0.6s ease-out;
}

/* Alertas de éxito */
.alert {
    padding: 1rem 1.25rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideDown 0.4s ease-out;
    position: relative;
    overflow: hidden;
}

.alert::before {
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    font-size: 1.1rem;
}

.alert-success {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05));
    color: #059669;
    border: 1px solid rgba(16, 185, 129, 0.3);
    box-shadow: var(--shadow-sm);
}

.alert-success::before {
    content: '\f00c';
    color: var(--admin-success);
}

.alert::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--admin-success);
}

/* Header del perfil */
.profile-header {
    text-align: center;
    margin-bottom: 3rem;
    animation: slideUp 0.6s ease-out 0.2s both;
}

.profile-header h2 {
    font-size: 3rem;
    font-weight: 800;
    background: var(--gradient-accent);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 0.5rem;
    letter-spacing: -0.02em;
}

.profile-header h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--admin-primary);
    margin-bottom: 1rem;
}

.profile-header p {
    font-size: 1.1rem;
    color: var(--admin-text-muted);
    max-width: 600px;
    margin: 0 auto;
}

/* Grid de perfil */
.profile-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
    animation: slideUp 0.6s ease-out 0.4s both;
}

/* Tarjetas de perfil */
.profile-card {
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow-md);
    border: 1px solid rgba(226, 232, 240, 0.8);
    transition: all var(--transition-normal);
    position: relative;
    overflow: hidden;
    animation: slideUp 0.6s ease-out both;
}

.profile-card:nth-child(1) { animation-delay: 0.1s; }
.profile-card:nth-child(2) { animation-delay: 0.2s; }
.profile-card:nth-child(3) { animation-delay: 0.3s; }

.profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-accent);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform var(--transition-normal);
}

.profile-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--admin-accent-light);
}

.profile-card:hover::before {
    transform: scaleX(1);
}

/* Header de las tarjetas */
.card-header {
    background: var(--gradient-surface);
    padding: 1.5rem 2rem;
    border-bottom: 1px solid rgba(71, 85, 105, 0.2);
    position: relative;
}

.card-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 2rem;
    right: 2rem;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--admin-accent), transparent);
}

.card-header h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--admin-text);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.card-header h3 i {
    font-size: 1.2rem;
    color: var(--admin-accent);
    background: rgba(245, 158, 11, 0.2);
    padding: 0.5rem;
    border-radius: 12px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Cuerpo de las tarjetas */
.card-body {
    padding: 2rem;
}

/* Formularios */
.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--admin-primary);
    font-weight: 600;
    font-size: 0.95rem;
    letter-spacing: 0.025em;
}

.form-group input {
    width: 100%;
    padding: 1rem 1.25rem;
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    color: var(--admin-text-dark);
    transition: all var(--transition-normal);
    font-family: inherit;
}

.form-group input:focus {
    outline: none;
    border-color: var(--admin-accent);
    background: white;
    box-shadow: 
        0 0 0 3px rgba(245, 158, 11, 0.1),
        0 4px 12px rgba(245, 158, 11, 0.15);
    transform: translateY(-2px);
}

.form-group input::placeholder {
    color: var(--admin-text-muted);
    opacity: 0.7;
}

/* Botones de guardar */
.btn-save {
    background: var(--gradient-accent);
    color: var(--admin-text-dark);
    border: none;
    padding: 1rem 2rem;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all var(--transition-normal);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    width: 100%;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.btn-save::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
    background: linear-gradient(135deg, var(--admin-accent-light), var(--admin-accent-dark));
}

.btn-save:hover::before {
    left: 100%;
}

.btn-save:active {
    transform: translateY(0);
}

.btn-save i {
    font-size: 1rem;
}

/* Sección de actividad */
.activity-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid #f1f5f9;
    transition: all var(--transition-normal);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-item:hover {
    background: #f8fafc;
    margin: 0 -1rem;
    padding: 1rem;
    border-radius: 8px;
}

.activity-icon {
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.activity-icon i {
    color: var(--admin-text);
    font-size: 1.2rem;
}

.activity-content p {
    font-weight: 600;
    color: var(--admin-primary);
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
}

.activity-content small {
    color: var(--admin-text-muted);
    font-size: 0.875rem;
}

/* Notificaciones Toast */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    z-index: 1000;
    transform: translateX(400px);
    transition: all var(--transition-normal);
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    max-width: 400px;
}

.toast.show {
    transform: translateX(0);
}

.toast.success {
    background: linear-gradient(135deg, var(--admin-success), #059669);
}

.toast.error {
    background: linear-gradient(135deg, var(--admin-error), #dc2626);
}

.toast::before {
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    font-size: 1.1rem;
}

.toast.success::before {
    content: '\f00c';
}

.toast.error::before {
    content: '\f071';
}

/* Animaciones */
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 1024px) {
    .profile-container {
        padding: 1.5rem;
    }
    
    .profile-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    .profile-container {
        padding: 1rem;
    }
    
    .profile-header h2 {
        font-size: 2.5rem;
    }
    
    .profile-header h3 {
        font-size: 1.3rem;
    }
    
    .profile-header p {
        font-size: 1rem;
    }
    
    .profile-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .card-header {
        padding: 1.25rem 1.5rem;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .form-group input {
        padding: 0.875rem 1rem;
        font-size: 0.95rem;
    }
    
    .btn-save {
        padding: 0.875rem 1.5rem;
        font-size: 0.95rem;
    }
    
    .toast {
        top: 10px;
        right: 10px;
        left: 10px;
        max-width: none;
        transform: translateY(-100px);
    }
    
    .toast.show {
        transform: translateY(0);
    }
}

@media (max-width: 480px) {
    .profile-container {
        padding: 0.75rem;
    }
    
    .profile-header h2 {
        font-size: 2rem;
    }
    
    .profile-header h3 {
        font-size: 1.2rem;
    }
    
    .profile-header p {
        font-size: 0.9rem;
    }
    
    .profile-card {
        border-radius: 16px;
    }
    
    .card-header {
        padding: 1rem 1.25rem;
    }
    
    .card-header h3 {
        font-size: 1.1rem;
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .card-header h3 i {
        margin: 0 auto;
    }
    
    .card-body {
        padding: 1.25rem;
    }
    
    .form-group {
        margin-bottom: 1.25rem;
    }
    
    .form-group input {
        padding: 0.75rem;
        font-size: 0.9rem;
    }
    
    .btn-save {
        padding: 0.75rem 1.25rem;
        font-size: 0.9rem;
    }
    
    .activity-item {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
    
    .activity-content p {
        font-size: 0.95rem;
    }
    
    .activity-content small {
        font-size: 0.8rem;
    }
}

/* Estados de validación */
.form-group input:valid:not(:placeholder-shown) {
    border-color: var(--admin-success);
    background: rgba(16, 185, 129, 0.05);
}

.form-group input:invalid:not(:placeholder-shown):not(:focus) {
    border-color: var(--admin-error);
    background: rgba(239, 68, 68, 0.05);
}

/* Mejoras de accesibilidad */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Focus visible para navegación por teclado */
.btn-save:focus-visible,
.form-group input:focus-visible {
    outline: 2px solid var(--admin-accent);
    outline-offset: 2px;
}

/* Efectos adicionales */
.profile-card:hover .card-header h3 i {
    background: var(--admin-accent);
    color: white;
    transform: scale(1.1);
    transition: all var(--transition-normal);
}

/* Estados de carga para botones */
.btn-save.loading {
    pointer-events: none;
    opacity: 0.8;
}

.btn-save.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 20px;
    height: 20px;
    border: 2px solid rgba(15, 23, 42, 0.3);
    border-top: 2px solid var(--admin-text-dark);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Mejoras para pantallas grandes */
@media (min-width: 1400px) {
    .profile-container {
        padding: 3rem;
    }
    
    .profile-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 2.5rem;
    }
    
    .profile-card:nth-child(3) {
        grid-column: 1 / -1;
        max-width: 600px;
        margin: 0 auto;
    }
}

/* Indicadores de campos requeridos */
.form-group label[required]::after,
.form-group label:has(+ input[required])::after {
    content: ' *';
    color: var(--admin-error);
    font-weight: bold;
}

/* Estilos para campos específicos */
#telefono, #dni {
    font-family: 'Courier New', monospace;
    letter-spacing: 1px;
}

/* Mejoras visuales para la actividad */
.activity-item:hover .activity-icon {
    transform: scale(1.05);
    box-shadow: var(--shadow-md);
}

.activity-item:hover .activity-content p {
    color: var(--admin-accent);
}
    </style>
@endpush

@section('content')
    <section class="profile-container">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-header">
            <h2>Bienvenido, {{ Auth::user()->name }}</h1>
            <h3>Perfil de Administrador</h1>
            <p>Gestiona tu información personal y configuración de cuenta</p>
        </div>

        <div class="profile-grid">
            <!-- Información Personal -->
            <div class="profile-card">
                <div class="card-header">
                    <h3><i class="fas fa-user-circle"></i> Información Personal</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('profileAdmin.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Nombre Completo</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electrónico</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
                        </div>

                        <div class="form-group">
                            <label for="username">Nombre de Usuario</label>
                            <input type="text" id="username" name="username"
                                value="{{ old('username', $user->username) }}">
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="text" id="telefono" name="telefono"
                                value="{{ old('telefono', $user->telefono) }}" pattern="[0-9]{9}" maxlength="9"
                                minlength="9" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        </div>

                        <div class="form-group">
                            <label for="dni">DNI</label>
                            <input type="text" id="dni" name="dni" value="{{ old('dni', $user->dni) }}"
                                pattern="[0-9]{8}" maxlength="8" minlength="8"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        </div>

                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                    </form>
                </div>
            </div>

            <!-- Seguridad -->
            <div class="profile-card">
                <div class="card-header">
                    <h3><i class="fas fa-lock"></i> Seguridad</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('profileAdmin.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="current_password">Contraseña Actual</label>
                            <input type="password" id="current_password" name="current_password">
                        </div>

                        <div class="form-group">
                            <label for="new_password">Nueva Contraseña</label>
                            <input type="password" id="new_password" name="new_password">
                        </div>

                        <div class="form-group">
                            <label for="new_password_confirmation">Confirmar Nueva Contraseña</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation">
                        </div>

                        <button type="submit" class="btn-save">
                            <i class="fas fa-key"></i> Cambiar Contraseña
                        </button>
                    </form>
                </div>
            </div>

            <!-- Actividad -->
            <div class="profile-card">
                <div class="card-header">
                    <h3><i class="fas fa-history"></i> Actividad Reciente</h3>
                </div>
                <div class="card-body">
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div class="activity-content">
                            <p>Último inicio de sesión</p>
                            <small>{{ $user->ultimo_login ? $user->ultimo_login->format('d/m/Y H:i') : 'Nunca' }}</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div class="activity-content">
                            <p>Cuenta creada</p>
                            <small>{{ $user->created_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar mensajes de éxito/error
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('success')) {
                showToast(urlParams.get('success'), 'success');
            } else if (urlParams.has('error')) {
                showToast(urlParams.get('error'), 'error');
            }

            // Función para mostrar notificaciones toast
            function showToast(message, type) {
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                toast.textContent = message;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('show');
                }, 100);

                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => {
                        document.body.removeChild(toast);
                    }, 300);
                }, 5000);
            }
        });
    </script>
@endpush
