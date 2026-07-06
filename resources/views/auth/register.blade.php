<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Farmacia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
    --fondo-gris: #f4f4f4;
    --fondo-claro: #ffffff;
    --verde-principal: #08c18a;
    --verde-claro: #41e3af;
    --verde-oscuro: #027d5b;
    --texto-principal: #333;
    --texto-claro: #eaeaea;
    --texto-oscuro: #1f1f1f;
    --acento: #ffbf00;
    --error: #e74c3c;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, var(--fondo-gris) 0%, #e8f5f0 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    color: var(--texto-principal);
}

.register-container {
    background: var(--fondo-claro);
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 
        0 20px 40px rgba(8, 193, 138, 0.1),
        0 8px 16px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 600px;
    position: relative;
    overflow: hidden;
    animation: slideUp 0.6s ease-out;
}

.register-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--verde-principal), var(--verde-claro), var(--acento));
}

/* Header del registro */
.register-header {
    text-align: center;
    margin-bottom: 2rem;
}

.register-header h1 {
    color: var(--texto-oscuro);
    font-size: 2.2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    position: relative;
}

.register-header h1::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: linear-gradient(90deg, var(--verde-principal), var(--verde-claro));
    border-radius: 2px;
}

.register-header p {
    color: #6c757d;
    font-size: 1rem;
    margin-top: 1rem;
}

/* Mensajes de error */
.error-messages {
    background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(231, 76, 60, 0.05));
    border: 1px solid rgba(231, 76, 60, 0.3);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    animation: slideIn 0.3s ease-out;
}

.error-messages ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.error-messages li {
    color: #c0392b;
    font-weight: 500;
    padding: 0.25rem 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.error-messages li::before {
    content: '\f071';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    color: var(--error);
    font-size: 0.9rem;
}

/* Formulario */
form {
    display: grid;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 0.5rem;
    color: var(--texto-oscuro);
    font-weight: 500;
    font-size: 0.95rem;
}

/* Inputs */
.form-group input {
    padding: 1rem 1.25rem;
    border: 2px solid #e1e8ed;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fafbfc;
    color: var(--texto-principal);
    width: 100%;
}

.form-group input:focus {
    outline: none;
    border-color: var(--verde-principal);
    background: var(--fondo-claro);
    box-shadow: 0 0 0 3px rgba(8, 193, 138, 0.1);
    transform: translateY(-1px);
}

.form-group input::placeholder {
    color: #a0a8b0;
    transition: opacity 0.3s ease;
}

.form-group input:focus::placeholder {
    opacity: 0.7;
}

/* Wrapper para campos de contraseña */
.password-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.password-wrapper input {
    padding-right: 3rem;
}

.password-toggle {
    position: absolute;
    right: 1rem;
    color: #a0a8b0;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1.1rem;
    z-index: 2;
}

.password-toggle:hover {
    color: var(--verde-principal);
    transform: scale(1.1);
}

/* Estados de error en inputs */
.input-error {
    border-color: var(--error) !important;
    background: rgba(231, 76, 60, 0.05) !important;
}

.error-message {
    color: var(--error);
    font-size: 0.875rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 5px;
    animation: fadeIn 0.3s ease-out;
}

.error-message::before {
    content: '\f06a';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    font-size: 0.8rem;
}

/* Botón de registro */
.btn-register {
    width: 100%;
    padding: 1.2rem;
    background: linear-gradient(135deg, var(--verde-principal), var(--verde-claro));
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 1rem;
    position: relative;
    overflow: hidden;
}

.btn-register::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-register:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(8, 193, 138, 0.3);
}

.btn-register:hover::before {
    left: 100%;
}

.btn-register:active {
    transform: translateY(0);
}

/* Enlace de login */
.login-link {
    text-align: center;
    margin-top: 1.5rem;
    color: #6c757d;
    font-size: 0.95rem;
}

.login-link a {
    color: var(--verde-principal);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
}

.login-link a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--verde-principal);
    transition: width 0.3s ease;
}

.login-link a:hover {
    color: var(--verde-oscuro);
}

.login-link a:hover::after {
    width: 100%;
}

/* Animaciones */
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

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Diseño responsivo */
@media (min-width: 768px) {
    .register-container {
        max-width: 600px;
        padding: 3rem;
    }
    
    form {
        display: grid;
        gap: 1rem 2rem;
    }
    
    /* Campos que ocupan toda la fila */
    .form-group:nth-child(3), /* Email */
    .form-group:nth-child(4), /* Password */
    .form-group:nth-child(5), /* Confirm Password */
    .btn-register,
    .login-link {
        grid-column: 1 / -1;
    }
    
    .register-header h1 {
        font-size: 2.5rem;
    }
}

