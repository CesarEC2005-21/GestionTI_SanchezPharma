<footer class="pharmacy-footer">
    <div class="footer-container">
        <div class="footer-grid">
            <!-- Columna 1: Logo y descripción -->
            <div class="footer-column footer-brand">
                <div class="footer-logo">
                    <img src="{{ asset('images/logo_pharma.jpg') }}" alt="Logo Farmacia" class="logo-img" loading="lazy">
                    <span class="pharmacy-name">Droguería Sanchez Pharma</span>
                </div>
                <p class="footer-description">
                    Proporcionando cuidado y bienestar a nuestra comunidad desde 1995. 
                    Comprometidos con tu salud en cada paso.
                </p>
                <div class="social-icons">
                    <a href="https://www.facebook.com/share/16wBduTW7o/?mibextid=qi2Omg" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Columna 2: Enlaces rápidos -->
            <div class="footer-column">
                <h3 class="footer-title">Enlaces Rápidos</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('loginAdmin') }}"><i class="fas fa-chevron-right"></i> Inicio Intranet</a></li>
                    <li><a href="{{ route('catalogo') }}"><i class="fas fa-chevron-right"></i> Catálogo</a></li>
                    <li><a href="{{ route('contacto') }}"><i class="fas fa-chevron-right"></i> Contacto</a></li>
                    <li><a href="{{ route('nosotros') }}"><i class="fas fa-chevron-right"></i> Nosotros</a></li>
                    <li><a href="{{ route('sedes') }}"><i class="fas fa-chevron-right"></i> Sedes</a></li>
                </ul>
            </div>

            <!-- Columna 3: Información de contacto -->
            <div class="footer-column">
                <h3 class="footer-title">Contacto</h3>
                <ul class="contact-info">
                    <li><i class="fas fa-map-marker-alt"></i> <span>Av. Salud 123, Chiclayo</span></li>
                    <li><i class="fas fa-phone"></i> <span>+1 234 567 890</span></li>
                    <li><i class="fas fa-envelope"></i> <span>sanchezpharma14@gmail.com</span></li>
                    <li><i class="fas fa-clock"></i> <span>Lunes-Viernes: 8:00 - 20:00</span></li>
                    <li><i class="fas fa-clock"></i> <span>Sábado: 9:00 - 14:00</span></li>
                </ul>
            </div>

            <!-- Columna 4: Boletín informativo -->
            <div class="footer-column footer-newsletter">
                <h3 class="footer-title">Boletín Informativo</h3>
                <p class="newsletter-text">
                    Suscríbete para recibir actualizaciones sobre nuevos medicamentos, promociones y consejos de salud.
                </p>
                <form class="newsletter-form">
                    <div class="input-group">
                        <input type="email" placeholder="Tu correo electrónico" class="newsletter-input" required>
                        <button type="submit" class="newsletter-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                <div class="payment-methods">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fab fa-cc-amex"></i>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright">
                &copy; {{ now()->year }} Farmacia Salud Integral. Todos los derechos reservados.
            </div>
            <div class="legal-links">
                <a href="#">Política de Privacidad</a>
                <a href="#">Términos de Servicio</a>
                <a href="#">Aviso Legal</a>
            </div>
        </div>
    </div>
</footer>