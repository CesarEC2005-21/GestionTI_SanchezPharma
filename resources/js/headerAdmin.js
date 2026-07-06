// Actualizar la hora local
function updateTime() {
    const now = new Date();
    const timeDisplay = document.getElementById('time-display');
    timeDisplay.textContent = now.toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
}

// Control del menú lateral
document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const sidebarMenu = document.getElementById('sidebarMenu');
    const miniSidebar = document.getElementById('miniSidebar');
    const mainContent = document.querySelector('.main-content');
    let menuOpen = false;

    // Control del menú lateral
    menuToggle.addEventListener('click', function () {
        menuOpen = !menuOpen;

        if (menuOpen) {
            // Abrir menú lateral y ocultar mini-sidebar
            sidebarMenu.style.transform = 'translateX(0)';
            miniSidebar.classList.add('hidden');
            mainContent.classList.add('expanded');
        } else {
            // Cerrar menú lateral y mostrar mini-sidebar
            sidebarMenu.style.transform = 'translateX(-100%)';
            miniSidebar.classList.remove('hidden');
            mainContent.classList.remove('expanded');
        }
    });

    // Actualizar cada segundo
    updateTime();
    setInterval(updateTime, 1000);
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.nav-item.dropdown .dropdown-toggle').forEach(function (toggle) {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            // Cierra otros abiertos si quieres solo uno a la vez:
            document.querySelectorAll('.nav-item.dropdown').forEach(function (item) {
                if (item !== toggle.parentElement) item.classList.remove('open');
            });
            // Abre o cierra el menú actual
            toggle.parentElement.classList.toggle('open');
        });
    });
});

// Notificaciones
document.addEventListener('DOMContentLoaded', function () {
    const notificationBell = document.querySelector('.notification-bell');

    if (notificationBell) {
        notificationBell.addEventListener('click', function (e) {
            e.stopPropagation();

            // Marcar notificaciones como leídas (hacer una petición AJAX)
            if (document.querySelector('.notification-count')) {
                fetch("{{ route('markNotificationsAsRead') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const countElement = document.querySelector('.notification-count');
                            if (countElement) {
                                countElement.remove();
                            }
                        }
                    });
            }
        });
    }

    // Cerrar notificaciones al hacer clic fuera
    document.addEventListener('click', function () {
        const dropdowns = document.querySelectorAll('.notification-dropdown');
        dropdowns.forEach(dropdown => {
            dropdown.style.display = 'none';
        });
    });
});