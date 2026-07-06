const header = document.querySelector('.fixed-header');
const carrusel = document.querySelector('#promoCarrusel');
const sidebar = document.querySelector('#sidebar-categorias');

let lastScrollTop = window.scrollY;

window.addEventListener('scroll', function () {
    const currentScroll = window.scrollY;

    if (currentScroll > lastScrollTop) {
        // Oculta header, carrusel y categoerías
        header.style.transform = 'translateY(-35px)';
        carrusel.style.transform = 'translateY(-100%)';
        sidebar.style.transform = 'translateY(-65px)';
        header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.3)'; //Aplicar efecto de sombreado
    } else {
        // Muestra header, carrusel y categoerías
        header.style.transform = 'translateY(0)';
        carrusel.style.transform = 'translateY(0)';
        sidebar.style.transform = 'translateY(0)';
        header.style.boxShadow = 'none'; //No aplicar efecto de sombreado
    }
    lastScrollTop = currentScroll;
});
