<?php
/**
 * API para gestión de usuarios - Golvil
 */

// Iniciar sesión
session_start();

// Incluir funciones de utilidad
require_once '../includes/functions.php';

// Verificar si el usuario está autenticado
requireLogin();

// Verificar si tiene permisos para gestionar usuarios
if (!hasRole(['admin', 'manager'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

// Configurar headers para JSON
header('Content-Type: application/json');

// Obtener método HTTP
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGet();
            break;
        case 'POST':
            handlePost();
            break;
        case 'PUT':
            handlePut();
            break;
        case 'DELETE':
            handleDelete();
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
 * Manejar solicitudes GET
 */
function handleGet() {
    $userId = $_GET['id'] ?? null;
    
    if ($userId) {
        // Obtener usuario específico
        $user = dbFetch("
            SELECT id, username, email, full_name, role, status, profile_image, phone, address, last_login, created_at, updated_at
            FROM users 
            WHERE id = ?
        ", [$userId]);
        
        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
            return;
        }
        
        echo json_encode(['success' => true, 'user' => $user]);
    } else {
        // Obtener todos los usuarios
        $users = dbFetchAll("
            SELECT id, username, email, full_name, role, status, profile_image, phone, address, last_login, created_at, updated_at
            FROM users 
            ORDER BY created_at DESC
        ");
        
        echo json_encode(['success' => true, 'users' => $users]);
    }
}

/**
 * Manejar solicitudes POST (crear usuario)
 */
function handlePost() {
    // Obtener datos del cuerpo de la solicitud
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        return;
    }
    
    // Validar datos requeridos
    $required = ['username', 'email', 'full_name', 'role', 'status', 'password'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Campo requerido: $field"]);
            return;
        }
    }
    
    // Validar email único
    $existingUser = dbFetch("SELECT id FROM users WHERE email = ?", [$input['email']]);
    if ($existingUser) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'El email ya está registrado']);
        return;
    }
    
    // Validar username único
    $existingUser = dbFetch("SELECT id FROM users WHERE username = ?", [$input['username']]);
    if ($existingUser) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya está en uso']);
        return;
    }
    
    // Hash de la contraseña
    $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT, ['cost' => HASH_COST]);
    
    // Insertar usuario
    $sql = "INSERT INTO users (username, email, full_name, role, status, password, phone, address, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    dbQuery($sql, [
        $input['username'],
        $input['email'],
        $input['full_name'],
        $input['role'],
        $input['status'],
        $hashedPassword,
        $input['phone'] ?? null,
        $input['address'] ?? null
    ]);
    
    $userId = dbLastInsertId();
    
    // Registrar actividad
    logUserActivity($_SESSION['user_id'], 'create_user', "Usuario creado: {$input['username']}");
    
    echo json_encode([
        'success' => true, 
        'message' => 'Usuario creado exitosamente',
        'user_id' => $userId
    ]);
}

/**
 * Manejar solicitudes PUT (actualizar usuario)
 */
function handlePut() {
    $userId = $_GET['id'] ?? null;
    
    if (!$userId) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID de usuario requerido']);
        return;
    }
    
    // Verificar que el usuario existe
    $existingUser = dbFetch("SELECT id FROM users WHERE id = ?", [$userId]);
    if (!$existingUser) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        return;
    }
    
    // Obtener datos del cuerpo de la solicitud
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        return;
    }
    
    // Validar datos requeridos
    $required = ['username', 'email', 'full_name', 'role', 'status'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Campo requerido: $field"]);
            return;
        }
    }
    
    // Validar email único (excluyendo el usuario actual)
    $existingUser = dbFetch("SELECT id FROM users WHERE email = ? AND id != ?", [$input['email'], $userId]);
    if ($existingUser) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'El email ya está registrado por otro usuario']);
        return;
    }
    
    // Validar username único (excluyendo el usuario actual)
    $existingUser = dbFetch("SELECT id FROM users WHERE username = ? AND id != ?", [$input['username'], $userId]);
    if ($existingUser) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya está en uso por otro usuario']);
        return;
    }
    
    // Construir consulta de actualización
    $updateFields = [
        'username = ?',
        'email = ?',
        'full_name = ?',
        'role = ?',
        'status = ?',
        'phone = ?',
        'address = ?',
        'updated_at = NOW()'
    ];
    
    $updateValues = [
        $input['username'],
        $input['email'],
        $input['full_name'],
        $input['role'],
        $input['status'],
        $input['phone'] ?? null,
        $input['address'] ?? null
    ];
    
    // Si se proporcionó una nueva contraseña, actualizarla
    if (!empty($input['password'])) {
        $updateFields[] = 'password = ?';
        $updateValues[] = password_hash($input['password'], PASSWORD_DEFAULT, ['cost' => HASH_COST]);
    }
    
    $updateValues[] = $userId; // Para la cláusula WHERE
    
    $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
    
    dbQuery($sql, $updateValues);
    
    // Registrar actividad
    logUserActivity($_SESSION['user_id'], 'update_user', "Usuario actualizado: {$input['username']}");
    
    echo json_encode([
        'success' => true, 
        'message' => 'Usuario actualizado exitosamente'
    ]);
}

/**
 * Manejar solicitudes DELETE (eliminar usuario)
 */
function handleDelete() {
    $userId = $_GET['id'] ?? null;
    
    if (!$userId) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID de usuario requerido']);
        return;
    }
    
    // Verificar que el usuario existe
    $existingUser = dbFetch("SELECT username FROM users WHERE id = ?", [$userId]);
    if (!$existingUser) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        return;
    }
    
    // No permitir eliminar el usuario actual
    if ($userId == $_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No puedes eliminar tu propia cuenta']);
        return;
    }
    
    // Eliminar usuario
    dbQuery("DELETE FROM users WHERE id = ?", [$userId]);
    
    // Registrar actividad
    logUserActivity($_SESSION['user_id'], 'delete_user', "Usuario eliminado: {$existingUser['username']}");
    
    echo json_encode([
        'success' => true, 
        'message' => 'Usuario eliminado exitosamente'
    ]);
}
?>
