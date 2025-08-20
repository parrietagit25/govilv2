// Funcionalidad del módulo de Mantenimiento de Clientes para Golvil

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTable
    initializeClientesTable();
    
    // Event listeners
    document.getElementById('clienteForm').addEventListener('submit', handleClienteSubmit);
    document.getElementById('confirmDeleteBtn').addEventListener('click', handleClienteDelete);
    
    // Cargar clientes
    loadClientes();
});

// Inicializar DataTable de clientes
function initializeClientesTable() {
    $('#clientesTable').DataTable({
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
            { width: '200px', targets: 1 },   // Nombre
            { width: '150px', targets: 2 },   // Email
            { width: '120px', targets: 3 },   // Teléfono
            { width: '200px', targets: 4 },   // Dirección
            { width: '200px', targets: 5 },   // Descripción
            { width: '100px', targets: 6 },   // Estado
            { width: '150px', targets: 7 },   // Fecha
            { width: '150px', targets: -1 }   // Acciones
        ],
        columns: [
            { data: 'id' },
            { data: 'nombre' },
            { data: 'email' },
            { data: 'telefono' },
            { data: 'direccion' },
            { data: 'descripcion' },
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
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editCliente(${row.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCliente(${row.id})" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
}

// Cargar clientes desde el servidor
function loadClientes() {
    fetch('api/clientes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const table = $('#clientesTable').DataTable();
                table.clear();
                table.rows.add(data.clientes);
                table.draw();
            } else {
                showNotification('Error al cargar clientes: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar clientes', 'danger');
        });
}

// Abrir modal para nuevo cliente
function openClienteModal() {
    clearClienteForm();
    document.getElementById('clienteModalLabel').textContent = 'Nuevo Cliente';
    $('#clienteModal').modal('show');
}

// Abrir modal para editar cliente
function editCliente(clienteId) {
    fetch(`api/clientes.php?id=${clienteId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cliente = data.cliente;
                fillClienteForm(cliente);
                document.getElementById('clienteModalLabel').textContent = 'Editar Cliente';
                $('#clienteModal').modal('show');
            } else {
                showNotification('Error al cargar cliente: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar cliente', 'danger');
        });
}

// Llenar formulario con datos del cliente
function fillClienteForm(cliente) {
    document.getElementById('clienteId').value = cliente.id;
    document.getElementById('nombre').value = cliente.nombre;
    document.getElementById('email').value = cliente.email || '';
    document.getElementById('telefono').value = cliente.telefono || '';
    document.getElementById('direccion').value = cliente.direccion || '';
    document.getElementById('descripcion').value = cliente.descripcion || '';
    document.getElementById('status').value = cliente.status;
}

// Limpiar formulario de cliente
function clearClienteForm() {
    document.getElementById('clienteForm').reset();
    document.getElementById('clienteId').value = '';
    
    // Limpiar validaciones previas
    document.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
}

// Manejar envío del formulario de cliente
function handleClienteSubmit(e) {
    e.preventDefault();
    
    if (!validateClienteForm()) {
        return;
    }
    
    const formData = new FormData(e.target);
    const clienteId = formData.get('cliente_id');
    const url = clienteId ? `api/clientes.php?id=${clienteId}` : 'api/clientes.php';
    const method = clienteId ? 'PUT' : 'POST';
    
    // Convertir FormData a JSON
    const clienteData = {};
    formData.forEach((value, key) => {
        if (value) clienteData[key] = value;
    });
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(clienteData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#clienteModal').modal('hide');
            loadClientes(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al guardar cliente', 'danger');
    });
}

// Validar formulario de cliente
function validateClienteForm() {
    const form = document.getElementById('clienteForm');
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
    
    // Validar email si se proporciona
    const email = document.getElementById('email').value;
    if (email && !isValidEmail(email)) {
        document.getElementById('email').classList.add('is-invalid');
        isValid = false;
    }
    
    return isValid;
}

// Validar formato de email
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Eliminar cliente
function deleteCliente(clienteId) {
    document.getElementById('confirmDeleteBtn').onclick = () => handleClienteDelete(clienteId);
    $('#deleteModal').modal('show');
}

// Manejar eliminación de cliente
function handleClienteDelete(clienteId) {
    fetch(`api/clientes.php?id=${clienteId}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#deleteModal').modal('hide');
            loadClientes(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al eliminar cliente', 'danger');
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
