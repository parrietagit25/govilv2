// Funcionalidad del módulo de Orden de Compra para Golvil

let currentProductType = null;
let productItemCounter = 0;

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTable
    initializeOrdersTable();
    
    // Inicializar Select2 para autocompletado
    initializeSelect2();
    
    // Event listeners
    document.getElementById('orderForm').addEventListener('submit', handleOrderSubmit);
    document.getElementById('confirmDeleteBtn').addEventListener('click', handleOrderDelete);
    
    // Cargar datos iniciales
    loadOrders();
    loadClientes();
    loadProveedores();
    loadProductos();
    loadTelas();
    
    // Configurar selector de tipo de producto
    setupProductTypeSelector();
    
    // Configurar preview de imagen
    setupImagePreview();
    
    // Agregar primer producto por defecto DESPUÉS de configurar todo
    setTimeout(() => {
        addProductItem();
    }, 100);
});

// Inicializar DataTable de órdenes
function initializeOrdersTable() {
    $('#ordersTable').DataTable({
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
            { width: '150px', targets: 1 },   // Cliente
            { width: '150px', targets: 2 },   // Proveedor
            { width: '100px', targets: 3 },   // Total
            { width: '100px', targets: 4 },   // Estado
            { width: '120px', targets: 5 },   // Fecha
            { width: '100px', targets: 6 },   // Recibo
            { width: '150px', targets: -1 }   // Acciones
        ],
        columns: [
            { data: 'id' },
            { data: 'cliente_nombre' },
            { data: 'proveedor_nombre' },
            { 
                data: 'total',
                render: function(data) {
                    return '$' + parseFloat(data).toFixed(2);
                }
            },
            { 
                data: 'estado',
                render: function(data) {
                    const statusClasses = {
                        'pendiente': 'status-pending',
                        'aprobada': 'status-approved',
                        'rechazada': 'status-rejected',
                        'completada': 'status-completed'
                    };
                    return `<span class="status-badge ${statusClasses[data] || ''}">${data}</span>`;
                }
            },
            { 
                data: 'fecha',
                render: function(data) {
                    return formatDate(data);
                }
            },
            { 
                data: 'recibo',
                render: function(data) {
                    if (data) {
                        return `<a href="uploads/recibos/${data}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-image"></i> Ver
                                </a>`;
                    }
                    return '<span class="text-muted">Sin recibo</span>';
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editOrder(${row.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteOrder(${row.id})" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
}

// Inicializar Select2 para autocompletado
function initializeSelect2() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: 'Seleccionar...',
        allowClear: true,
        width: '100%'
    });
}

// Configurar selector de tipo de producto
function setupProductTypeSelector() {
    document.querySelectorAll('.product-type-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remover clase active de todos los botones
            document.querySelectorAll('.product-type-btn').forEach(b => b.classList.remove('active'));
            // Agregar clase active al botón clickeado
            this.classList.add('active');
            
            currentProductType = this.dataset.type;
            
            // Actualizar productos según el tipo seleccionado
            updateProductSelects();
            
            // Mostrar/ocultar campo de talla
            toggleTallaField();
            
            // Debug: verificar que se ejecute (comentado para producción)
            // console.log('Tipo seleccionado:', currentProductType);
            // console.log('Campos de talla encontrados:', document.querySelectorAll('.talla-field').length);
        });
    });
}

// Mostrar/ocultar campo de talla según el tipo de producto
function toggleTallaField() {
    const tallaFields = document.querySelectorAll('.talla-field');
    
    tallaFields.forEach(field => {
        if (currentProductType === 'producto') {
            field.style.display = 'block';
        } else {
            field.style.display = 'none';
        }
    });
}

// Configurar preview de imagen
function setupImagePreview() {
    const fileInput = document.getElementById('recibo');
    const preview = document.getElementById('imagePreview');
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 5 * 1024 * 1024) { // 5MB
                alert('El archivo es demasiado grande. Máximo 5MB.');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            };
            reader.readAsDataURL(file);
        } else {
            preview.innerHTML = `
                <i class="fas fa-image fa-3x text-muted"></i>
                <p class="text-muted mt-2">Vista previa de la imagen</p>
            `;
        }
    });
}

// Cargar órdenes desde el servidor
function loadOrders() {
    fetch('api/orden_compra.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const table = $('#ordersTable').DataTable();
                table.clear();
                table.rows.add(data.orders);
                table.draw();
            } else {
                showNotification('Error al cargar órdenes: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar órdenes', 'danger');
        });
}

