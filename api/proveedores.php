<?php
/**
 * API de Proveedores para Golvil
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

// Verificar permisos (solo admin puede gestionar proveedores)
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
                getProveedor($_GET['id']);
            } else {
                getProveedores();
            }
            break;
            
        case 'POST':
            createProveedor();
            break;
            
        case 'PUT':
            if (isset($_GET['id'])) {
                updateProveedor($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de proveedor requerido']);
            }
            break;
            
        case 'DELETE':
            if (isset($_GET['id'])) {
                deleteProveedor($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de proveedor requerido']);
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

// Obtener todos los proveedores
function getProveedores() {
    $sql = "SELECT id, nombre, email, telefono, direccion, descripcion, status, fecha_registro FROM proveedores ORDER BY nombre";
    $proveedores = dbFetchAll($sql);
    
    echo json_encode([
        'success' => true,
        'proveedores' => $proveedores
    ]);
}

// Obtener un proveedor específico
function getProveedor($id) {
    $sql = "SELECT id, nombre, email, telefono, direccion, descripcion, status, fecha_registro FROM proveedores WHERE id = ?";
    $proveedor = dbFetch($sql, [$id]);
    
    if (!$proveedor) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Proveedor no encontrado']);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'proveedor' => $proveedor
    ]);
}

// Crear nuevo proveedor
function createProveedor() {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    $sql = "INSERT INTO proveedores (nombre, email, telefono, direccion, descripcion, status) VALUES (?, ?, ?, ?, ?, ?)";
    
    dbQuery($sql, [
        $data['nombre'],
        $data['email'] ?? null,
        $data['telefono'] ?? null,
        $data['direccion'] ?? null,
        $data['descripcion'] ?? null,
        $data['status']
    ]);
    
    $proveedorId = dbLastInsertId();
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'crear_proveedor', "Creó proveedor ID: $proveedorId - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Proveedor creado exitosamente',
        'proveedor_id' => $proveedorId
    ]);
}

// Actualizar proveedor existente
function updateProveedor($id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    // Verificar que el proveedor existe
    $checkSql = "SELECT id FROM proveedores WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Proveedor no encontrado']);
        return;
    }
    
    $sql = "UPDATE proveedores SET nombre = ?, email = ?, telefono = ?, direccion = ?, descripcion = ?, status = ? WHERE id = ?";
    
    dbQuery($sql, [
        $data['nombre'],
        $data['email'] ?? null,
        $data['telefono'] ?? null,
        $data['direccion'] ?? null,
        $data['descripcion'] ?? null,
        $data['status'],
        $id
    ]);
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'actualizar_proveedor', "Actualizó proveedor ID: $id - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Proveedor actualizado exitosamente'
    ]);
}

// Eliminar proveedor
function deleteProveedor($id) {
    // Verificar que el proveedor existe
    $checkSql = "SELECT id, nombre FROM proveedores WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Proveedor no encontrado']);
        return;
    }
    
    // Verificar si tiene órdenes de compra asociadas
    $checkOrdersSql = "SELECT COUNT(*) as count FROM orden_compra WHERE proveedor_id = ?";
    $orderCount = dbFetch($checkOrdersSql, [$id]);
    
    if ($orderCount['count'] > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No se puede eliminar el proveedor porque tiene órdenes de compra asociadas']);
        return;
    }
    
    $sql = "DELETE FROM proveedores WHERE id = ?";
    dbQuery($sql, [$id]);
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'eliminar_proveedor', "Eliminó proveedor ID: $id - {$existing['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Proveedor eliminado exitosamente'
    ]);
}
?>
