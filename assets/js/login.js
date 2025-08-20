// Funcionalidad del login para Golvil

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const alertContainer = document.getElementById('alertContainer');

    // Función para mostrar alertas
    function showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        alertContainer.appendChild(alertDiv);
        
        // Auto-remover después de 5 segundos
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

    // Función para limpiar alertas
    function clearAlerts() {
        alertContainer.innerHTML = '';
    }

    // Validación del formulario
    function validateForm() {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value.trim();
        
        if (!username) {
            showAlert('Por favor, ingresa tu nombre de usuario.', 'warning');
            document.getElementById('username').focus();
            return false;
        }
        
        if (!password) {
            showAlert('Por favor, ingresa tu contraseña.', 'warning');
            document.getElementById('password').focus();
            return false;
        }
        
        if (password.length < 6) {
            showAlert('La contraseña debe tener al menos 6 caracteres.', 'warning');
            document.getElementById('password').focus();
            return false;
        }
        
        return true;
    }

    // Manejo del envío del formulario
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Limpiar alertas previas
        clearAlerts();
        
        // Validar formulario
        if (!validateForm()) {
            return;
        }
        
        // Obtener datos del formulario
        const formData = new FormData(loginForm);
        
        // Mostrar indicador de carga
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verificando...';
        submitBtn.disabled = true;
        
        // Enviar solicitud AJAX
        fetch('auth/login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('¡Inicio de sesión exitoso! Redirigiendo...', 'success');
                
                // Redirigir después de 1 segundo
                setTimeout(() => {
                    window.location.href = data.redirect || 'main.php';
                }, 1000);
            } else {
                showAlert(data.message || 'Error en el inicio de sesión. Verifica tus credenciales.', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error de conexión. Por favor, intenta nuevamente.', 'danger');
        })
        .finally(() => {
            // Restaurar botón
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    // Efectos visuales adicionales
    const inputs = document.querySelectorAll('.form-control');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('shadow-sm');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('shadow-sm');
        });
    });

    // Animación de entrada para el logo
    const logo = document.querySelector('img[src*="logo"]');
    if (logo) {
        logo.style.opacity = '0';
        logo.style.transform = 'scale(0.8)';
        
        setTimeout(() => {
            logo.style.transition = 'all 0.6s ease-out';
            logo.style.opacity = '1';
            logo.style.transform = 'scale(1)';
        }, 300);
    }
});
