<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Código | Admin</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;400;500&display=swap"
        rel="stylesheet">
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
            opacity: 0.4;
            filter: blur(1px);
        }

        /* Contenedor principal */
        .verification-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
        }

        .verification-card {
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

        .verification-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--admin-accent), var(--admin-accent-light), var(--admin-accent-dark));
        }

        .verification-card::after {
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

        /* Header de verificación */
        .verification-header {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 2;
        }

        .verification-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--admin-accent), var(--admin-accent-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
            animation: pulse 2s ease-in-out infinite;
        }

        .verification-icon svg {
            width: 40px;
            height: 40px;
            fill: var(--admin-text-dark);
        }

        .verification-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--admin-text);
            margin-bottom: 0.75rem;
            letter-spacing: -0.025em;
        }

        .verification-subtitle {
            color: var(--admin-text-muted);
            font-size: 1rem;
            line-height: 1.5;
        }

        /* Formulario de verificación */
        .verification-form {
            position: relative;
            z-index: 2;
        }

        /* Inputs de código */
        .code-inputs {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .code-input {
            width: 60px;
            height: 70px;
            background: rgba(51, 65, 85, 0.5);
            border: 2px solid var(--admin-border);
            border-radius: 16px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--admin-text);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .code-input:focus {
            outline: none;
            border-color: var(--admin-accent);
            background: rgba(51, 65, 85, 0.8);
            box-shadow:
                0 0 0 3px rgba(245, 158, 11, 0.1),
                0 8px 25px rgba(245, 158, 11, 0.15);
            transform: translateY(-2px) scale(1.05);
        }

        .code-input.error {
            border-color: var(--admin-error);
            background: rgba(239, 68, 68, 0.1);
            animation: shake 0.5s ease-in-out;
        }

        .code-input:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: rgba(71, 85, 105, 0.3);
        }

        /* Mensajes de error */
        .error-message {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05));
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
            color: #f87171;
            font-weight: 600;
            animation: slideIn 0.4s ease-out;
        }

        /* Contador de intentos */
        .attempts-counter {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 0.95rem;
            color: var(--admin-text-muted);
        }

        .attempts-counter .remaining {
            color: var(--admin-accent);
            font-weight: 600;
        }

        .attempts-counter .blocked {
            color: var(--admin-error);
            font-weight: 600;
            animation: blink 1s ease-in-out infinite;
        }

        /* Botón de verificación */
        .verification-button {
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
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .verification-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        .verification-button:not(:disabled):hover {
            transform: translateY(-3px);
            box-shadow:
                0 15px 35px rgba(11, 245, 171, 0.313),
                0 5px 15px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, var(--admin-accent-light), var(--admin-accent-dark));
        }

        .verification-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .verification-button:not(:disabled):hover::before {
            left: 100%;
        }

        /* Enlace de reenvío */
        .resend-code {
            text-align: center;
            color: var(--admin-text-muted);
            font-size: 0.95rem;
            position: relative;
            z-index: 2;
        }

        .resend-link {
            color: var(--admin-accent);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .resend-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--admin-accent);
            transition: width 0.3s ease;
        }

        .resend-link:hover {
            color: var(--admin-accent-light);
        }

        .resend-link:hover::after {
            width: 100%;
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

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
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

            .verification-card {
                padding: 2rem 1.5rem;
                border-radius: 20px;
            }

            .verification-title {
                font-size: 1.75rem;
            }

            .verification-subtitle {
                font-size: 0.9rem;
            }

            .verification-icon {
                width: 70px;
                height: 70px;
            }

            .verification-icon svg {
                width: 35px;
                height: 35px;
            }

            .code-inputs {
                gap: 0.75rem;
            }

            .code-input {
                width: 50px;
                height: 60px;
                font-size: 1.25rem;
            }

            .verification-button {
                padding: 1rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 360px) {
            .verification-card {
                padding: 1.5rem 1rem;
            }

            .verification-title {
                font-size: 1.5rem;
            }

            .code-inputs {
                gap: 0.5rem;
            }

            .code-input {
                width: 45px;
                height: 55px;
                font-size: 1.1rem;
            }
        }

        /* Estados de carga */
        .verification-button.loading::after {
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

        .verification-button:focus-visible,
        .code-input:focus-visible,
        .resend-link:focus-visible {
            outline: 2px solid var(--admin-accent);
            outline-offset: 2px;
        }
    </style>
</head>

<body>
    <!-- Efecto de partículas -->
    <div class="particles" id="particles"></div>

    <div class="verification-container">
        <div class="verification-card">
            <div class="verification-header">
                <div class="verification-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z" />
                    </svg>
                </div>
                <h1 class="verification-title">Verificación de Seguridad</h1>
                <p class="verification-subtitle">Código de 6 dígitos enviado a tu correo electrónico</p>
            </div>

            <form method="POST" action="{{ route('verifyAdmin') }}" class="verification-form" id="verificationForm">
                @csrf

                <div class="code-inputs">
                    <input type="text" class="code-input @error('verification_code') error @enderror" name="digit1"
                        maxlength="1" pattern="[0-9]" required autofocus>
                    <input type="text" class="code-input @error('verification_code') error @enderror" name="digit2"
                        maxlength="1" pattern="[0-9]" required>
                    <input type="text" class="code-input @error('verification_code') error @enderror" name="digit3"
                        maxlength="1" pattern="[0-9]" required>
                    <input type="text" class="code-input @error('verification_code') error @enderror" name="digit4"
                        maxlength="1" pattern="[0-9]" required>
                    <input type="text" class="code-input @error('verification_code') error @enderror" name="digit5"
                        maxlength="1" pattern="[0-9]" required>
                    <input type="text" class="code-input @error('verification_code') error @enderror" name="digit6"
                        maxlength="1" pattern="[0-9]" required>
                </div>

                <input type="hidden" name="verification_code" id="verification_code">

                @error('verification_code')
                    <div class="error-message">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror

                <div class="attempts-counter" id="attemptsCounter">
                    @php
                        $attempts = session('verify_attempts', 0);
                        $remaining = 5 - $attempts;
                    @endphp
                    @if ($remaining > 0)
                        Intentos restantes: <span class="remaining">{{ $remaining }}/5</span>
                    @else
                        <span class="blocked">Cuenta bloqueada temporalmente</span>
                    @endif
                </div>

                <button type="submit" class="verification-button" id="verifyButton">
                    Verificar
                </button>
            </form>

            <div class="resend-code">
                ¿No recibiste el código? <a href="{{ route('loginAdmin') }}" class="resend-link">Volver a enviar</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.code-input');
            const hiddenInput = document.getElementById('verification_code');
            const form = document.getElementById('verificationForm');
            const attemptsCounter = document.getElementById('attemptsCounter');
            const verifyButton = document.getElementById('verifyButton');

            // Manejar el auto-foco entre inputs
            inputs.forEach((input, index) => {
                input.addEventListener('input', function() {
                    if (this.value.length === 1) {
                        if (index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        } else {
                            // Cuando se completa el último dígito, enviar automáticamente
                            updateHiddenInput();
                            autoSubmit();
                        }
                    }
                    updateHiddenInput();
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && this.value.length === 0 && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });

            // Actualizar el input hidden con el código completo
            function updateHiddenInput() {
                let code = '';
                inputs.forEach(input => {
                    code += input.value;
                });
                hiddenInput.value = code;

                // Habilitar/deshabilitar botón según código completo
                verifyButton.disabled = code.length !== 6;
            }

            // Variable para prevenir doble envío (que causa error 419)
            let isSubmitting = false;

            // Enviar automáticamente cuando el código esté completo
            function autoSubmit() {
                if (hiddenInput.value.length === 6 && !isSubmitting) {
                    isSubmitting = true;
                    verifyButton.disabled = true;
                    verifyButton.classList.add('loading');
                    form.submit();
                }
            }
            
            // Prevenir doble envío si hacen click o enter manual
            form.addEventListener('submit', function(e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return false;
                }
                isSubmitting = true;
                verifyButton.disabled = true;
                verifyButton.classList.add('loading');
            });

            // Pegar código desde el portapapeles
            document.addEventListener('paste', function(e) {
                const pasteData = e.clipboardData.getData('text').trim();
                if (pasteData.length === 6 && /^\d+$/.test(pasteData)) {
                    for (let i = 0; i < 6; i++) {
                        if (inputs[i]) {
                            inputs[i].value = pasteData[i] || '';
                        }
                    }
                    updateHiddenInput();
                    inputs[5].focus();
                    autoSubmit();
                    e.preventDefault();
                }
            });

            // Efecto de partículas
            createParticles();

            // Verificar si hay intentos fallidos
            @if ($remaining <= 0)
                disableInputs();
                startCountdown(60); // 60 segundos de bloqueo
            @endif
        });

        function disableInputs() {
            const inputs = document.querySelectorAll('.code-input');
            const verifyButton = document.getElementById('verifyButton');

            inputs.forEach(input => {
                input.disabled = true;
                input.placeholder = '✖';
            });

            verifyButton.disabled = true;
        }

        function startCountdown(seconds) {
            const attemptsCounter = document.getElementById('attemptsCounter');
            let remaining = seconds;

            const countdown = setInterval(() => {
                attemptsCounter.innerHTML =
                    `Intenta nuevamente en: <span class="blocked">${remaining} segundos</span>`;
                remaining--;

                if (remaining < 0) {
                    clearInterval(countdown);
                    window.location.reload();
                }
            }, 1000);
        }

        function createParticles() {
            const container = document.getElementById('particles');
            const particleCount = 30;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                // Tamaño aleatorio entre 1px y 3px
                const size = Math.random() * 2 + 1;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;

                // Posición inicial aleatoria
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;

                // Animación
                const duration = Math.random() * 20 + 10;
                const delay = Math.random() * 5;
                particle.style.animation = `float ${duration}s linear ${delay}s infinite`;

                // Añadir estilos de animación
                const style = document.createElement('style');
                style.textContent = `
                        @keyframes float {
                            0% {
                                transform: translate(0, 0);
                                opacity: 0;
                            }
                            10% {
                                opacity: 1;
                            }
                            90% {
                                opacity: 1;
                            }
                            100% {
                                transform: translate(${Math.random() * 200 - 100}px, ${Math.random() * 200 - 100}px);
                                opacity: 0;
                            }
                        }
                    `;
                document.head.appendChild(style);

                container.appendChild(particle);
            }
        }
    </script>
</body>

</html>
