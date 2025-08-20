<?php
/**
 * API REST para Orden de Compra - Golvil
 */

// Iniciar sesión
session_start();

// Incluir funciones de utilidad
require_once '../includes/functions.php';

// Verificar si el usuario está autenticado
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Verificar si tiene permisos para gestionar órdenes de compra
if (!hasRole(['admin', 'manager'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

// Obtener método HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Obtener ID de la orden si se proporciona
$orderId = null;
if (isset($_GET['id'])) {
    $orderId = (int)$_GET['id'];
}

try {
    switch ($method) {
        case 'GET':
            if ($orderId) {
                getOrder($orderId);
            } else {
                getOrders();
            }
            break;
            
        case 'POST':
            createOrder();
            break;
            
        case 'PUT':
            if ($orderId) {
                updateOrder($orderId);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de orden requerido']);
            }
            break;
            
        case 'DELETE':
            if ($orderId) {
                deleteOrder($orderId);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de orden requerido']);
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor: ' . $e->getMessage()]);
}

/**
 * Obtener todas las órdenes de compra
 */
function getOrders() {
    try {
        $sql = "SELECT 
                    o.id,
                    o.cliente_id,
                    o.proveedor_id,
                    o.total,
                    o.estado,
                    o.fecha,
                    o.recibo,
                    o.observaciones,
                    c.nombre as cliente_nombre,
                    p.nombre as proveedor_nombre
                FROM orden_compra o
                LEFT JOIN clientes c ON o.cliente_id = c.id
                LEFT JOIN proveedores p ON o.proveedor_id = p.id
                ORDER BY o.fecha DESC";
        
        $orders = dbFetchAll($sql);
        
        echo json_encode([
            'success' => true,
            'orders' => $orders
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al obtener órdenes: ' . $e->getMessage()]);
    }
}

/**
 * Obtener una orden de compra específica
 */
function getOrder($orderId) {
    try {
        // Obtener orden principal
        $sql = "SELECT 
                    o.id,
                    o.cliente_id,
                    o.proveedor_id,
                    o.total,
                    o.estado,
                    o.fecha,
                    o.recibo,
                    o.observaciones,
                    c.nombre as cliente_nombre,
                    p.nombre as proveedor_nombre
                FROM orden_compra o
                LEFT JOIN clientes c ON o.cliente_id = c.id
                LEFT JOIN proveedores p ON o.proveedor_id = p.id
                WHERE o.id = ?";
        
        $order = dbFetch($sql, [$orderId]);
        
        if (!$order) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Orden no encontrada']);
            return;
        }
        
        // Obtener productos de la orden
        $sql = "SELECT 
                    op.id,
                    op.producto_id,
                    op.tipo_producto,
                    op.talla,
                    op.cantidad,
                    op.precio_unitario,
                    op.subtotal
                FROM orden_productos op
                WHERE op.orden_id = ?";
        
        $productos = dbFetchAll($sql, [$orderId]);
        
        $order['productos'] = $productos;
        
        echo json_encode([
            'success' => true,
            'order' => $order
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al obtener orden: ' . $e->getMessage()]);
    }
}

/**
 * Crear nueva orden de compra
 */
function createOrder() {
    try {
        // Validar datos requeridos
        if (!isset($_POST['cliente_id']) || !isset($_POST['proveedor_id'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cliente y proveedor son requeridos']);
            return;
        }
        
        $clienteId = (int)$_POST['cliente_id'];
        $proveedorId = (int)$_POST['proveedor_id'];
        $observaciones = $_POST['observaciones'] ?? '';
        
        // Calcular total de la orden
        $total = 0;
        if (isset($_POST['productos']) && is_array($_POST['productos'])) {
            foreach ($_POST['productos'] as $producto) {
                if (isset($producto['subtotal'])) {
                    $total += (float)$producto['subtotal'];
                }
            }
        }
        
        // Insertar orden principal
        $sql = "INSERT INTO orden_compra (cliente_id, proveedor_id, total, estado, fecha, observaciones) 
                VALUES (?, ?, ?, 'pendiente', NOW(), ?)";
        
        dbQuery($sql, [$clienteId, $proveedorId, $total, $observaciones]);
        $ordenId = dbLastInsertId();
        
        // Insertar productos de la orden
        if (isset($_POST['productos']) && is_array($_POST['productos'])) {
            foreach ($_POST['productos'] as $producto) {
                if (isset($producto['id']) && isset($producto['cantidad']) && isset($producto['precio_unitario'])) {
                                    $sql = "INSERT INTO orden_productos (orden_id, producto_id, tipo_producto, talla, cantidad, precio_unitario, subtotal) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $tipoProducto = $_POST['tipo_producto'] ?? 'producto';
                $talla = ($tipoProducto === 'producto' && isset($producto['talla'])) ? $producto['talla'] : null;
                $subtotal = (float)$producto['cantidad'] * (float)$producto['precio_unitario'];
                
                dbQuery($sql, [
                    $ordenId,
                    $producto['id'],
                    $tipoProducto,
                    $talla,
                    $producto['cantidad'],
                    $producto['precio_unitario'],
                    $subtotal
                ]);
                }
            }
        }
        
        // Procesar imagen del recibo si se proporciona
        $reciboPath = null;
        if (isset($_FILES['recibo']) && $_FILES['recibo']['error'] === UPLOAD_ERR_OK) {
            $reciboPath = processReceiptImage($_FILES['recibo'], $ordenId);
            
            if ($reciboPath) {
                // Actualizar orden con la ruta del recibo
                $sql = "UPDATE orden_compra SET recibo = ? WHERE id = ?";
                dbQuery($sql, [$reciboPath, $ordenId]);
            }
        }
        
        // Registrar actividad
        logUserActivity($_SESSION['user_id'], 'create_order', "Orden de compra #$ordenId creada");
        
        echo json_encode([
            'success' => true,
            'message' => 'Orden de compra creada exitosamente',
            'order_id' => $ordenId
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al crear orden: ' . $e->getMessage()]);
    }
}

/**
 * Actualizar orden de compra existente
 */
function updateOrder($orderId) {
    try {
        // Verificar que la orden existe
        $sql = "SELECT id FROM orden_compra WHERE id = ?";
        $order = dbFetch($sql, [$orderId]);
        
        if (!$order) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Orden no encontrada']);
            return;
        }
        
        // Obtener datos del PUT request
        $input = file_get_contents('php://input');
        parse_str($input, $data);
        
        // Validar datos requeridos
        if (!isset($data['cliente_id']) || !isset($data['proveedor_id'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cliente y proveedor son requeridos']);
            return;
        }
        
        $clienteId = (int)$data['cliente_id'];
        $proveedorId = (int)$data['proveedor_id'];
        $observaciones = $data['observaciones'] ?? '';
        
        // Calcular total de la orden
        $total = 0;
        if (isset($data['productos']) && is_array($data['productos'])) {
            foreach ($data['productos'] as $producto) {
                if (isset($producto['subtotal'])) {
                    $total += (float)$producto['subtotal'];
                }
            }
        }
        
        // Actualizar orden principal
        $sql = "UPDATE orden_compra 
                SET cliente_id = ?, proveedor_id = ?, total = ?, observaciones = ?, updated_at = NOW()
                WHERE id = ?";
        
        dbQuery($sql, [$clienteId, $proveedorId, $total, $observaciones, $orderId]);
        
        // Eliminar productos existentes
        $sql = "DELETE FROM orden_productos WHERE orden_id = ?";
        dbQuery($sql, [$orderId]);
        
        // Insertar nuevos productos
        if (isset($data['productos']) && is_array($data['productos'])) {
            foreach ($data['productos'] as $producto) {
                if (isset($producto['id']) && isset($producto['cantidad']) && isset($producto['precio_unitario'])) {
                                    $sql = "INSERT INTO orden_productos (orden_id, producto_id, tipo_producto, talla, cantidad, precio_unitario, subtotal) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $tipoProducto = $data['tipo_producto'] ?? 'producto';
                $talla = ($tipoProducto === 'producto' && isset($producto['talla'])) ? $producto['talla'] : null;
                $subtotal = (float)$producto['cantidad'] * (float)$producto['precio_unitario'];
                
                dbQuery($sql, [
                    $orderId,
                    $producto['id'],
                    $tipoProducto,
                    $talla,
                    $producto['cantidad'],
                    $producto['precio_unitario'],
                    $subtotal
                ]);
                }
            }
        }
        
        // Registrar actividad
        logUserActivity($_SESSION['user_id'], 'update_order', "Orden de compra #$orderId actualizada");
        
        echo json_encode([
            'success' => true,
            'message' => 'Orden de compra actualizada exitosamente'
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al actualizar orden: ' . $e->getMessage()]);
    }
}

/**
 * Eliminar orden de compra
 */
function deleteOrder($orderId) {
    try {
        // Verificar que la orden existe
        $sql = "SELECT id FROM orden_compra WHERE id = ?";
        $order = dbFetch($sql, [$orderId]);
        
        if (!$order) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Orden no encontrada']);
            return;
        }
        
        // Eliminar productos de la orden
        $sql = "DELETE FROM orden_productos WHERE orden_id = ?";
        dbQuery($sql, [$orderId]);
        
        // Eliminar orden principal
        $sql = "DELETE FROM orden_compra WHERE id = ?";
        dbQuery($sql, [$orderId]);
        
        // Registrar actividad
        logUserActivity($_SESSION['user_id'], 'delete_order', "Orden de compra #$orderId eliminada");
        
        echo json_encode([
            'success' => true,
            'message' => 'Orden de compra eliminada exitosamente'
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al eliminar orden: ' . $e->getMessage()]);
    }
}

/**
 * Procesar imagen del recibo
 */
function processReceiptImage($file, $orderId) {
    try {
        // Crear directorio si no existe
        $uploadDir = '../uploads/recibos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validar tipo de archivo
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception('Tipo de archivo no permitido');
        }
        
        // Validar tamaño (5MB máximo)
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception('Archivo demasiado grande');
        }
        
        // Generar nombre único
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'recibo_' . $orderId . '_' . time() . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        // Mover archivo
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $filename;
        } else {
            throw new Exception('Error al mover archivo');
        }
        
    } catch (Exception $e) {
        error_log('Error procesando imagen del recibo: ' . $e->getMessage());
        return null;
    }
}
?>