// Cargar clientes
function loadClientes() {
    fetch('api/clientes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('cliente');
                select.innerHTML = '<option value="">Buscar cliente...</option>';
                
                                 data.clientes.forEach(cliente => {
                     const option = document.createElement('option');
                     option.value = cliente.id;
                     option.textContent = `${cliente.nombre} - ${cliente.descripcion || 'Sin descripción'}`;
                     select.appendChild(option);
                 });
                
                // Reinicializar Select2
                $('#cliente').select2('destroy').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Seleccionar cliente...',
                    allowClear: true,
                    width: '100%'
                });
            }
        })
        .catch(error => {
            console.error('Error al cargar clientes:', error);
        });
}

// Cargar proveedores
function loadProveedores() {
    fetch('api/proveedores.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('proveedor');
                select.innerHTML = '<option value="">Buscar proveedor...</option>';
                
                                 data.proveedores.forEach(proveedor => {
                     const option = document.createElement('option');
                     option.value = proveedor.id;
                     const email = proveedor.email || 'Sin email';
                     const desc = proveedor.descripcion ? ` - ${proveedor.descripcion}` : '';
                     option.textContent = `${proveedor.nombre} - ${email}${desc}`;
                     select.appendChild(option);
                 });
                
                // Reinicializar Select2
                $('#proveedor').select2('destroy').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Seleccionar proveedor...',
                    allowClear: true,
                    width: '100%'
                });
            }
        })
        .catch(error => {
            console.error('Error al cargar proveedores:', error);
        });
}

// Cargar productos
function loadProductos() {
    fetch('api/productos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.productosData = data.productos;
            }
        })
        .catch(error => {
            console.error('Error al cargar productos:', error);
        });
}

// Cargar telas
function loadTelas() {
    fetch('api/telas.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.telasData = data.telas;
            }
        })
        .catch(error => {
            console.error('Error al cargar telas:', error);
        });
}

// Actualizar selects de productos según el tipo
function updateProductSelects() {
    const productSelects = document.querySelectorAll('.product-select');
    productSelects.forEach(select => {
        const currentValue = select.value;
        
        if (!currentProductType) {
            select.innerHTML = '<option value="">Seleccionar tipo de producto primero...</option>';
        } else if (currentProductType === 'producto') {
            select.innerHTML = '<option value="">Seleccionar producto...</option>';
            if (window.productosData) {
                window.productosData.forEach(producto => {
                    const option = document.createElement('option');
                    option.value = producto.id;
                    option.textContent = producto.nombre;
                    select.appendChild(option);
                });
            }
        } else if (currentProductType === 'tela') {
            select.innerHTML = '<option value="">Seleccionar tela...</option>';
            if (window.telasData) {
                window.telasData.forEach(tela => {
                    const option = document.createElement('option');
                    option.value = tela.id;
                    option.textContent = tela.nombre;
                    select.appendChild(option);
                });
            }
        }
        
        // Restaurar valor si existe
        if (currentValue) {
            select.value = currentValue;
        }
    });
}

// Agregar item de producto
function addProductItem() {
    productItemCounter++;
    const container = document.getElementById('productosList');
    
    const productItem = document.createElement('div');
    productItem.className = 'order-item';
    productItem.id = `productItem_${productItemCounter}`;
    
    productItem.innerHTML = `
        <div class="row">
            <div class="col-md-3 mb-2">
                <label class="form-label">Producto *</label>
                <select class="form-select product-select" name="productos[${productItemCounter}][id]" required onchange="updateProductPrice(${productItemCounter})">
                    <option value="">Seleccionar...</option>
                </select>
            </div>
            <div class="col-md-2 mb-2 talla-field" style="display: none;">
                <label class="form-label">Talla *</label>
                <select class="form-select" name="productos[${productItemCounter}][talla]">
                    <option value="">Seleccionar...</option>
                    <option value="06">06</option>
                    <option value="08">08</option>
                    <option value="10">10</option>
                    <option value="12">12</option>
                    <option value="14">14</option>
                    <option value="16">16</option>
                    <option value="18">18</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                    <option value="XXL">XXL</option>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Cantidad *</label>
                <input type="number" class="form-control" name="productos[${productItemCounter}][cantidad]" min="1" value="1" required onchange="updateProductPrice(${productItemCounter})">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Precio Unit. *</label>
                <input type="number" class="form-control" name="productos[${productItemCounter}][precio_unitario]" step="0.01" min="0" value="0.00" required oninput="updateProductPrice(${productItemCounter})">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Subtotal</label>
                <input type="number" class="form-control" name="productos[${productItemCounter}][subtotal]" step="0.01" readonly>
            </div>
            <div class="col-md-1 mb-2">
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeProductItem(${productItemCounter})" title="Eliminar">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(productItem);
    
    // Debug: verificar que se creó el campo de talla (comentado para producción)
    // console.log('Producto agregado, campos de talla:', document.querySelectorAll('.talla-field').length);
    
    // Actualizar selects de productos
    updateProductSelects();
    
    // Inicializar Select2 para el nuevo select
    $(`#productItem_${productItemCounter} .product-select`).select2({
        theme: 'bootstrap-5',
        placeholder: 'Seleccionar...',
        allowClear: true,
        width: '100%'
    });
    
    // Solo ejecutar toggleTallaField si ya hay un tipo seleccionado
    if (currentProductType) {
        toggleTallaField();
    }
}

