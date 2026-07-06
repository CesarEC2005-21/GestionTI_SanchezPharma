@extends('templates.app')

@section('title', 'Catálogo')

@push('styles')
    @vite('resources/css/pages/style-catalogo.css')
    @vite('resources/css/layouts/header.css')
    @vite('resources/css/layouts/footer.css')
@endpush

@section('content')
    <div class="catalogo-page">
        <h1>Catálogo de Productos</h1>

        {{-- Filtro por Categoría --}}
        <div class="categorias-lista">
            <strong>Categorías:</strong>
            @foreach ($categorias as $cat)
                <a href="{{ route('catalogo.categoria', $cat->slug) }}" class="categoria-enlace">
                    {{ $cat->nombre }}
                </a>
            @endforeach
            <a href="{{ route('catalogo') }}" class="categoria-enlace">Ver Todos</a>
        </div>

        <div class="productos-grid">
            @forelse($productos as $producto)
                <div class="producto-card">
                    <a
                        href="{{ route('detalleProducto', [
                            'categoria' => $producto->categoria->slug,
                            'slug' => $producto->slug,
                        ]) }}">
                        @if ($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}"
                                class="producto-img">
                        @else
                            <div class="producto-img-placeholder">Sin imagen</div>
                        @endif
                    </a>
                    <div class="producto-info">
                        <h2>{{ $producto->nombre }}</h2>
                        <div class="producto-categoria">
                            <a href="{{ route('catalogo.categoria', $producto->categoria->slug) }}">
                                {{ $producto->categoria->nombre }}
                            </a>
                        </div>

                        <!-- Mostrar calificación promedio -->
                        <div class="producto-calificacion">
                            @php
                                $promedio = $producto->promedioCalificaciones();
                                $calificacionRedondeada = round($promedio * 2) / 2; // Permite medias estrellas
                            @endphp

                            <div class="estrellas-promedio">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $calificacionRedondeada)
                                        <i class="fas fa-star"></i>
                                    @elseif($i - 0.5 <= $calificacionRedondeada)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                                <span>({{ $producto->contarValoraciones() }})</span>
                            </div>
                        </div>

                        <div class="producto-precio">
                            S/. {{ number_format($producto->precio, 2) }}
                        </div>
                        <div class="producto-actions">
                            <a href="{{ route('detalleProducto', [
                                'categoria' => $producto->categoria->slug,
                                'slug' => $producto->slug,
                            ]) }}"
                                class="btn btn-primary">
                                Ver más
                            </a>
                            <button class="add-to-cart-catalogo" data-product-id="{{ $producto->id }}">Agregar al
                                Carrito</button>
                        </div>
                    </div>
                </div>
            @empty
                <p>No hay productos en el catálogo.</p>
            @endforelse
        </div>

        {{-- Paginación --}}
        @if ($productos->hasPages())
            <nav class="custom-pagination">
                <ul>
                    {{-- Botón anterior --}}
                    @if ($productos->onFirstPage())
                        <li class="disabled"><span>&laquo; Anterior</span></li>
                    @else
                        <li><a href="{{ $productos->previousPageUrl() }}">&laquo; Anterior</a></li>
                    @endif

                    {{-- Números de página --}}
                    @foreach ($productos->getUrlRange(1, $productos->lastPage()) as $page => $url)
                        @if ($page == $productos->currentPage())
                            <li class="active"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Botón siguiente --}}
                    @if ($productos->hasMorePages())
                        <li><a href="{{ $productos->nextPageUrl() }}">Siguiente &raquo;</a></li>
                    @else
                        <li class="disabled"><span>Siguiente &raquo;</span></li>
                    @endif
                </ul>
            </nav>
        @endif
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
    </script>
    @vite('resources/js/header.js')
@endpush