@media (max-width: 480px) {
    body {
        padding: 15px;
    }
    
    .register-container {
        padding: 2rem 1.5rem;
        border-radius: 16px;
    }
    
    .register-header h1 {
        font-size: 1.8rem;
    }
    
    .register-header p {
        font-size: 0.9rem;
    }
    
    .form-group input {
        padding: 0.875rem 1rem;
        font-size: 0.95rem;
    }
    
    .password-wrapper input {
        padding-right: 2.5rem;
    }
    
    .password-toggle {
        right: 0.75rem;
        font-size: 1rem;
    }
    
    .btn-register {
        padding: 1rem;
        font-size: 1rem;
    }
    
    .error-messages {
        padding: 0.875rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 360px) {
    .register-container {
        padding: 1.5rem 1rem;
    }
    
    .register-header h1 {
        font-size: 1.6rem;
    }
    
    .form-group input {
        padding: 0.75rem;
    }
}

/* Validación visual mejorada */
.form-group input:valid:not(:placeholder-shown) {
    border-color: var(--verde-principal);
    background: rgba(8, 193, 138, 0.05);
}

.form-group input:invalid:not(:placeholder-shown):not(:focus) {
    border-color: var(--error);
    background: rgba(231, 76, 60, 0.05);
}

/* Indicador de fortaleza de contraseña */
.password-strength {
    margin-top: 0.5rem;
    height: 4px;
    background: #e1e8ed;
    border-radius: 2px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.password-strength-bar {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.password-strength-weak .password-strength-bar {
    width: 33%;
    background: var(--error);
}

.password-strength-medium .password-strength-bar {
    width: 66%;
    background: var(--acento);
}

.password-strength-strong .password-strength-bar {
    width: 100%;
    background: var(--verde-principal);
}

/* Estados de carga */
.btn-register.loading {
    pointer-events: none;
    opacity: 0.8;
}

.btn-register.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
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
.btn-register:focus-visible,
.form-group input:focus-visible,
.login-link a:focus-visible,
.password-toggle:focus-visible {
    outline: 2px solid var(--verde-principal);
    outline-offset: 2px;
}

/* Estilos para campos específicos */
#dni, #telefono {
    font-family: 'Courier New', monospace;
    letter-spacing: 1px;
}

/* Tooltip para ayuda */
.form-group[data-tooltip] {
    position: relative;
}

.form-group[data-tooltip]:hover::after {
    content: attr(data-tooltip);
    position: absolute;
    top: -40px;
    left: 0;
    background: var(--texto-oscuro);
    color: white;
    padding: 0.5rem;
    border-radius: 6px;
    font-size: 0.8rem;
    white-space: nowrap;
    z-index: 10;
    animation: fadeIn 0.3s ease-out;
}

/* Mejoras para pantallas grandes */
@media (min-width: 1024px) {
    .register-container {
        max-width: 600px;
        padding: 3.5rem;
    }
    
    .register-header h1 {
        font-size: 2.8rem;
    }
    
    form {
        gap: 1em 2.5rem;
    }
}
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>Registro de Cliente</h1>
            <p>Complete sus datos para crear una cuenta</p>
        </div>
        
        @if ($errors->any())
        <div class="error-messages">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        @if(session('error'))
        <div class="error-messages">
            <ul>
                <li>{{ session('error') }}</li>
            </ul>
        </div>
        @endif
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label for="name">Nombre Completo:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" 
                       maxlength="65" placeholder="Ej: Juan Pérez"
                       class="@error('name') input-error @enderror">
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="username">Apodo:</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" 
                       maxlength="30" placeholder="Ej: juanito"
                       class="@error('username') input-error @enderror">
                @error('username')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" 
                       placeholder="Ej: ejemplo@correo.com"
                       class="@error('email') input-error @enderror">
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" 
                           placeholder="••••••••" minlength="7"
                           class="@error('password') input-error @enderror">
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña:</label>
                <div class="password-wrapper">
                    <input type="password" id="password_confirmation" name="password_confirmation" 
                           placeholder="••••••••"
                           class="@error('password_confirmation') input-error @enderror">
                    <i class="fas fa-eye password-toggle" id="toggleConfirmPassword"></i>
                </div>
                @error('password_confirmation')
                    <span class="error-message">Las contraseñas no coinciden</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" 
                       placeholder="Ej: 987654321" pattern="[0-9]{9}" maxlength="9"
                       class="@error('telefono') input-error @enderror">
                @error('telefono')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="dni">DNI:</label>
                <input type="text" id="dni" name="dni" value="{{ old('dni') }}" 
                       placeholder="Ej: 12345678" pattern="[0-9]{8}" maxlength="8"
                       class="@error('dni') input-error @enderror">
                @error('dni')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="btn-register">Registrarse</button>
            
            <div class="login-link">
                ¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle para mostrar/ocultar contraseña
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
            
            // Toggle para mostrar/ocultar confirmación de contraseña
            const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
            const confirmPassword = document.querySelector('#password_confirmation');
            
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
            
            // Validación en tiempo real para DNI (solo números)
            document.getElementById('dni').addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            // Validación en tiempo real para teléfono (solo números)
            document.getElementById('telefono').addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
    </script>
</body>
</html>