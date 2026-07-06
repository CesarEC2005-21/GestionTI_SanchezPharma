export function initProductSearch() {
    const input = document.getElementById('productSearch');
    const resultsDiv = document.getElementById('searchResults');
    const navIcons = document.querySelector('.nav-icons');
    
    if (!input || !resultsDiv || !navIcons) {
        console.error('Elementos necesarios para la búsqueda no encontrados');
        return;
    }

    const isAuthenticated = navIcons.dataset.isAuthenticated === 'true';
    const searchUrl = navIcons.dataset.productsSearchUrl;
    const baseUrl = window.location.origin + '/sanchez-pharma/public';

    console.log('Search URL:', searchUrl); // Para depuración
    console.log('Authenticated:', isAuthenticated); // Para depuración

    let timeout = null;

    input.addEventListener('input', function() {
        clearTimeout(timeout);
        const value = this.value.trim();
        
        if (value.length === 0) {
            resultsDiv.innerHTML = '';
            resultsDiv.style.display = 'none';
            return;
        }
        
        timeout = setTimeout(async function() {
            try {
                console.log('Buscando:', value); // Para depuración
                const response = await fetch(`${searchUrl}?q=${encodeURIComponent(value)}`);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const products = await response.json();
                console.log('Productos encontrados:', products); // Para depuración
                
                let html = '';
                if (products.length > 0) {
                    products.forEach(prod => {
                        html += `
                            <div class="search-result-item">
                                <img src="${prod.imagen}" alt="${prod.nombre}" class="result-image">
                                <div class="result-info">
                                    <span>${prod.nombre}<small> - S/.${prod.precio}</small></span>
                                    <a href="${baseUrl}/catalogo/${prod.categoria.slug}/${prod.slug}" class="btn-view">Ver más</a>
                                    ${isAuthenticated ? 
                                        `<button class="add-to-cart" data-product-id="${prod.id}">Añadir</button>` : 
                                        ''}
                                </div>
                            </div>
                        `;
                    });
                    resultsDiv.style.display = 'block';
                } else {
                    html = '<div class="search-no-results">No se encontraron productos.</div>';
                    resultsDiv.style.display = 'block';
                }
                resultsDiv.innerHTML = html;

                if(isAuthenticated) {
                    resultsDiv.querySelectorAll('.add-to-cart').forEach(btn => {
                        btn.addEventListener('click', function(e) {
                            e.preventDefault();
                            if (typeof window.addToCart === 'function') {
                                window.addToCart(this.dataset.productId);
                                resultsDiv.style.display = 'none';
                            }
                        });
                    });
                }
            } catch (error) {
                console.error('Error en la búsqueda:', error);
                resultsDiv.innerHTML = '<div class="search-no-results">Error al buscar productos</div>';
                resultsDiv.style.display = 'block';
            }
        }, 300);
    });

    // Cerrar resultados al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!input.contains(e.target)) {
            resultsDiv.style.display = 'none';
        }
    });

    // Mostrar resultados al hacer focus si hay texto
    input.addEventListener('focus', function() {
        if (this.value.trim().length > 0 && resultsDiv.innerHTML.trim().length > 0) {
            resultsDiv.style.display = 'block';
        }
    });
}