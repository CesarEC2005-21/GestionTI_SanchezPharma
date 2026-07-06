<footer class="admin-footer">
    <div class="footer-container">
        <div class="footer-left">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Sanchez Pharma') }} - Todos los derechos reservados</p>
            
            <div class="footer-links">
                <a href="{{ route('homeAdmin') }}" class="footer-link">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <a href="{{ route('settings') }}" class="footer-link">
                    <i class="fas fa-cog"></i> Configuración
                </a>
                <a href="#" class="footer-link" data-bs-toggle="modal" data-bs-target="#helpModal">
                    <i class="fas fa-question-circle"></i> Ayuda
                </a>
            </div>
        </div>
        
        <div class="footer-right">
            <div class="version-info">
                <span class="version">v{{ config('app.version', '1.0.0') }}</span>
                <span class="environment {{ app()->environment() }}">
                    {{ strtoupper(app()->environment()) }}
                </span>
            </div>
            
            <div class="tech-stack">
                <span>Powered by:</span>
                <i class="fab fa-laravel" style="color: #ff2d20; font-size: 1.5rem; margin-left: 10px;" title="Laravel"></i>
                <i class="fab fa-bootstrap" style="color: #7952b3; font-size: 1.5rem; margin-left: 10px;" title="Bootstrap"></i>
            </div>
        </div>
    </div>
</footer>

<!-- Modal de Ayuda -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ayuda del Sistema</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Para asistencia técnica, por favor contactar al equipo de desarrollo:</p>
                <ul>
                    <li><i class="fas fa-envelope"></i> soporte@sanchezpharma.com</li>
                    <li><i class="fas fa-phone"></i> +1 234 567 890</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>