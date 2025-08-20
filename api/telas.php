<?php
/**
 * API de Telas para Golvil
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

// Verificar permisos (solo admin puede gestionar telas)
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
                getTela($_GET['id']);
            } else {
                getTelas();
            }
            break;
            
        case 'POST':
            createTela();
            break;
            
        case 'PUT':
            if (isset($_GET['id'])) {
                updateTela($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de tela requerido']);
            }
            break;
            
        case 'DELETE':
            if (isset($_GET['id'])) {
                deleteTela($_GET['id']);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID de tela requerido']);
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

// Obtener todas las telas
function getTelas() {
    $sql = "SELECT id, descripcion as nombre, descripcion, 0 as precio, 0 as stock, stat as status, fecha_log as fecha_registro FROM telas ORDER BY descripcion";
    $telas = dbFetchAll($sql);
    
    echo json_encode([
        'success' => true,
        'telas' => $telas
    ]);
}

// Obtener una tela específica
function getTela($id) {
    $sql = "SELECT id, descripcion as nombre, descripcion, 0 as precio, 0 as stock, stat as status, fecha_log as fecha_registro FROM telas WHERE id = ?";
    $tela = dbFetch($sql, [$id]);
    
    if (!$tela) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Tela no encontrada']);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'tela' => $tela
    ]);
}

// Crear nueva tela
function createTela() {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    $sql = "INSERT INTO telas (descripcion, stat) VALUES (?, ?)";
    
    dbQuery($sql, [
        $data['nombre'],
        $data['status']
    ]);
    
    $telaId = dbLastInsertId();
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'crear_tela', "Creó tela ID: $telaId - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Tela creada exitosamente',
        'tela_id' => $telaId
    ]);
}

// Actualizar tela existente
function updateTela($id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre']) || !isset($data['status'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nombre y estado son requeridos']);
        return;
    }
    
    // Verificar que la tela existe
    $checkSql = "SELECT id FROM telas WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Tela no encontrada']);
        return;
    }
    
    $sql = "UPDATE telas SET descripcion = ?, stat = ? WHERE id = ?";
    
    dbQuery($sql, [
        $data['nombre'],
        $data['status'],
        $id
    ]);
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'actualizar_tela', "Actualizó tela ID: $id - {$data['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Tela actualizada exitosamente'
    ]);
}

// Eliminar tela
function deleteTela($id) {
    // Verificar que la tela existe
    $checkSql = "SELECT id, nombre FROM telas WHERE id = ?";
    $existing = dbFetch($checkSql, [$id]);
    
    if (!$existing) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Tela no encontrada']);
        return;
    }
    
    // Verificar si tiene órdenes de compra asociadas
    $checkOrdersSql = "SELECT COUNT(*) as count FROM orden_productos WHERE tela_id = ?";
    $orderCount = dbFetch($checkOrdersSql, [$id]);
    
    if ($orderCount['count'] > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No se puede eliminar la tela porque tiene órdenes de compra asociadas']);
        return;
    }
    
    $sql = "DELETE FROM telas WHERE id = ?";
    dbQuery($sql, [$id]);
    
    // Log de actividad
    logUserActivity($_SESSION['user_id'], 'eliminar_tela', "Eliminó tela ID: $id - {$existing['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => 'Tela eliminada exitosamente'
    ]);
}
?>
