<?php
/**
 * Procesamiento del login para Golvil
 */

// Iniciar sesión
session_start();

// Incluir configuración de la base de datos
require_once '../config/database.php';

// Configurar headers para JSON
header('Content-Type: application/json');

// Verificar si es una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Obtener datos del formulario
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validar datos de entrada
if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Usuario y contraseña son requeridos']);
    exit;
}

try {
    // Buscar usuario en la base de datos
    $sql = "SELECT id, username, password, email, full_name, role, status, created_at 
            FROM users 
            WHERE username = ? AND status = 'active'";
    
    $user = dbFetch($sql, [$username]);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado o inactivo']);
        exit;
    }
    
    // Verificar contraseña
    if (!password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
        exit;
    }
    
    // Generar token de sesión único
    $sessionToken = bin2hex(random_bytes(32));
    
    // Actualizar último login
    $updateSql = "UPDATE users SET 
                   last_login = NOW(), 
                   session_token = ? 
                   WHERE id = ?";
    dbQuery($updateSql, [$sessionToken, $user['id']]);
    
    // Crear sesión
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['session_token'] = $sessionToken;
    $_SESSION['login_time'] = time();
    
    // Registrar el login exitoso
    $logSql = "INSERT INTO login_logs (user_id, ip_address, user_agent, status, created_at) 
                VALUES (?, ?, ?, 'success', NOW())";
    dbQuery($logSql, [
        $user['id'],
        $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ]);
    
    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'message' => 'Inicio de sesión exitoso',
        'redirect' => 'main.php',
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role']
        ]
    ]);
    
} catch (Exception $e) {
    // Log del error (en producción, usar un sistema de logging apropiado)
    error_log("Error en login: " . $e->getMessage());
    
    echo json_encode([
        'success' => false, 
        'message' => 'Error interno del servidor. Por favor, intenta nuevamente.'
    ]);
}
?>
