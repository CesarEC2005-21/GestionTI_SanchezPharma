|@extends('templates.app')

@section('title', 'Catálogo - Categoría - Producto')

@push('styles')
    @vite('resources/css/pages/style-catalogo_detalle.css')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
@endpush

@section('content')
    <div class="detalle-producto-page">
        <a href="{{ route('catalogo.categoria', $categoriaObj->slug) }}" class="btn btn-secondary">&larr; Volver a
            {{ $categoriaObj->nombre }}</a>
        <a href="{{ route('catalogo') }}" class="btn btn-secondary btn-catalogo">Ver todo el catálogo</a>

        <div class="detalle-producto-card">
            <div class="detalle-producto-img">
                @if ($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="producto-img-detalle">
                @else
                    <div class="no-image">Sin imagen</div>
                @endif
            </div>
            <div class="detalle-producto-info">
                <h1>{{ $producto->nombre }}</h1>
                <div class="detalle-producto-precio">
                    <strong>Precio:</strong> S/. {{ number_format($producto->precio, 2) }}
                </div>
                <div class="detalle-producto-categoria">
                    <strong>Categoría:</strong>
                    <a href="{{ route('catalogo.categoria', $categoriaObj->slug) }}">
                        {{ $categoriaObj->nombre }}
                    </a>
                </div>
                <div class="detalle-producto-descripcion">
                    <strong>Descripción:</strong>
                    <p>{{ $producto->descripcion ?: 'Sin descripción' }}</p>
                </div>
                <div>
                    <strong>Stock disponible:</strong> {{ $producto->stock }}
                </div>

                <!-- Mostrar calificación promedio -->
                <div class="producto-calificacion">
                    <strong>Calificación:</strong>
                    @php
                        $promedio = $producto->promedioCalificaciones();
                        $calificacionRedondeada = round($promedio * 2) / 2; // Permite medias estrellas
                    @endphp

                    <div class="estrellas">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $calificacionRedondeada)
                                <i class="fas fa-star"></i>
                            @elseif($i - 0.5 <= $calificacionRedondeada)
                                <i class="fas fa-star-half-alt"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                        <span>({{ $producto->contarValoraciones() }} valoraciones)</span>
                    </div>
                </div>

                <div class="producto-actions">
                    <button class="add-to-cart-catalogo" data-product-id="{{ $producto->id }}">Agregar al Carrito</button>
                </div>
            </div>
        </div>

        <!-- Sección de valoraciones -->
        <div class="valoraciones-section">
            <h3>Valoraciones del producto</h3>

            @auth
                <!-- Formulario para valorar/editar -->
                @php
                    $miValoracion = $producto
                        ->valoraciones()
                        ->where('user_id', auth()->id())
                        ->first();
                @endphp

                <div class="valorar-producto">
                    <h4>{{ $miValoracion ? 'Editar tu valoración' : 'Deja tu valoración' }}</h4>

                    <form
                        action="{{ $miValoracion ? route('valoraciones.update', $miValoracion) : route('productos.valorar', $producto) }}"
                        method="POST">
                        @csrf
                        @if ($miValoracion)
                            @method('PUT')
                        @endif

                        <div class="form-group">
                            <label>Calificación:</label>
                            <div class="estrellas-valoracion">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="far fa-star" data-rating="{{ $i }}"></i>
                                @endfor
                                <input type="hidden" name="calificacion" id="calificacion"
                                    value="{{ $miValoracion ? $miValoracion->calificacion : 0 }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="comentario">Comentario (opcional):</label>
                            <textarea name="comentario" id="comentario" rows="3" class="form-control" maxlength="500">{{ $miValoracion ? $miValoracion->comentario : '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                {{ $miValoracion ? 'Actualizar valoración' : 'Enviar valoración' }}
                            </button>

                            @if ($miValoracion)
                                <button type="button" class="btn btn-danger"
                                    onclick="confirmarEliminacion({{ $miValoracion->id }})">
                                    Eliminar valoración
                                </button>
                            @endif
                        </div>
                    </form>

                    <form id="form-eliminar-{{ $miValoracion ? $miValoracion->id : 0 }}"
                        action="{{ $miValoracion ? route('valoraciones.destroy', $miValoracion) : '' }}" method="POST"
                        style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @else
                <div class="alert alert-warning">
                    <a href="{{ route('login') }}">Inicia sesión</a> para dejar tu valoración.
                </div>
            @endauth

            <!-- Lista de valoraciones -->
            <div class="lista-valoraciones">
                @forelse($producto->valoraciones()->with('usuario')->latest()->get() as $valoracion)
                    <div class="valoracion-item">
                        <div class="valoracion-header">
                            <strong>{{ $valoracion->usuario->name }}</strong>
                            <div class="valoracion-estrellas">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $valoracion->calificacion)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                            <span class="valoracion-fecha">{{ $valoracion->fecha->format('d/m/Y H:i') }}</span>
                        </div>
                        @if ($valoracion->comentario)
                            <div class="valoracion-comentario">
                                <p>{{ $valoracion->comentario }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="alert alert-info">
                        Este producto aún no tiene valoraciones.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.add-to-cart-catalogo').forEach(btn => {
                btn.addEventListener('click', function() {
                    window.addToCart(this.dataset.productId);
                });
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            // Sistema de valoración por estrellas
            const estrellas = document.querySelectorAll('.estrellas-valoracion i');
            const inputCalificacion = document.getElementById('calificacion');

            // Inicializar estrellas si hay valoración existente
            if (inputCalificacion.value > 0) {
                resaltarEstrellas(inputCalificacion.value);
            }

            // Eventos para las estrellas
            estrellas.forEach(estrella => {
                estrella.addEventListener('click', function() {
                    const rating = this.getAttribute('data-rating');
                    inputCalificacion.value = rating;
                    resaltarEstrellas(rating);
                });

                estrella.addEventListener('mouseover', function() {
                    const rating = this.getAttribute('data-rating');
                    resaltarEstrellas(rating, true);
                });

                estrella.addEventListener('mouseout', function() {
                    resaltarEstrellas(inputCalificacion.value);
                });
            });

            function resaltarEstrellas(rating, isHover = false) {
                estrellas.forEach(estrella => {
                    const starRating = estrella.getAttribute('data-rating');
                    if (starRating <= rating) {
                        estrella.classList.remove('far');
                        estrella.classList.add('fas');
                        if (isHover) {
                            estrella.classList.add('hover');
                        } else {
                            estrella.classList.remove('hover');
                        }
                    } else {
                        estrella.classList.remove('fas', 'hover');
                        estrella.classList.add('far');
                    }
                });
            }

            // Carrito (código anterior)
            document.querySelectorAll('.add-to-cart').forEach(btn => {
                btn.addEventListener('click', function() {
                    window.addToCart(this.dataset.productId);
                });
            });
        });

        function confirmarEliminacion(valoracionId) {
            if (confirm('¿Estás seguro de que quieres eliminar tu valoración?')) {
                document.getElementById(`form-eliminar-${valoracionId}`).submit();
            }
        }
    </script>
    @vite('resources/js/header.js')
@endpush
