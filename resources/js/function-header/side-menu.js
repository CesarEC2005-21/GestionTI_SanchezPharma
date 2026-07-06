const menuToggle = document.getElementById('abrirMenu');
const menuLateral = document.getElementById('menu-lateral');
const cerrarMenuBtn = document.getElementById('cerrarMenu');
const toggleCategorias = document.getElementById('toggleCategorias');
const submenuCategorias = document.getElementById('submenuCategorias');

// Evento para mostrar u ocultar el menú lateral
menuToggle.addEventListener('click', () => {
  if (menuLateral.style.left === '0px') {
        menuLateral.style.left = '-250px';
  } else {
    menuLateral.style.left = '0';
  }
});

// Evento global para detectar clics fuera del menú lateral
document.addEventListener('click', function (event) {
  if (!menuLateral.contains(event.target) && !menuToggle.contains(event.target)) {
    menuLateral.style.left = '-250px';
  }
});

// Evento para cerrar el menú cuando se hace clic en la "X"
cerrarMenuBtn.addEventListener('click', () => {
  document.getElementById('menu-lateral').style.left = '-250px';
});

// Evento para mostrar/ocultar el submenú de categorías al hacer clic en "Categorías"
toggleCategorias.addEventListener('click', (e) => {
  e.preventDefault(); // Previene la recarga si es un enlace
  submenuCategorias.style.display = submenuCategorias.style.display === 'block' ? 'none' : 'block';
});

