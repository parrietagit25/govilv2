// Funcionalidad del módulo de Mantenimiento de Telas para Golvil

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTable
    initializeTelasTable();
    
    // Event listeners
    document.getElementById('telaForm').addEventListener('submit', handleTelaSubmit);
    document.getElementById('confirmDeleteBtn').addEventListener('click', handleTelaDelete);
    
    // Cargar telas
    loadTelas();
});

// Inicializar DataTable de telas
function initializeTelasTable() {
    $('#telasTable').DataTable({
        language: {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }
        },
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']],
        columnDefs: [
            { orderable: false, targets: -1 }, // Columna de acciones
            { width: '80px', targets: 0 },    // ID
            { width: '300px', targets: 1 },   // Descripción
            { width: '100px', targets: 2 },   // Estado
            { width: '150px', targets: 3 },   // Fecha
            { width: '150px', targets: -1 }   // Acciones
        ],
        columns: [
            { data: 'id' },
            { data: 'nombre' },
            { 
                data: 'status',
                render: function(data) {
                    if (data == 1) {
                        return '<span class="status-badge status-active">Activo</span>';
                    } else {
                        return '<span class="status-badge status-inactive">Inactivo</span>';
                    }
                }
            },
            { 
                data: 'fecha_registro',
                render: function(data) {
                    return formatDate(data);
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editTela(${row.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteTela(${row.id})" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
}

// Cargar telas desde el servidor
function loadTelas() {
    fetch('api/telas.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const table = $('#telasTable').DataTable();
                table.clear();
                table.rows.add(data.telas);
                table.draw();
            } else {
                showNotification('Error al cargar telas: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar telas', 'danger');
        });
}

// Abrir modal para nueva tela
function openTelaModal() {
    clearTelaForm();
    document.getElementById('telaModalLabel').textContent = 'Nueva Tela';
    $('#telaModal').modal('show');
}

// Abrir modal para editar tela
function editTela(telaId) {
    fetch(`api/telas.php?id=${telaId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tela = data.tela;
                fillTelaForm(tela);
                document.getElementById('telaModalLabel').textContent = 'Editar Tela';
                $('#telaModal').modal('show');
            } else {
                showNotification('Error al cargar tela: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar tela', 'danger');
        });
}

// Llenar formulario con datos de la tela
function fillTelaForm(tela) {
    document.getElementById('telaId').value = tela.id;
    document.getElementById('nombre').value = tela.nombre;
    document.getElementById('status').value = tela.status;
}

// Limpiar formulario de tela
function clearTelaForm() {
    document.getElementById('telaForm').reset();
    document.getElementById('telaId').value = '';
    
    // Limpiar validaciones previas
    document.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
}

// Manejar envío del formulario de tela
function handleTelaSubmit(e) {
    e.preventDefault();
    
    if (!validateTelaForm()) {
        return;
    }
    
    const formData = new FormData(e.target);
    const telaId = formData.get('tela_id');
    const url = telaId ? `api/telas.php?id=${telaId}` : 'api/telas.php';
    const method = telaId ? 'PUT' : 'POST';
    
    // Convertir FormData a JSON
    const telaData = {};
    formData.forEach((value, key) => {
        if (value) telaData[key] = value;
    });
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(telaData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#telaModal').modal('hide');
            loadTelas(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al guardar tela', 'danger');
    });
}

// Validar formulario de tela
function validateTelaForm() {
    const form = document.getElementById('telaForm');
    let isValid = true;
    
    // Limpiar validaciones previas
    form.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
    
    // Validar campos requeridos
    const requiredFields = ['nombre', 'status'];
    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        }
    });
    
    return isValid;
}

// Eliminar tela
function deleteTela(telaId) {
    document.getElementById('confirmDeleteBtn').onclick = () => handleTelaDelete(telaId);
    $('#deleteModal').modal('show');
}

// Manejar eliminación de tela
function handleTelaDelete(telaId) {
    fetch(`api/telas.php?id=${telaId}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#deleteModal').modal('hide');
            loadTelas(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al eliminar tela', 'danger');
    });
}

// Formatear fecha
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Mostrar notificación
function showNotification(message, type = 'info') {
    if (window.GolvilDashboard && window.GolvilDashboard.showNotification) {
        window.GolvilDashboard.showNotification(message, type);
    } else {
        // Fallback si no está disponible el dashboard
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
        
        notification.querySelector('.btn-close').addEventListener('click', () => {
            notification.remove();
        });
    }
}
