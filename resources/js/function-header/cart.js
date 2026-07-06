document.addEventListener('DOMContentLoaded', function () {
    const navIcons = document.querySelector('.nav-icons');
    // Lee las URLs desde los data-attributes generados por Blade
    const urlAdd = navIcons.dataset.urlAdd;
    const urlContent = navIcons.dataset.urlContent;
    const urlUpdate = navIcons.dataset.urlUpdate;
    const urlRemove = navIcons.dataset.urlRemove;
    const urlCheckout = navIcons.dataset.urlCheckout;

    // Modal elements
    const btnCart = document.getElementById('btnCart');
    const cartModal = document.getElementById('cartModal');
    const cartItemsContainer = document.getElementById('cartItems');
    const cartCount = document.getElementById('cartCount');
    const cartSubtotal = document.getElementById('cartSubtotal');
    const cartIgv = document.getElementById('cartIgv');
    const cartTotal = document.getElementById('cartTotal');
    const btnCheckout = document.getElementById('btnCheckout');
    const addToCartButtons = document.querySelectorAll('.add-to-cart');

    // ---- MODAL FUNCIONALIDAD ----
    if (btnCart && cartModal) {
        btnCart.addEventListener('click', function (e) {
            e.stopPropagation();
            cartModal.style.display = cartModal.style.display === 'block' ? 'none' : 'block';
            if (cartModal.style.display === 'block') {
                loadCart();
            }
        });

        document.addEventListener('click', function () {
            cartModal.style.display = 'none';
        });

        cartModal.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // ---- FUNCIONES COMPARTIDAS ----

    // Añadir producto (se puede llamar desde cualquier botón)
    function addToCart(productId) {
        fetch(`${urlAdd}/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(data.cartCount);
                    if (cartModal && cartModal.style.display === 'block') {
                        loadCart();
                    }
                    // reloadCartMainList();
                    showToast('Producto agregado al carrito');
                } else {
                    alert(data.message || 'Error al agregar al carrito');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
    window.addToCart = addToCart;

    // Actualizar cantidad (para modal)
    function updateCartItem(itemId, action) {
        const loader = document.getElementById('cartMainListLoader');
        if (loader) loader.style.display = 'block';

        fetch(`${urlUpdate}/${itemId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ action: action })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // loader sigue visible mientras recarga
                    Promise.resolve().then(() => {
                        // 1) Recarga el modal (si está abierto)
                        if (cartModal && cartModal.style.display === 'block') {
                            loadCart();
                        }
                        // 2) Recarga el listado principal
                        reloadCartMainList();
                        showToast('Cantidad actualizada en el carrito');
                        // 3) Actualiza el contador
                        fetch(urlContent)
                            .then(r => r.json())
                            .then(d => updateCartCount(d.cartCount));
                    });
                } else {
                    if (loader) loader.style.display = 'none';
                    alert(data.message || 'Error al actualizar el carrito');
                }
            })
            .catch(error => {
                if (loader) loader.style.display = 'none';
                console.error('Error:', error);
            });
    }
    window.updateCartItem = updateCartItem;

    // Eliminar (para modal)
    function removeCartItem(itemId) {
        const loader = document.getElementById('cartMainListLoader');
        if (loader) loader.style.display = 'block';

        fetch(`${urlRemove}/${itemId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    if (loader) loader.style.display = 'none';
                    alert(data.message || 'Error al eliminar del carrito');
                }
            })
            .catch(error => {
                if (loader) loader.style.display = 'none';
                console.error('Error:', error);
            });
    }
    window.removeCartItem = removeCartItem;

    // Modal: renderiza items y listeners
    function renderCartItems(items) {
        if (!cartItemsContainer) return;
        cartItemsContainer.innerHTML = '';

        items.forEach(item => {
            const itemElement = document.createElement('div');
            itemElement.className = 'cart-item';
            itemElement.innerHTML = `
                <img src="${item.image}" alt="${item.name}" class="cart-item-img">
                <div class="cart-item-info">
                    <div class="cart-item-title">${item.name}</div>
                    <div class="cart-item-price">S/. ${(Number(item.price)).toFixed(2)}</div>
                    <div class="cart-item-actions">
                        <div class="cart-item-quantity">
                            <button class="decrease-quantity" data-item-id="${item.id}">-</button>
                            <span>${item.quantity}</span>
                            <button class="increase-quantity" data-item-id="${item.id}">+</button>
                        </div>
                        <button class="cart-item-remove" data-item-id="${item.id}">Eliminar</button>
                    </div>
                </div>
            `;

            cartItemsContainer.appendChild(itemElement);
        });

        // Listeners en el modal
        if (cartItemsContainer) addCartListeners(cartItemsContainer);
    }

    // Modal: listeners para aumentar/disminuir/eliminar
    function addCartListeners(parent) {
        parent.querySelectorAll('.decrease-quantity').forEach(button => {
            button.addEventListener('click', function () {
                updateCartItem(this.getAttribute('data-item-id'), 'decrease');
            });
        });
        parent.querySelectorAll('.increase-quantity').forEach(button => {
            button.addEventListener('click', function () {
                updateCartItem(this.getAttribute('data-item-id'), 'increase');
            });
        });
        parent.querySelectorAll('.cart-item-remove').forEach(button => {
            button.addEventListener('click', function () {
                removeCartItem(this.getAttribute('data-item-id'));
            });
        });
    }

    // Modal: carga datos AJAX
    function loadCart() {
        fetch(urlContent)
            .then(response => response.json())
            .then(data => {
                if (data.items && data.items.length > 0) {
                    renderCartItems(data.items);
                    updateCartTotals(data.subtotal, data.igv, data.total);

                    // Habilitar botón de pago solo si el usuario está autenticado
                    if (btnCheckout) {
                        btnCheckout.disabled = !data.isAuthenticated;
                        btnCheckout.title = data.isAuthenticated ? '' : 'Debes iniciar sesión para proceder al pago';
                        btnCheckout.onclick = () => {
                            if (data.isAuthenticated) {
                                window.location.href = urlCheckout;
                            }
                        }
                    }
                } else if (cartItemsContainer) {
                    cartItemsContainer.innerHTML = '<div class="empty-cart">Tu carrito está vacío</div>';
                    updateCartTotals(0, 0, 0);
                    if (btnCheckout) btnCheckout.disabled = true;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

    // ---- PARA LA PÁGINA PRINCIPAL DEL CARRITO ----

    // Recarga el partial y vuelve a asignar listeners
    function reloadCartMainList() {
        const cartMainList = document.getElementById('cartMainList');
        const loader = document.getElementById('cartMainListLoader');
        if (!cartMainList) return;

        // Mostrar loader
        if (loader) loader.style.display = 'block';
        cartMainList.style.opacity = '0.4';

        setTimeout(() => {
            fetch(cartMainList.dataset.urlPartial)
                .then(res => res.text())
                .then(html => {
                    cartMainList.innerHTML = html;
                    cartMainList.style.opacity = '1';
                    if (loader) loader.style.display = 'none';
                    addMainListListeners(); // Reasignar eventos después de renderizar
                })
                .catch(() => {
                    cartMainList.style.opacity = '1';
                    if (loader) loader.style.display = 'none';
                });
        }, 1000); // ⏱ Espera de 1 segundos para mostrar el loader
    }

    // Listeners de la página principal
    function addMainListListeners() {
        // Aumentar
        document.querySelectorAll('.increase-quantity').forEach(btn => {
            btn.addEventListener('click', function () {
                updateCartItem(this.dataset.itemId, 'increase');
            });
        });
        // Disminuir
        document.querySelectorAll('.decrease-quantity').forEach(btn => {
            btn.addEventListener('click', function () {
                updateCartItem(this.dataset.itemId, 'decrease');
            });
        });
        // Eliminar
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', function () {
                removeCartItem(this.dataset.itemId);
            });
        });
    }

    // Al cargar la página principal, asigna los listeners
    addMainListListeners();

    // ---- FUNCIONES DE INTERFAZ ----

    function updateCartTotals(subtotal, igv, total) {
        const sub = Number(subtotal) || 0;
        const tax = Number(igv) || 0;
        const tot = Number(total) || 0;
        if (cartSubtotal) cartSubtotal.textContent = `S/. ${sub.toFixed(2)}`;
        if (cartIgv) cartIgv.textContent = `S/. ${tax.toFixed(2)}`;
        if (cartTotal) cartTotal.textContent = `S/. ${tot.toFixed(2)}`;
    }

    function updateCartCount(count) {
        if (cartCount) cartCount.textContent = count;
    }

    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
});

// Estilos para las notificaciones toast
const toastStyles = document.createElement('style');
toastStyles.textContent = `
.toast-notification {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 12px 24px;
    border-radius: 4px;
    z-index: 9000;
    opacity: 0;
    transition: opacity 0.3s;
}
.toast-notification.show {
    opacity: 1;
}
`;
document.head.appendChild(toastStyles);
