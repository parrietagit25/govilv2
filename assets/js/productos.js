// Funcionalidad del módulo de Mantenimiento de Productos Terminados para Golvil

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTable
    initializeProductosTable();
    
    // Event listeners
    document.getElementById('productoForm').addEventListener('submit', handleProductoSubmit);
    document.getElementById('confirmDeleteBtn').addEventListener('click', handleProductoDelete);
    
    // Cargar productos
    loadProductos();
});

// Inicializar DataTable de productos
function initializeProductosTable() {
    $('#productosTable').DataTable({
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
            { width: '300px', targets: 1 },   // Nombre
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
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editProducto(${row.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProducto(${row.id})" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
}

// Cargar productos desde el servidor
function loadProductos() {
    fetch('api/productos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const table = $('#productosTable').DataTable();
                table.clear();
                table.rows.add(data.productos);
                table.draw();
            } else {
                showNotification('Error al cargar productos: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar productos', 'danger');
        });
}

// Abrir modal para nuevo producto
function openProductoModal() {
    clearProductoForm();
    document.getElementById('productoModalLabel').textContent = 'Nuevo Producto';
    $('#productoModal').modal('show');
}

// Abrir modal para editar producto
function editProducto(productoId) {
    fetch(`api/productos.php?id=${productoId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const producto = data.producto;
                fillProductoForm(producto);
                document.getElementById('productoModalLabel').textContent = 'Editar Producto';
                $('#productoModal').modal('show');
            } else {
                showNotification('Error al cargar producto: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar producto', 'danger');
        });
}

// Llenar formulario con datos del producto
function fillProductoForm(producto) {
    document.getElementById('productoId').value = producto.id;
    document.getElementById('nombre').value = producto.nombre;
    document.getElementById('status').value = producto.status;
}

// Limpiar formulario de producto
function clearProductoForm() {
    document.getElementById('productoForm').reset();
    document.getElementById('productoId').value = '';
    
    // Limpiar validaciones previas
    document.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
}

// Manejar envío del formulario de producto
function handleProductoSubmit(e) {
    e.preventDefault();
    
    if (!validateProductoForm()) {
        return;
    }
    
    const formData = new FormData(e.target);
    const productoId = formData.get('producto_id');
    const url = productoId ? `api/productos.php?id=${productoId}` : 'api/productos.php';
    const method = productoId ? 'PUT' : 'POST';
    
    // Convertir FormData a JSON
    const productoData = {};
    formData.forEach((value, key) => {
        if (value) productoData[key] = value;
    });
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(productoData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#productoModal').modal('hide');
            loadProductos(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al guardar producto', 'danger');
    });
}

// Validar formulario de producto
function validateProductoForm() {
    const form = document.getElementById('productoForm');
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

// Eliminar producto
function deleteProducto(productoId) {
    document.getElementById('confirmDeleteBtn').onclick = () => handleProductoDelete(productoId);
    $('#deleteModal').modal('show');
}

// Manejar eliminación de producto
function handleProductoDelete(productoId) {
    fetch(`api/productos.php?id=${productoId}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#deleteModal').modal('hide');
            loadProductos(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al eliminar producto', 'danger');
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
