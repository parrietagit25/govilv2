<?php
/**
 * Funciones de utilidad para Golvil
 */

// Incluir configuración de la base de datos
require_once __DIR__ . '/../config/database.php';

/**
 * Función para verificar si el usuario está autenticado
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Función para verificar si el usuario tiene un rol específico
 */
function hasRole($role) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (is_array($role)) {
        return in_array($_SESSION['role'], $role);
    }
    
    return $_SESSION['role'] === $role;
}

/**
 * Función para verificar si el usuario es administrador
 */
function isAdmin() {
    return hasRole('admin');
}

/**
 * Función para redirigir si no está autenticado
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Función para redirigir si no tiene el rol requerido
 */
function requireRole($role) {
    requireLogin();
    
    if (!hasRole($role)) {
        header('Location: unauthorized.php');
        exit;
    }
}

/**
 * Función para limpiar y validar entrada de datos
 */
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Función para generar token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Función para verificar token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Función para generar contraseña aleatoria
 */
function generateRandomPassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    $password = '';
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    
    return $password;
}

/**
 * Función para formatear fecha
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    if (is_string($date)) {
        $date = new DateTime($date);
    }
    
    return $date->format($format);
}

/**
 * Función para obtener tiempo transcurrido
 */
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) {
        return 'Hace un momento';
    } elseif ($time < 3600) {
        $minutes = round($time / 60);
        return "Hace $minutes minuto" . ($minutes > 1 ? 's' : '');
    } elseif ($time < 86400) {
        $hours = round($time / 3600);
        return "Hace $hours hora" . ($hours > 1 ? 's' : '');
    } elseif ($time < 2592000) {
        $days = round($time / 86400);
        return "Hace $days día" . ($days > 1 ? 's' : '');
    } else {
        return formatDate($datetime, 'd/m/Y');
    }
}

/**
 * Función para validar email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Función para validar URL
 */
function isValidURL($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Función para obtener IP del cliente
 */
function getClientIP() {
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

/**
 * Función para registrar actividad del usuario
 */
function logUserActivity($userId, $action, $details = null) {
    try {
        // Verificar si la tabla existe antes de insertar
        $db = Database::getInstance();
        $result = $db->query("SHOW TABLES LIKE 'user_activity_log'");
        
        if ($result->rowCount() > 0) {
            $sql = "INSERT INTO user_activity_log (user_id, action, details, ip_address, user_agent, created_at) 
                    VALUES (?, ?, ?, ?, ?, NOW())";
            
            dbQuery($sql, [
                $userId,
                $action,
                $details,
                getClientIP(),
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
        } else {
            // Si la tabla no existe, solo log en error_log
            error_log("User Activity: User $userId performed $action - $details");
        }
        
        return true;
    } catch (Exception $e) {
        error_log("Error logging user activity: " . $e->getMessage());
        return false;
    }
}

/**
 * Función para obtener configuración del sistema
 */
function getSystemConfig($key, $default = null) {
    try {
        $sql = "SELECT config_value FROM system_config WHERE config_key = ?";
        $result = dbFetch($sql, [$key]);
        
        return $result ? $result['config_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Función para actualizar configuración del sistema
 */
function updateSystemConfig($key, $value) {
    try {
        $sql = "INSERT INTO system_config (config_key, config_value) VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE config_value = VALUES(config_value)";
        
        dbQuery($sql, [$key, $value]);
        return true;
    } catch (Exception $e) {
        error_log("Error updating system config: " . $e->getMessage());
        return false;
    }
}
?>