// Remover item de producto
function removeProductItem(itemId) {
    const item = document.getElementById(`productItem_${itemId}`);
    if (item) {
        item.remove();
        calculateTotal();
    }
}

// Actualizar precio del producto
function updateProductPrice(itemId) {
    const item = document.getElementById(`productItem_${itemId}`);
    if (!item) return;
    
    const select = item.querySelector('.product-select');
    const cantidadInput = item.querySelector('input[name*="[cantidad]"]');
    const precioInput = item.querySelector('input[name*="[precio_unitario]"]');
    const subtotalInput = item.querySelector('input[name*="[subtotal]"]');
    
    // Calcular subtotal basado en cantidad y precio unitario ingresado
    const cantidad = parseFloat(cantidadInput.value) || 0;
    const precio = parseFloat(precioInput.value) || 0;
    const subtotal = cantidad * precio;
    
    subtotalInput.value = subtotal.toFixed(2);
    
    calculateTotal();
}

// Calcular total de la orden
function calculateTotal() {
    let total = 0;
    const subtotalInputs = document.querySelectorAll('input[name*="[subtotal]"]');
    
    subtotalInputs.forEach(input => {
        if (input.value) {
            total += parseFloat(input.value) || 0;
        }
    });
    
    document.getElementById('orderTotal').textContent = `$${total.toFixed(2)}`;
    return total;
}

// Abrir modal para nueva orden
function openOrderModal() {
    clearOrderForm();
    document.getElementById('orderModalLabel').textContent = 'Nueva Orden de Compra';
    $('#orderModal').modal('show');
}

