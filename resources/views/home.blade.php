@extends('templates.app')

@section('title', 'Inicio')

@push('styles')
    @vite('resources/css/pages/style-home.css')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
@endpush

@section('content')
    <!-- Sección Hero -->
    <section class="hero-banner"
        style="background-image: linear-gradient(135deg, rgba(8,193,138,0.5), rgba(2,125,91,0.9)), url('{{ asset('images/fondo-home.jpg') }}'); background-size: cover; background-position: center;">
        <div class="hero-content">
            <h1>Bienvenido a <strong>Sánchez Pharma</strong></h1>
            <p class="hero-subtitle">Tu farmacia confiable las 24 horas del día</p>
            <a href="{{ route('catalogo') }}" class="btn btn-primary">Ver Productos</a>
            <a href="{{ route('contacto') }}" class="btn btn-secondary">Contáctanos</a>
        </div>
        <div class="hero-video">
            <video src="{{ asset('video/video-home.mp4') }}" autoplay muted loop playsinline>
        </div>
    </section>

    <!-- Sección de características -->
    <section class="features">
        <div class="feature-card">
            <i class="fas fa-truck"></i>
            <h3>Envío Rápido</h3>
            <p>Recibe tus medicamentos en menos de 24 horas</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-pills"></i>
            <h3>+5,000 Productos</h3>
            <p>Amplio catálogo de medicamentos y artículos de salud</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-user-md"></i>
            <h3>Asesoría Médica</h3>
            <p>Consulta con nuestros farmacéuticos especializados en nuestras sedes</p>
        </div>
    </section>

    <!-- Sección de productos destacados -->
    <section class="featured-products">
        <h2 class="section-title">Productos Destacados</h2>
        <div class="products-grid">
            @forelse($productos_destacados as $producto)
                <div class="product-card">
                    <div class="product-badge">Destacado</div>
                    @if ($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
                    @else
                        <img src="{{ asset('images/default.png') }}" alt="Sin imagen">
                    @endif
                    <h3>{{ $producto->nombre }}</h3>
                    <p class="price">S/. {{ number_format($producto->precio, 2) }}</p>
                    <a href="{{ route('detalleProducto', [
                        'categoria' => $producto->categoria->slug,
                        'slug' => $producto->slug,
                    ]) }}"
                        class="btn-product-destacado">Ver Detalles</a>
                </div>
            @empty
                <p>No hay productos destacados en este momento.</p>
            @endforelse
        </div>
        <div class="section-footer">
            <a href="{{ route('catalogo') }}" class="btn btn-outline">Ver todos los productos</a>
        </div>
    </section>

    <!-- Sección de servicios -->
    <section class="services featured-products">
        <h2 class="section-title">Nuestros Servicios</h2>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-syringe"></i>
                <h3>Vacunación</h3>
                <p>Servicio de vacunación contra influenza, tétanos y más</p>
            </div>
            <div class="service-card">
                <i class="fas fa-heartbeat"></i>
                <h3>Chequeos Médicos</h3>   
                <p>Medición de presión arterial, glucosa y más</p>
            </div>
            <div class="service-card">
                <i class="fas fa-pills"></i>
                <h3>Asesoría Nutricional</h3>
                <p>Recomendaciones personalizadas sobre suplementos y vitaminas</p>
            </div>
            <div class="service-card">
                <i class="fas fa-first-aid"></i>
                <h3>Primeros Auxilios</h3>
                <p>Atención básica en casos de emergencia y heridas menores</p>
            </div>
            <div class="service-card">
                <i class="fas fa-user-md"></i>
                <h3>Consulta Básica</h3>
                <p>Orientación médica inicial para síntomas comunes</p>
            </div>
        </div>
        <a href="{{ route('sedes') }}" class="btn  btn-outline">Visita nuestras sedes</a>
    </section>

    <section class="testimonials-section featured-products">
        <div class="container">
            <h2 class="section-title">Lo que dicen nuestros clientes</h2>
            <div class="testimonials-grid">
                @forelse($testimonios as $testimonio)
                    <article class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="testimonial-avatar">
                                <img src="{{ asset('images/avatar.jpg') }}" alt="{{ $testimonio->nombre }}"
                                    loading="lazy">
                            </div>
                            <div class="testimonial-text">
                                <blockquote class="testimonial-quote">
                                    <p>“{{ $testimonio->mensaje }}”</p>
                                </blockquote>
                                <div class="testimonial-meta">
                                    <h3 class="testimonial-author">{{ $testimonio->nombre }}</h3>
                                    @if ($testimonio->sede)
                                        <span class="testimonial-location">Cliente en
                                            {{ $testimonio->sede->nombre }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="no-testimonials">
                        <p>Aún no hay testimonios públicos. ¡Sé el primero en dejarnos tu opinión!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
