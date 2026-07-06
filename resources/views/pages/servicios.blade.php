@extends('templates.app')

@section('title', 'Servicios')

@push('styles')
    @vite('resources/css/pages/style-servicios.css') 
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
@endpush

<?php
// Puedes incluir aquí consultas a la base de datos para los servicios
$serviciosDestacados = [
    [
        'id' => 1,
        'nombre' => 'Vacunación',
        'descripcion' => 'Servicio completo de vacunación con profesionales certificados',
        'icono' => 'syringe',
        'detalles' => 'Incluye influenza, tétanos, hepatitis B y más'
    ],
    [
        'id' => 2,
        'nombre' => 'Chequeos Médicos',
        'descripcion' => 'Mediciones básicas de salud sin costo',
        'icono' => 'heartbeat',
        'detalles' => 'Presión arterial, glucosa, temperatura y más'
    ],
    // Más servicios...
];
?>

@section('content')
    <!-- Hero Banner -->
        <section class="hero-servicios">
            <div class="hero-content">
                <h1>Nuestros <span>Servicios</span> Profesionales</h1>
                <p>En Sánchez Pharma ofrecemos mucho más que medicamentos, cuidamos de tu salud integral</p>
            </div>
            <div class="hero-image">
                <img src="assets/images/servicios-hero.jpg" alt="Servicios Farmacéuticos">
            </div>
        </section>
        
        <!-- Servicios Destacados -->
        <section class="servicios-destacados">
            <div class="section-header">
                <h2>Servicios Farmacéuticos</h2>
                <p>Conoce nuestros servicios especializados disponibles en todas nuestras sucursales</p>
            </div>
            
            <div class="servicios-grid">
                <?php foreach ($serviciosDestacados as $servicio): ?>
                <div class="servicio-card">
                    <div class="servicio-icon">
                        <i class="fas fa-<?= $servicio['icono'] ?>"></i>
                    </div>
                    <h3><?= $servicio['nombre'] ?></h3>
                    <p><?= $servicio['descripcion'] ?></p>
                    <div class="servicio-detalles">
                        <p><small><?= $servicio['detalles'] ?></small></p>
                    </div>
                    <a href="" class="btn-servicio">
                        Más información
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- Servicios Adicionales -->
        <section class="servicios-adicionales">
            <div class="section-header">
                <h2>Otros Servicios</h2>
                <p>Valor agregado para nuestros clientes</p>
            </div>
            
            <div class="servicios-lista">
                <div class="servicio-item">
                    <div class="servicio-info">
                        <h3>Entrega a Domicilio</h3>
                        <p>Recibe tus medicamentos en la comodidad de tu hogar en menos de 24 horas</p>
                    </div>
                    <div class="servicio-action">
                        <a href="#" class="btn-outline">Solicitar</a>
                    </div>
                </div>
                
                <div class="servicio-item">
                    <div class="servicio-info">
                        <h3>Control de Medicamentos</h3>
                        <p>Sistema de recordatorio para la toma de medicamentos con seguimiento profesional</p>
                    </div>
                    <div class="servicio-action">
                        <a href="#" class="btn-outline">Registrarse</a>
                    </div>
                </div>
                
                <div class="servicio-item">
                    <div class="servicio-info">
                        <h3>Asesoría Nutricional</h3>
                        <p>Consulta con nuestros especialistas en nutrición y suplementos</p>
                    </div>
                    <div class="servicio-action">
                        <a href="#" class="btn-outline">Agendar cita</a>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-servicios">
            <div class="cta-content">
                <h2>¿Necesitas un servicio especial?</h2>
                <p>Contáctanos para brindarte una solución personalizada</p>
                <a href="" class="btn-cta">Contactar ahora</a>
            </div>
        </section>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush