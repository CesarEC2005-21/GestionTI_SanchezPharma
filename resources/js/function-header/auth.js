document.addEventListener('DOMContentLoaded', function() {
    // Elementos del DOM - CORREGIDOS LOS IDs
    const loginBtn = document.getElementById('btnLogin'); // Cambiado de loginBtn a btnLogin
    const registerBtn = document.getElementById('btnRegister'); // Cambiado de registerBtn a btnRegister
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');
    const closeButtons = document.querySelectorAll('.close-modal');

    // Mostrar modal de login
    if(loginBtn) {
        loginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            loginModal.style.display = 'block';
        });
    }

    // Mostrar modal de registro
    if(registerBtn) {
        registerBtn.addEventListener('click', function(e) {
            e.preventDefault();
            registerModal.style.display = 'block';
        });
    }

    // Cambiar entre modales
    if(showRegister) {
        showRegister.addEventListener('click', function(e) {
            e.preventDefault();
            loginModal.style.display = 'none';
            registerModal.style.display = 'block';
        });
    }
    
    if(showLogin) {
        showLogin.addEventListener('click', function(e) {
            e.preventDefault();
            registerModal.style.display = 'none';
            loginModal.style.display = 'block';
        });
    }

    // Cerrar modales
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            loginModal.style.display = 'none';
            registerModal.style.display = 'none';
        });
    });

    // Cerrar al hacer clic fuera del modal
    window.addEventListener('click', function(event) {
        if (event.target === loginModal) {
            loginModal.style.display = 'none';
        }
        if (event.target === registerModal) {
            registerModal.style.display = 'none';
        }
    });

    // Mostrar mensajes de error/éxito
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('error')) {
        const errorMessage = document.createElement('div');
        errorMessage.className = 'auth-message error';
        errorMessage.textContent = urlParams.get('error');
        
        // Mostrar en el modal correspondiente
        const formType = urlParams.get('form');
        if (formType === 'login') {
            document.querySelector('#loginModal .modal-content').prepend(errorMessage);
            loginModal.style.display = 'block';
        } else if (formType === 'register') {
            document.querySelector('#registerModal .modal-content').prepend(errorMessage);
            registerModal.style.display = 'block';
        }
        
        setTimeout(() => errorMessage.remove(), 5000);
    }

    if (urlParams.has('success')) {
        const successMessage = document.createElement('div');
        successMessage.className = 'auth-message success';
        successMessage.textContent = urlParams.get('success');
        document.body.prepend(successMessage);
        
        setTimeout(() => successMessage.remove(), 5000);
    }
});