// Abrir modal para editar orden
function editOrder(orderId) {
    fetch(`api/orden_compra.php?id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const order = data.order;
                fillOrderForm(order);
                document.getElementById('orderModalLabel').textContent = 'Editar Orden de Compra';
                $('#orderModal').modal('show');
            } else {
                showNotification('Error al cargar orden: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar orden', 'danger');
        });
}

// Llenar formulario con datos de la orden
function fillOrderForm(order) {
    document.getElementById('orderId').value = order.id;
    document.getElementById('cliente').value = order.cliente_id;
    document.getElementById('proveedor').value = order.proveedor_id;
    document.getElementById('observaciones').value = order.observaciones || '';
    
         // Cargar productos
     if (order.productos && order.productos.length > 0) {
         // Limpiar productos existentes
         document.getElementById('productosList').innerHTML = '';
         productItemCounter = 0;
         
         // Determinar el tipo de producto basado en el primer producto
         if (order.productos.length > 0) {
             const primerProducto = order.productos[0];
             currentProductType = primerProducto.tipo_producto;
             
             // Activar el botón correspondiente
             document.querySelectorAll('.product-type-btn').forEach(btn => {
                 btn.classList.remove('active');
                 if (btn.dataset.type === currentProductType) {
                     btn.classList.add('active');
                 }
             });
             
             // Actualizar campos de talla
             toggleTallaField();
         }
         
         order.productos.forEach(producto => {
             addProductItem();
             const item = document.getElementById(`productItem_${productItemCounter}`);
             
             item.querySelector('.product-select').value = producto.producto_id;
             
             // Establecer talla si es producto terminado
             if (producto.talla) {
                 const tallaSelect = item.querySelector('select[name*="[talla]"]');
                 if (tallaSelect) {
                     tallaSelect.value = producto.talla;
                 }
             }
             
             item.querySelector('input[name*="[cantidad]"]').value = producto.cantidad;
             item.querySelector('input[name*="[precio_unitario]"]').value = producto.precio_unitario;
             item.querySelector('input[name*="[subtotal]"]').value = producto.subtotal;
             
             // Reinicializar Select2
             $(item.querySelector('.product-select')).select2('destroy').select2({
                 theme: 'bootstrap-5',
                 placeholder: 'Seleccionar...',
                 allowClear: true,
                 width: '100%'
             });
         });
     }
    
    // Mostrar imagen del recibo si existe
    if (order.recibo) {
        document.getElementById('imagePreview').innerHTML = `
            <img src="uploads/recibos/${order.recibo}" alt="Recibo">
        `;
    }
    
    calculateTotal();
    
    // Reinicializar Select2
    $('#cliente, #proveedor').select2('destroy').select2({
        theme: 'bootstrap-5',
        placeholder: 'Seleccionar...',
        allowClear: true,
        width: '100%'
    });
}

// Limpiar formulario de orden
function clearOrderForm() {
    document.getElementById('orderForm').reset();
    document.getElementById('orderId').value = '';
    document.getElementById('imagePreview').innerHTML = `
        <i class="fas fa-image fa-3x text-muted"></i>
        <p class="text-muted mt-2">Vista previa de la imagen</p>
    `;
    
    // Resetear tipo de producto
    currentProductType = null;
    document.querySelectorAll('.product-type-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Limpiar productos
    document.getElementById('productosList').innerHTML = '';
    productItemCounter = 0;
    
    // Limpiar validaciones de talla
    document.querySelectorAll('.talla-field select').forEach(select => {
        select.classList.remove('is-invalid');
    });
    
    // Limpiar validaciones de precio unitario
    document.querySelectorAll('input[name*="[precio_unitario]"]').forEach(input => {
        input.classList.remove('is-invalid');
    });
    
    // Ocultar campos de talla
    toggleTallaField();
    
    // Reinicializar Select2
    $('#cliente, #proveedor').select2('destroy').select2({
        theme: 'bootstrap-5',
        placeholder: 'Seleccionar...',
        allowClear: true,
        width: '100%'
    });
}

// Manejar envío del formulario de orden
function handleOrderSubmit(e) {
    e.preventDefault();
    
    if (!validateOrderForm()) {
        return;
    }
    
    const formData = new FormData(e.target);
    const orderId = formData.get('order_id');
    const url = orderId ? `api/orden_compra.php?id=${orderId}` : 'api/orden_compra.php';
    const method = orderId ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#orderModal').modal('hide');
            loadOrders(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al guardar orden', 'danger');
    });
}

// Validar formulario de orden
function validateOrderForm() {
    const form = document.getElementById('orderForm');
    let isValid = true;
    
    // Limpiar validaciones previas
    form.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
    
    // Validar campos requeridos
    const requiredFields = ['cliente', 'proveedor'];
    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        }
    });
    
    // Validar que haya al menos un producto
    const productItems = document.querySelectorAll('.order-item');
    if (productItems.length === 0) {
        showNotification('Debe agregar al menos un producto', 'danger');
        isValid = false;
    }
    
         // Validar que se haya seleccionado un tipo de producto
     if (!currentProductType) {
         showNotification('Debe seleccionar un tipo de producto (Producto Terminado o Tela)', 'danger');
         isValid = false;
     }
     
               // Validar que todos los productos tengan datos completos
          productItems.forEach(item => {
              const select = item.querySelector('.product-select');
              const cantidad = item.querySelector('input[name*="[cantidad]"]');
              const precio = item.querySelector('input[name*="[precio_unitario]"]');
              const tallaSelect = item.querySelector('select[name*="[talla]"]');
              
              if (!select.value || !cantidad.value || cantidad.value <= 0) {
                  select.classList.add('is-invalid');
                  cantidad.classList.add('is-invalid');
                  isValid = false;
              }
              
              // Validar precio unitario
              if (!precio.value || parseFloat(precio.value) <= 0) {
                  precio.classList.add('is-invalid');
                  isValid = false;
              }
              
              // Validar talla para productos terminados
              if (currentProductType === 'producto' && tallaSelect && !tallaSelect.value) {
                  tallaSelect.classList.add('is-invalid');
                  isValid = false;
              }
          });
    
    return isValid;
}

// Eliminar orden
function deleteOrder(orderId) {
    document.getElementById('confirmDeleteBtn').onclick = () => handleOrderDelete(orderId);
    $('#deleteModal').modal('show');
}

// Manejar eliminación de orden
function handleOrderDelete(orderId) {
    fetch(`api/orden_compra.php?id=${orderId}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#deleteModal').modal('hide');
            loadOrders(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al eliminar orden', 'danger');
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
