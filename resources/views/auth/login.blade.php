<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Iniciar Sesión - Farmacia</title>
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

.login-container {
    background: var(--fondo-claro);
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 
        0 20px 40px rgba(8, 193, 138, 0.1),
        0 8px 16px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 420px;
    position: relative;
    overflow: hidden;
}

.login-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--verde-principal), var(--verde-claro), var(--acento));
}

.login-title {
    text-align: center;
    margin-bottom: 2rem;
    color: var(--texto-oscuro);
    font-size: 2rem;
    font-weight: 600;
    position: relative;
}

.login-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, var(--verde-principal), var(--verde-claro));
    border-radius: 2px;
}

/* Alertas */
.alert {
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn 0.3s ease-out;
}

.alert::before {
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    font-size: 1.1rem;
}

.alert-success {
    background: linear-gradient(135deg, rgba(8, 193, 138, 0.1), rgba(65, 227, 175, 0.1));
    color: var(--verde-oscuro);
    border: 1px solid rgba(8, 193, 138, 0.3);
}

.alert-success::before {
    content: '\f00c';
    color: var(--verde-principal);
}

.alert-error {
    background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(231, 76, 60, 0.05));
    color: #c0392b;
    border: 1px solid rgba(231, 76, 60, 0.3);
}

.alert-error::before {
    content: '\f071';
    color: var(--error);
}

/* Enlace de register */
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

/* Formulario */
.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--texto-oscuro);
    font-weight: 500;
    font-size: 0.95rem;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-wrapper input {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e1e8ed;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fafbfc;
    color: var(--texto-principal);
}

.input-wrapper input:focus {
    outline: none;
    border-color: var(--verde-principal);
    background: var(--fondo-claro);
    box-shadow: 0 0 0 3px rgba(8, 193, 138, 0.1);
    transform: translateY(-1px);
}

.input-wrapper input::placeholder {
    color: #a0a8b0;
    transition: opacity 0.3s ease;
}

.input-wrapper input:focus::placeholder {
    opacity: 0.7;
}

/* Icono de mostrar/ocultar contraseña */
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

/* Mensajes de error */
.error-message {
    color: var(--error);
    font-size: 0.875rem;
    margin-top: 0.5rem;
    display: block;
    animation: fadeIn 0.3s ease-out;
}

/* Botón de inicio de sesión */
.login-btn {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, var(--verde-principal), var(--verde-claro));
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}

.login-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(8, 193, 138, 0.3);
}

.login-btn:hover::before {
    left: 100%;
}

.login-btn:active {
    transform: translateY(0);
}

/* Enlace de contraseña olvidada */
.forgot-password {
    display: block;
    text-align: center;
    color: var(--verde-principal);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
}

.forgot-password::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 2px;
    background: var(--verde-principal);
    transition: width 0.3s ease;
}

.forgot-password:hover {
    color: var(--verde-oscuro);
}

.forgot-password:hover::after {
    width: 100%;
}


/* Animaciones */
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

/* Responsivo */
@media (max-width: 480px) {
    body {
        padding: 15px;
    }
    
    .login-container {
        padding: 2rem 1.5rem;
        border-radius: 16px;
    }
    
    .login-title {
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
    }
    
    .input-wrapper input {
        padding: 0.875rem 1rem;
        font-size: 0.95rem;
    }
    
    .login-btn {
        padding: 0.875rem;
        font-size: 1rem;
    }
    
    .alert {
        padding: 0.875rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 360px) {
    .login-container {
        padding: 1.5rem 1rem;
    }
    
    .login-title {
        font-size: 1.5rem;
    }
    
    .input-wrapper input {
        padding: 0.75rem;
    }
}

/* Estados de validación mejorados */
.input-wrapper input.error {
    border-color: var(--error);
    background: rgba(231, 76, 60, 0.05);
}

.input-wrapper input.success {
    border-color: var(--verde-principal);
    background: rgba(8, 193, 138, 0.05);
}

/* Efectos de carga */
.login-btn.loading {
    pointer-events: none;
    opacity: 0.8;
}

.login-btn.loading::after {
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
.login-btn:focus-visible,
.input-wrapper input:focus-visible,
.forgot-password:focus-visible {
    outline: 2px solid var(--verde-principal);
    outline-offset: 2px;
}
    </style>
</head>
<body>
    <div class="login-container">
        <h2 class="login-title">Iniciar Sesión</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @if ($errors->has('login'))
                    {{ $errors->first('login') }}
                @else
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif


        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="username">Usuario o Email</label>
                <div class="input-wrapper">
                    <input id="username" type="text" name="username" value="{{ old('username') }}" 
                           autofocus placeholder="Ingresa tu usuario o email">
                </div>
                @error('username')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-wrapper">
                    <input id="password" type="password" name="password" 
                           placeholder="Ingresa tu contraseña">
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="login-btn">Iniciar Sesión</button>
            <div class="login-link">
                ¿Todavía no tienes una cuenta? <a href="{{ route('register') }}">Registrate</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            
            togglePassword.addEventListener('click', function() {
                // Cambiar el tipo de input
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                // Cambiar el ícono
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</body>
</html>