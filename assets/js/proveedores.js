// Funcionalidad del módulo de Mantenimiento de Proveedores para Golvil

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTable
    initializeProveedoresTable();
    
    // Event listeners
    document.getElementById('proveedorForm').addEventListener('submit', handleProveedorSubmit);
    document.getElementById('confirmDeleteBtn').addEventListener('click', handleProveedorDelete);
    
    // Cargar proveedores
    loadProveedores();
});

// Inicializar DataTable de proveedores
function initializeProveedoresTable() {
    $('#proveedoresTable').DataTable({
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
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editProveedor(${row.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProveedor(${row.id})" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
}

// Cargar proveedores desde el servidor
function loadProveedores() {
    fetch('api/proveedores.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const table = $('#proveedoresTable').DataTable();
                table.clear();
                table.rows.add(data.proveedores);
                table.draw();
            } else {
                showNotification('Error al cargar proveedores: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar proveedores', 'danger');
        });
}

// Abrir modal para nuevo proveedor
function openProveedorModal() {
    clearProveedorForm();
    document.getElementById('proveedorModalLabel').textContent = 'Nuevo Proveedor';
    $('#proveedorModal').modal('show');
}

// Abrir modal para editar proveedor
function editProveedor(proveedorId) {
    fetch(`api/proveedores.php?id=${proveedorId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const proveedor = data.proveedor;
                fillProveedorForm(proveedor);
                document.getElementById('proveedorModalLabel').textContent = 'Editar Proveedor';
                $('#proveedorModal').modal('show');
            } else {
                showNotification('Error al cargar proveedor: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar proveedor', 'danger');
        });
}

// Llenar formulario con datos del proveedor
function fillProveedorForm(proveedor) {
    document.getElementById('proveedorId').value = proveedor.id;
    document.getElementById('nombre').value = proveedor.nombre;
    document.getElementById('email').value = proveedor.email || '';
    document.getElementById('telefono').value = proveedor.telefono || '';
    document.getElementById('direccion').value = proveedor.direccion || '';
    document.getElementById('descripcion').value = proveedor.descripcion || '';
    document.getElementById('status').value = proveedor.status;
}

// Limpiar formulario de proveedor
function clearProveedorForm() {
    document.getElementById('proveedorForm').reset();
    document.getElementById('proveedorId').value = '';
    
    // Limpiar validaciones previas
    document.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
}

// Manejar envío del formulario de proveedor
function handleProveedorSubmit(e) {
    e.preventDefault();
    
    if (!validateProveedorForm()) {
        return;
    }
    
    const formData = new FormData(e.target);
    const proveedorId = formData.get('proveedor_id');
    const url = proveedorId ? `api/proveedores.php?id=${proveedorId}` : 'api/proveedores.php';
    const method = proveedorId ? 'PUT' : 'POST';
    
    // Convertir FormData a JSON
    const proveedorData = {};
    formData.forEach((value, key) => {
        if (value) proveedorData[key] = value;
    });
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(proveedorData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#proveedorModal').modal('hide');
            loadProveedores(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al guardar proveedor', 'danger');
    });
}

// Validar formulario de proveedor
function validateProveedorForm() {
    const form = document.getElementById('proveedorForm');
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

// Eliminar proveedor
function deleteProveedor(proveedorId) {
    document.getElementById('confirmDeleteBtn').onclick = () => handleProveedorDelete(proveedorId);
    $('#deleteModal').modal('show');
}

// Manejar eliminación de proveedor
function handleProveedorDelete(proveedorId) {
    fetch(`api/proveedores.php?id=${proveedorId}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#deleteModal').modal('hide');
            loadProveedores(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al eliminar proveedor', 'danger');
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
