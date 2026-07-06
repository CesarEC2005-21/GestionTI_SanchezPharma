<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            /* Paleta de colores para administrador */
            --admin-primary: #1e293b;
            --admin-secondary: #334155;
            --admin-accent: #027d5b;
            --admin-accent-light: #08c18a;
            --admin-accent-dark: #41e3af;
            --admin-background: #0f172a;
            --admin-surface: #1e293b;
            --admin-surface-light: #334155;
            --admin-text: #f8fafc;
            --admin-text-muted: #cbd5e1;
            --admin-text-dark: #0f172a;
            --admin-error: #ef4444;
            --admin-success: #10b981;
            --admin-border: #475569;
            --admin-shadow: rgba(15, 23, 42, 0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--admin-background) 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--admin-text);
            position: relative;
            overflow: hidden;
        }

        /* Efecto de partículas */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            background: linear-gradient(45deg, var(--admin-accent), var(--admin-accent-light));
            border-radius: 50%;
            opacity: 0.6;
            filter: blur(1px);
        }

        /* Contenedor principal del login */
        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
        }

        .login-card {
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(71, 85, 105, 0.3);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow:
                0 25px 50px var(--admin-shadow),
                0 0 0 1px rgba(248, 250, 252, 0.05);
            position: relative;
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--admin-accent), var(--admin-accent-light), var(--admin-accent-dark));
        }

        .login-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.03) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }

        /* Título */
        .login-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: var(--admin-text);
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
            position: relative;
            z-index: 2;
        }

        .login-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--admin-accent), var(--admin-accent-light));
            border-radius: 2px;
        }

        /* Alertas */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin: 1.5rem 0;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.4s ease-out;
            position: relative;
            z-index: 2;
        }

        .alert::before {
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 1.1rem;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05));
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .alert-success::before {
            content: '\f00c';
            color: var(--admin-success);
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05));
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .alert-error::before {
            content: '\f071';
            color: var(--admin-error);
        }

        /* Formulario */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 2;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            color: var(--admin-text);
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.025em;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-input {
            width: 100%;
            padding: 1.25rem 1.5rem;
            background: rgba(51, 65, 85, 0.5);
            border: 2px solid var(--admin-border);
            border-radius: 16px;
            font-size: 1rem;
            color: var(--admin-text);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .form-input::placeholder {
            color: var(--admin-text-muted);
            opacity: 0.7;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--admin-accent);
            background: rgba(51, 65, 85, 0.8);
            box-shadow:
                0 0 0 3px rgba(245, 158, 11, 0.1),
                0 8px 25px rgba(245, 158, 11, 0.15);
            transform: translateY(-2px);
        }

        /* Icono de mostrar/ocultar contraseña */
        .password-toggle {
            position: absolute;
            right: 1.25rem;
            color: var(--admin-text-muted);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            z-index: 3;
        }

        .password-toggle:hover {
            color: var(--admin-accent);
            transform: scale(1.1);
        }

        /* Mensajes de error */
        .error-message {
            color: var(--admin-error);
            font-size: 0.875rem;
            margin-top: 0.75rem;
            display: flex;
            align-items: center;
            gap: 6px;
            animation: fadeIn 0.3s ease-out;
        }

        .error-message::before {
            content: '\f06a';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 0.8rem;
        }

        /* Botón de login */
        .login-button {
            width: 100%;
            padding: 1.25rem;
            background: linear-gradient(135deg, var(--admin-accent), var(--admin-accent-light));
            color: var(--admin-text-dark);
            border: none;
            border-radius: 16px;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            position: relative;
            overflow: hidden;
            z-index: 2;
        }

        .login-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow:
                0 15px 35px rgba(11, 245, 171, 0.313),
                0 5px 15px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, var(--admin-accent-light), var(--admin-accent-dark));
        }

        .login-button:hover::before {
            left: 100%;
        }

        .login-button:active {
            transform: translateY(-1px);
        }

        /* Animaciones */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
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

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Responsivo */
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-card {
                padding: 2rem 1.5rem;
                border-radius: 20px;
            }

            .login-title {
                font-size: 1.75rem;
            }

            .form-input {
                padding: 1rem 1.25rem;
                font-size: 0.95rem;
            }

            .login-button {
                padding: 1rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 360px) {
            .login-card {
                padding: 1.5rem 1rem;
            }

            .login-title {
                font-size: 1.5rem;
            }

            .form-input {
                padding: 0.875rem 1rem;
            }
        }

        /* Estados de carga */
        .login-button.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .login-button.loading::after {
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
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        /* Accesibilidad */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        .login-button:focus-visible,
        .form-input:focus-visible,
        .password-toggle:focus-visible {
            outline: 2px solid var(--admin-accent);
            outline-offset: 2px;
        }
    </style>
</head>

<body>
    <!-- Efecto de partículas -->
    <div class="particles" id="particles"></div>

    <div class="login-container">
        <div class="login-card">
            <h1 class="login-title">ACCESO ADMINISTRADOR</h1>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    Credenciales incorrectas. Por favor, intente nuevamente.
                </div>
            @endif

            <form method="POST" action="{{ route('loginAdmin.login') }}">
                @csrf

                <div class="form-group">
                    <label for="username" class="form-label">Usuario</label>
                    <div class="input-wrapper">
                        <input id="username" type="text" class="form-input" name="username"
                            value="{{ old('username') }}" required autofocus placeholder="Ingrese su nombre de usuario">
                    </div>
                    @error('username')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-wrapper">
                        <input id="password" type="password" class="form-input" name="password" required
                            placeholder="Ingrese su contraseña">
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="login-button">
                    INGRESAR
                </button>
            </form>
        </div>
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

            // Efecto de partículas simple
            const particles = document.getElementById('particles');
            if (particles) {
                for (let i = 0; i < 50; i++) {
                    const particle = document.createElement('div');
                    particle.style.position = 'absolute';
                    particle.style.width = Math.random() * 5 + 1 + 'px';
                    particle.style.height = particle.style.width;
                    particle.style.backgroundColor = 'rgba(37, 99, 235, 0.2)';
                    particle.style.borderRadius = '50%';
                    particle.style.top = Math.random() * 100 + 'vh';
                    particle.style.left = Math.random() * 100 + 'vw';
                    particle.style.animation = `float ${Math.random() * 20 + 10}s linear infinite`;

                    const keyframes = `
                        @keyframes float {
                            0% {
                                transform: translate(0, 0);
                            }
                            100% {
                                transform: translate(${Math.random() * 100 - 50}vw, ${Math.random() * 100 - 50}vh);
                            }
                        }
                    `;

                    const style = document.createElement('style');
                    style.innerHTML = keyframes;
                    document.head.appendChild(style);

                    particles.appendChild(particle);
                }
            }

            // 🔒 Bloqueo de campos si está bloqueado desde el backend
            @if (session('locked'))
                const lockSeconds = {{ session('lock_seconds') }};
                const usernameInput = document.getElementById('username');
                const passwordInput = document.getElementById('password');
                const submitButton = document.querySelector('.login-button');

                usernameInput.disabled = true;
                passwordInput.disabled = true;
                submitButton.disabled = true;
                submitButton.innerText = `BLOQUEADO (${Math.ceil(lockSeconds/60)} min)`; 

                let remaining = lockSeconds;
                const interval = setInterval(() => {
                    remaining--;
                    if (remaining <= 0) {
                        clearInterval(interval);
                        usernameInput.disabled = false;
                        passwordInput.disabled = false;
                        submitButton.disabled = false;
                        submitButton.innerText = 'INGRESAR';
                    } else {
                        const mins = Math.floor(remaining / 60);
                        const secs = remaining % 60;
                        submitButton.innerText = `BLOQUEADO (${mins}:${secs.toString().padStart(2, '0')})`;
                    }
                }, 1000);
            @endif
        });
    </script>
</body>
</html>
