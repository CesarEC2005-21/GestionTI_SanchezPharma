<header>
    <div class="header-top">
        <!-- -------DIV - Carrusel------- -->
        <!-- ---------------------------- -->
        <div id="promoCarrusel" class="carrusel">
            <div class="carrusel-promo-inner" id="carruselPromoInner">
                @foreach(['Banner1.png', 'Banner2.png', 'Banner3.png'] as $banner)
                    <div class="carrusel-itemPromo">
                        <img src="{{ asset('images/carrusel/' . $banner) }}" alt="Promoción">
                    </div>
                @endforeach
            </div>
            <button class="carrusel-btnPromo prev" id="btnPrev">‹</button>
            <button class="carrusel-btnPromo next" id="btnNext">›</button>
        </div>

        <!-- --------DIV - Header-------- -->
        <!-- ---------------------------- -->
        <div class="fixed-header">
            <div class="left-header">
                <button id="abrirMenu">☰</button>
                <img src="{{ asset('images/logo_pharma.jpg') }}" alt="SANCHEZ PHARMA" height="40">
                <h3>SANCHEZ PHARMA</h3>
            </div>

            <div class="search-bar">
                <input type="text" id="productSearch" placeholder="Buscar medicamentos, productos..."
                    autocomplete="off">
                <label id="buttonSearch">🔍</label>
                <div class="search-results" id="searchResults"></div>
            </div>

            <div class="nav-icons" data-url-add="{{ url('cart/add') }}" data-url-content="{{ url('cart/content') }}"
                data-url-update="{{ url('cart/update') }}" data-url-remove="{{ url('cart/remove') }}"
                data-url-checkout="{{ route('mycart') }}"
                data-is-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
                data-products-search-url="{{ route('products.search') }}">

                <div class="nav-user-actions"> <!-- 🔄 Grupo que se ocultará en móvil -->
                    <button id="enlaces"><a href="{{ route('contacto') }}"><i class="fas fa-question-circle"></i>
                            <p>Contacto</p>
                        </a></button>
                    @guest
                        <button id="enlaces"><a href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket">
                                    <p>Iniciar Sesión</p>
                                </i></a></button>
                        <button id="enlaces"><a href="{{ route('register') }}"><i class="fa-solid fa-user-plus">
                                    <p>Registrarse</p>
                                </i></a></button>
                    @endguest
                    @auth
                        @if (auth()->user()->isCliente())
                            <button id="enlaces"><a href="{{ route('profile') }}"><i class="fas fa-user-plus">
                                        <p>Mi perfil</p>
                                    </i></a></button>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" id="enlaces"><a href=""><i
                                            class="fa-solid fa-right-from-bracket">
                                            <p>Cerrar sesión</p>
                                        </i></a></button>
                            </form>
                        @endif
                    @endauth
                </div>

                <button id="btnCart" class="carrito"><i class="fa-solid fa-cart-plus"></i><span class="cart-count"
                        id="cartCount">0</span></button>
                <div class="cart-modal" id="cartModal">
                    <div class="cart-content">
                        <h3>Tu Carrito de Compras</h3>
                        <div class="cart-items" id="cartItems">
                            <!-- Los items del carrito se cargarán aquí dinámicamente -->
                            <div class="empty-cart">Tu carrito está vacío</div>
                        </div>
                        <div class="cart-summary">
                            <div class="cart-totals">
                                <div class="subtotal">
                                    <span>Subtotal:</span>
                                    <span id="cartSubtotal">S/. 0.00</span>
                                </div>
                                <div class="igv">
                                    <span>IGV (18%):</span>
                                    <span id="cartIgv">S/. 0.00</span>
                                </div>
                                <div class="total">
                                    <span>Total:</span>
                                    <span id="cartTotal">S/. 0.00</span>
                                </div>
                            </div>
                            <button id="btnCheckout" class="btn-checkout" disabled>Proceder al Pago</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ------DIV - Categorías------ -->
        <!-- ---------------------------- -->
        <div id="sidebar-categorias">
            <div class="carrusel-categorias">
                @foreach ($categorias as $cat)
                    <a href="{{ route('catalogo.categoria', $cat->slug) }}" class="categoria-link">
                        {{ $cat->nombre }}
                    </a>
                @endforeach
                @foreach ($categorias as $cat)
                    <a href="{{ route('catalogo.categoria', $cat->slug) }}" class="categoria-link">
                        {{ $cat->nombre }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- ---Menú lateral izquierdo--- -->
        <!-- ---------------------------- -->
        <div id="menu-lateral">
            <button id="cerrarMenu">X</button>
            <ul>
                <li><a href="{{ route('home') }}">Inicio</a></li>
                <li><a href="{{ route('homeClient') }}">Mi Home</a></li>
                <li><a href="{{ route('catalogo') }}">Catálogo</a></li>
                <li>
                    <a href="#" id="toggleCategorias">Categorías</a>
                    <ul class="submenu" id="submenuCategorias">
                        @foreach ($categorias as $cat)
                            <a href="{{ route('catalogo.categoria', $cat->slug) }}" class="categoria-link">
                                {{ $cat->nombre }}
                            </a>
                        @endforeach
                    </ul>
                </li>

                <li><a href="{{ route('nosotros') }}">Nosotros</a></li>
                <li><a href="{{ route('contacto') }}">Contacto</a></li>
                <li><a href="{{ route('sedes') }}">Sedes</a></li>

                @auth
                    @if (auth()->user()->isCliente())
                        <li><a href="{{ route('client.orders') }}">Mis Pedidos</a></li>
                        <li><a href="{{ route('profile') }}">Mi Perfil</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="logout-btn">
                                    Cerrar sesión
                                </button>
                            </form>
                        </li>
                    @endif
                @endauth

                <!-- Solo visible en móviles -->
                @guest
                    <li class="menu-mobile-only"><a href="{{ route('login') }}"><i
                                class="fa-solid fa-right-to-bracket"></i> Iniciar sesión</a></li>
                    <li class="menu-mobile-only"><a href="{{ route('register') }}"><i class="fa-solid fa-user-plus"></i>
                            Registrarse</a></li>
                @endguest
            </ul>
        </div>
    </div>
</header>
