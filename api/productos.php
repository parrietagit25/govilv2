<?php
/**
 * API de Productos para Golvil
 * CRUD completo para el módulo de Mantenimiento
 */

// Iniciar sesión
session_start();

require_once '../config/database.php';
require_once '../includes/functions.php';

// Verificar autenticación
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Verificar permisos (solo admin puede gestionar productos)
if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                getProducto($_GET['id']);
            } else {
                getProductos();
            }
            break;
            
        case 'POST':
            createProducto();
            break;
            
        case 'PUT':
            if (isset($_GET['id'])) {
                updateProducto($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de producto requerido']);
            }
            break;
            
        case 'DELETE':
            if (isset($_GET['id'])) {
                deleteProducto($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de producto requerido']);
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            break;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
}

// Obtener todos los productos
function getProductos() {
    $sql = "SELECT id, nombre, '' as descripcion, 0 as precio, 0 as stock, stat as status, fecha_log as fecha_registro FROM productos ORDER BY nombre";
    $productos = dbFetchAll($sql);
    
    echo json_encode([
        'success' => true,
        'productos' => $productos
    ]);
}

// Obtener un producto específico
function getProducto($id) {
    $sql = "SELECT id, nombre, '' as descripcion, 0 as precio, 0 as stock, stat as status, fecha_log as fecha_registro FROM productos WHERE id = ?";
    $producto = dbFetch($sql, [$id]);
    
    if (!$producto) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'producto' => $producto
    ]);
}

// Crear nuevo producto
function createProducto() {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    $sql = "INSERT INTO productos (nombre, stat) VALUES (?, ?)";
    
    dbQuery($sql, [
        $data['nombre'],
        $data['status']
    ]);
    
    $productoId = dbLastInsertId();
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'crear_producto', "Creó producto ID: $productoId - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Producto creado exitosamente',
        'producto_id' => $productoId
    ]);
}

// Actualizar producto existente
function updateProducto($id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    // Verificar que el producto existe
    $checkSql = "SELECT id FROM productos WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        return;
    }
    
    $sql = "UPDATE productos SET nombre = ?, stat = ? WHERE id = ?";
    
    dbQuery($sql, [
        $data['nombre'],
        $data['status'],
        $id
    ]);
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'actualizar_producto', "Actualizó producto ID: $id - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Producto actualizado exitosamente'
    ]);
}

// Eliminar producto
function deleteProducto($id) {
    // Verificar que el producto existe
    $checkSql = "SELECT id, nombre FROM productos WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        return;
    }
    
    // Verificar si tiene órdenes de compra asociadas
    $checkOrdersSql = "SELECT COUNT(*) as count FROM orden_productos WHERE producto_id = ?";
    $orderCount = dbFetch($checkOrdersSql, [$id]);
    
    if ($orderCount['count'] > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No se puede eliminar el producto porque tiene órdenes de compra asociadas']);
        return;
    }
    
    $sql = "DELETE FROM productos WHERE id = ?";
    dbQuery($sql, [$id]);
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'eliminar_producto', "Eliminó producto ID: $id - {$existing['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Producto eliminado exitosamente'
    ]);
}
?>
