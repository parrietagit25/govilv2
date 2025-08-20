<?php
/**
 * API de Clientes para Golvil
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

// Verificar permisos (solo admin puede gestionar clientes)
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
                getCliente($_GET['id']);
            } else {
                getClientes();
            }
            break;
            
        case 'POST':
            createCliente();
            break;
            
        case 'PUT':
            if (isset($_GET['id'])) {
                updateCliente($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de cliente requerido']);
            }
            break;
            
        case 'DELETE':
            if (isset($_GET['id'])) {
                deleteCliente($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de cliente requerido']);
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

// Obtener todos los clientes
function getClientes() {
    $sql = "SELECT id, nombre, email, telefono, direccion, descripcion, status, fecha_log as fecha_registro FROM clientes ORDER BY nombre";
    $clientes = dbFetchAll($sql);
    
    echo json_encode([
        'success' => true,
        'clientes' => $clientes
    ]);
}

// Obtener un cliente específico
function getCliente($id) {
    $sql = "SELECT id, nombre, email, telefono, direccion, descripcion, status, fecha_log as fecha_registro FROM clientes WHERE id = ?";
    $cliente = dbFetch($sql, [$id]);
    
    if (!$cliente) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Cliente no encontrado']);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'cliente' => $cliente
    ]);
}

// Crear nuevo cliente
function createCliente() {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    $sql = "INSERT INTO clientes (nombre, email, telefono, direccion, descripcion, status) VALUES (?, ?, ?, ?, ?, ?)";
    
    dbQuery($sql, [
        $data['nombre'],
        $data['email'] ?? null,
        $data['telefono'] ?? null,
        $data['direccion'] ?? null,
        $data['descripcion'] ?? null,
        $data['status']
    ]);
    
    $clienteId = dbLastInsertId();
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'crear_cliente', "Creó cliente ID: $clienteId - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Cliente creado exitosamente',
        'cliente_id' => $clienteId
    ]);
}

// Actualizar cliente existente
function updateCliente($id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    // Verificar que el cliente existe
    $checkSql = "SELECT id FROM clientes WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Cliente no encontrado']);
        return;
    }
    
    $sql = "UPDATE clientes SET nombre = ?, email = ?, telefono = ?, direccion = ?, descripcion = ?, status = ? WHERE id = ?";
    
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
    logUserActivity($_SESSION['user_id'], 'actualizar_cliente', "Actualizó cliente ID: $id - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Cliente actualizado exitosamente'
    ]);
}

// Eliminar cliente
function deleteCliente($id) {
    // Verificar que el cliente existe
    $checkSql = "SELECT id, nombre FROM clientes WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Cliente no encontrado']);
        return;
    }
    
    // Verificar si tiene órdenes de compra asociadas
    $checkOrdersSql = "SELECT COUNT(*) as count FROM orden_compra WHERE cliente_id = ?";
    $orderCount = dbFetch($checkOrdersSql, [$id]);
    
    if ($orderCount['count'] > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No se puede eliminar el cliente porque tiene órdenes de compra asociadas']);
        return;
    }
    
    $sql = "DELETE FROM clientes WHERE id = ?";
    dbQuery($sql, [$id]);
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'eliminar_cliente', "Eliminó cliente ID: $id - {$existing['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Cliente eliminado exitosamente'
    ]);
}
?>
