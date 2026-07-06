@extends('templates.app')

@section('title', 'Home Cliente')

@push('styles')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
    <style>
        .client-dashboard {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 3rem 2rem;
            background-color: var(--fondo-claro);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .client-dashboard::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--verde-principal), var(--verde-claro));
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            position: relative;
        }

        .welcome-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--verde-principal);
            border-radius: 3px;
        }

        .welcome-section h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: var(--verde-oscuro);
            text-transform: none;
            font-weight: 700;
            letter-spacing: normal;
        }

        .welcome-section p {
            color: var(--gris-oscuro);
            font-size: 1.1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .feature-card {
            background: var(--fondo-claro);
            border-radius: 12px;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--verde-principal);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card i {
            font-size: 2.5rem;
            color: var(--verde-principal);
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--verde-principal), var(--verde-claro));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .feature-card h3 {
            color: var(--verde-oscuro);
            margin-bottom: 1rem;
            font-size: 1.4rem;
            font-weight: 600;
            text-transform: none;
        }

        .feature-card p {
            color: var(--gris-oscuro);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .feature-card a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.5rem;
            background: linear-gradient(135deg, var(--verde-principal), var(--verde-claro));
            color: white;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(8, 193, 138, 0.3);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .feature-card a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8, 193, 138, 0.4);
        }

        .feature-card a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--verde-claro), var(--verde-principal));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .feature-card a:hover::before {
            opacity: 1;
        }

        .feature-card a span {
            position: relative;
            z-index: 1;
        }

        .logout-section {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gris-claro);
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 2rem;
            background-color: var(--error);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
            position: relative;
            overflow: hidden;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        .logout-btn i {
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .client-dashboard {
                padding: 2rem 1rem;
                margin: 1rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .welcome-section h1 {
                font-size: 2rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="client-dashboard">
        <div class="welcome-section">
            <h1>Bienvenido, {{ Auth::user()->name }}</h1>
            <p>¿Qué te gustaría hacer hoy?</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-home"></i>
                <h3>Inicio</h3>
                <p>Vuelve a la página principal del sitio</p>
                <a href="{{ route('home') }}">Ir al Inicio</a>
            </div>

            <div class="feature-card">
                <i class="fas fa-users"></i>
                <h3>Nosotros</h3>
                <p>Conoce más sobre nuestra empresa</p>
                <a href="{{ route('nosotros') }}">Conócenos</a>
            </div>

            <div class="feature-card">
                <i class="fas fa-box-open"></i>
                <h3>Catálogo</h3>
                <p>Explora nuestros productos disponibles</p>
                <a href="{{ route('catalogo') }}">Ver Catálogo</a>
            </div>

            <div class="feature-card">
                <i class="fas fa-shopping-bag"></i>
                <h3>Mis Pedidos</h3>
                <p>Revisa el estado de tus pedidos</p>
                <a href="{{ route('client.orders') }}">Ver Pedidos</a>
            </div>

            <div class="feature-card">
                <i class="fas fa-id-card"></i>
                <h3>Perfil</h3>
                <p>Administra tu información personal</p>
                <a href="{{ route('profile') }}">Editar Perfil</a>
            </div>

            <div class="feature-card">
                <i class="fas fa-envelope"></i>
                <h3>Contáctanos</h3>
                <p>¿Tienes dudas? Escríbenos</p>
                <a href="{{ route('contacto') }}">Contactar</a>
            </div>
        </div>

        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
