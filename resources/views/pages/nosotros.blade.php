@extends('templates.app')

@section('title', 'Notrosos')

@push('styles')
    @vite('resources/css/pages/style-nosotros.css')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
@endpush

@section('content')
    <section class="nosotros">
        <div class="nosotros-info">
            <h1 class="section-title">¿Quiénes somos?</h1>
            <p><strong>SANCHEZ PHARMA</strong> es una droguería peruana dedicada a brindar soluciones de salud accesibles,
                confiables y de calidad. La venta de medicamentos y demás para el cuidado de tu salud. Nos hemos posicionado
                como un aliado clave en el cuidado de la salud de miles de familias.</p>
        </div>

        <!-- ---DIV - NosotrosCarrusel--- -->
        <!-- ---------------------------- -->
        <div id="nosotrosCarrusel" class="carrusel">
            <div class="carrusel-nosotros-inner" id="carruselNosotrosInner">
                <?php
                $imagenes = ['images/carrusel-nosotros/nosotros1.jpg', 'images/carrusel-nosotros/nosotros2.jpg', 'images/carrusel-nosotros/nosotros3.jpg'];
                foreach ($imagenes as $ruta) {
                    echo "<div class='carrusel-itemNosotros'>
                                                            <img src='$ruta' alt='Nosotros'>
                                                            </div>";
                }
                ?>
            </div>
            <button class="carrusel-btnNosotros prev" id="btnPrev">‹</button>
            <button class="carrusel-btnNosotros next" id="btnNext">›</button>
        </div>

        <div class="nosotros-info">
            <h2 class="section-title">Nuestra historia</h1>
                <p><strong>SANCHEZ PHARMA</strong> es una farmacia peruana dedicada a brindar soluciones de salud
                    accesibles, confiables y de calidad. Nos hemos posicionado como un aliado clave en el cuidado de la
                    salud de miles de familias.</p>
        </div>

        <!-- -----DIV - MisionVision----- -->
        <!-- ---------------------------- -->
        <div class="missionvision">
            <nav class="nosotros-info card-missionvision">
                <h2 class="section-title">Nuestra misión</h2>
                <p>Brindar acceso a medicamentos, productos de cuidado personal y asesoría farmacéutica de calidad,
                    priorizando la salud y satisfacción de nuestros clientes.</p>
            </nav>

            <nav class="nosotros-info card-missionvision">
                <h2 class="section-title">Nuestra visión</h2>
                <p>Consolidarnos como una de las cadenas farmacéuticas líderes en el norte del país, impulsando la
                    innovación, el buen servicio y el acceso universal a la salud.</p>
            </nav>
        </div>

        <!-- --------DIV - Valores------- -->
        <!-- ---------------------------- -->
        <div class="Valores nosotros-info">
            <h2 class="section-title">Valores</h2>
            <ul class="valores-list">
                <li>
                    <span class="icon">🤝</span>
                    <strong>Compromiso:</strong> Nos dedicamos a mejorar la salud y calidad de vida de nuestros clientes.
                </li>
                <li>
                    <span class="icon">✅</span>
                    <strong>Calidad:</strong> Garantizamos productos seguros y eficaces, respaldados por proveedores
                    confiables.
                </li>
                <li>
                    <span class="icon">⚖️</span>
                    <strong>Integridad:</strong> Actuamos con transparencia, ética y respeto en cada proceso.
                </li>
                <li>
                    <span class="icon">💬</span>
                    <strong>Empatía:</strong> Escuchamos activamente las necesidades de cada persona que confía en nosotros.
                </li>
                <li>
                    <span class="icon">🌱</span>
                    <strong>Responsabilidad social:</strong> Participamos en campañas de salud y programas de educación
                    comunitaria.
                </li>
            </ul>
        </div>

        <div class="nosotros-info our-team">
            <h2 class="section-title">Nuestro equipo</h2>
            <p>Contamos con un equipo profesional conformado por químicos farmacéuticos, técnicos en farmacia y personal
                capacitado en atención al cliente, listos para asesorarte de forma cálida y efectiva.</p>
        </div>

        <div class="nosotros-info">
            <h2 class="section-title">Compromiso con la comunidad</h2>
            <p>En <strong>SANCHEZ PHARMA</strong> creemos en una salud accesible para todos. Por eso apoyamos programas
                sociales, brindamos charlas preventivas y colaboramos con organizaciones locales.</p>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/header.js')
@endpush
