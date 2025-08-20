// Dashboard de Golvil - Funcionalidades JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTables si existe
    if (typeof $.fn.DataTable !== 'undefined') {
        initializeDataTables();
    }
    
    // Agregar efectos de hover a las tarjetas
    addCardHoverEffects();
    
    // Agregar contadores animados
    addAnimatedCounters();
});

// Inicializar DataTables
function initializeDataTables() {
    if ($('#activityTable').length) {
        $('#activityTable').DataTable({
            language: {
                "sProcessing":     "Procesando...",
                "sLengthMenu":     "Mostrar _MENU_ registros",
                "sZeroRecords":    "No se encontraron resultados",
                "sEmptyTable":     "Ningún dato disponible en esta tabla",
                "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                "sSearch":         "Buscar:",
                "sUrl":            "",
                "sInfoThousands":  ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst":    "Primero",
                    "sLast":     "Último",
                    "sNext":     "Siguiente",
                    "sPrevious": "Anterior"
                }
            },
            responsive: true,
            pageLength: 10,
            order: [[3, 'desc']], // Ordenar por fecha descendente
            columnDefs: [
                { orderable: false, targets: [1, 2] } // IP y Acción no ordenables
            ]
        });
    }
}

// Agregar efectos de hover a las tarjetas
function addCardHoverEffects() {
    const cards = document.querySelectorAll('.card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

// Agregar contadores animados
function addAnimatedCounters() {
    const counters = document.querySelectorAll('.h5.mb-0.font-weight-bold.text-gray-800');
    
    counters.forEach(counter => {
        const target = parseInt(counter.textContent);
        if (!isNaN(target) && target > 0) {
            animateCounter(counter, 0, target, 1000);
        }
    });
}

// Función para animar contadores
function animateCounter(element, start, end, duration) {
    const startTime = performance.now();
    
    function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        const current = Math.floor(start + (end - start) * progress);
        element.textContent = current;
        
        if (progress < 1) {
            requestAnimationFrame(updateCounter);
        }
    }
    
    requestAnimationFrame(updateCounter);
}

// Función para mostrar notificaciones
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remover después de 5 segundos
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
    
    // Remover al hacer clic en cerrar
    notification.querySelector('.btn-close').addEventListener('click', () => {
        notification.remove();
    });
}

// Función para actualizar estadísticas en tiempo real (opcional)
function refreshStats() {
    // Aquí se podría implementar una actualización AJAX de las estadísticas
    console.log('Actualizando estadísticas...');
}

// Exportar funciones para uso global
window.GolvilDashboard = {
    showNotification,
    refreshStats
};
