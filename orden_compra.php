<?php
/**
 * Módulo de Orden de Compra - Golvil
 */

// Iniciar sesión
session_start();

// Incluir funciones de utilidad
require_once 'includes/functions.php';

// Verificar si el usuario está autenticado
requireLogin();

// Verificar si tiene permisos para gestionar órdenes de compra
if (!hasRole(['admin', 'manager'])) {
    header('Location: main.php');
    exit;
}

// Obtener información del usuario
$currentUser = [
    'id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'],
    'full_name' => $_SESSION['full_name'],
    'email' => $_SESSION['email'],
    'role' => $_SESSION['role']
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orden de Compra - Golvil</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Select2 CSS para autocompletado -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <!-- Estilos personalizados -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/dashboard.css" rel="stylesheet">
    
    <style>
        .product-type-selector {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .product-type-btn {
            margin: 5px;
            min-width: 120px;
        }
        
        .product-type-btn.active {
            background-color: #007bff;
            border-color: #007bff;
        }
        
        .order-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
        }
        
        .order-item .row {
            align-items: center;
        }
        
        .total-section {
            background: #e9ecef;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .image-preview {
            max-width: 200px;
            max-height: 200px;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Contenido principal -->
        <div class="main-content">
            <!-- Header -->
            <?php include 'includes/header.php'; ?>
            
            <!-- Contenido de orden de compra -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0">Orden de Compra</h1>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#orderModal" onclick="openOrderModal()">
                                <i class="fas fa-plus me-2"></i>Nueva Orden
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Tabla de órdenes de compra -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Lista de Órdenes de Compra</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="ordersTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Cliente</th>
                                                <th>Proveedor</th>
                                                <th>Total</th>
                                                <th>Estado</th>
                                                <th>Fecha</th>
                                                <th>Recibo</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Los datos se cargarán via AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <?php include 'includes/footer.php'; ?>
        </div>
    </div>
    
    <!-- Modal de Orden de Compra -->
    <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderModalLabel">Nueva Orden de Compra</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="orderForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="orderId" name="order_id">
                        
                        <!-- Información básica -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cliente" class="form-label">Cliente *</label>
                                <select class="form-select select2" id="cliente" name="cliente_id" required>
                                    <option value="">Buscar cliente...</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="proveedor" class="form-label">Proveedor *</label>
                                <select class="form-select select2" id="proveedor" name="proveedor_id" required>
                                    <option value="">Buscar proveedor...</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Selector de tipo de producto -->
                        <div class="product-type-selector">
                            <label class="form-label">Tipo de Producto:</label>
                            <div>
                                <button type="button" class="btn btn-outline-primary product-type-btn active" data-type="producto">
                                    <i class="fas fa-box me-2"></i>Producto Terminado
                                </button>
                                <button type="button" class="btn btn-outline-primary product-type-btn" data-type="tela">
                                    <i class="fas fa-tshirt me-2"></i>Tela
                                </button>
                            </div>
                        </div>
                        
                        <!-- Productos -->
                        <div id="productosContainer">
                            <h6>Productos:</h6>
                            <div id="productosList">
                                <!-- Los productos se agregarán dinámicamente -->
                            </div>
                            <button type="button" class="btn btn-outline-success btn-sm" onclick="addProductItem()">
                                <i class="fas fa-plus me-2"></i>Agregar Producto
                            </button>
                        </div>
                        
                        <!-- Total -->
                        <div class="total-section">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Total de la Orden: <span id="orderTotal" class="text-primary">$0.00</span></h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="button" class="btn btn-outline-info" onclick="calculateTotal()">
                                        <i class="fas fa-calculator me-2"></i>Calcular Total
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Imagen del recibo -->
                        <div class="mb-3">
                            <label for="recibo" class="form-label">Recibo de la Orden</label>
                            <input type="file" class="form-control" id="recibo" name="recibo" accept="image/*">
                            <div class="form-text">Formatos permitidos: JPG, PNG, GIF. Máximo 5MB.</div>
                            <div id="imagePreview" class="image-preview mt-2">
                                <i class="fas fa-image fa-3x text-muted"></i>
                                <p class="text-muted mt-2">Vista previa de la imagen</p>
                            </div>
                        </div>
                        
                        <!-- Observaciones -->
                        <div class="mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="3" placeholder="Notas adicionales sobre la orden..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="saveOrderBtn">
                            <i class="fas fa-save me-2"></i>Guardar Orden
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal de Confirmación de Eliminación -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas eliminar esta orden de compra?</p>
                    <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="fas fa-trash me-2"></i>Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    
    <!-- Select2 para autocompletado -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- Scripts personalizados -->
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/orden_compra.js"></script>
</body>
</html>
