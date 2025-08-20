<?php
/**
 * Cierre de sesión para Golvil
 */

// Iniciar sesión
session_start();

// Incluir funciones de utilidad
require_once '../includes/functions.php';

// Registrar la actividad de logout si el usuario está autenticado
if (isLoggedIn()) {
    logUserActivity($_SESSION['user_id'], 'logout', 'Cierre de sesión exitoso');
    
    // Limpiar token de sesión en la base de datos
    try {
        $sql = "UPDATE users SET session_token = NULL WHERE id = ?";
        dbQuery($sql, [$_SESSION['user_id']]);
    } catch (Exception $e) {
        // Log del error pero continuar con el logout
        error_log("Error clearing session token: " . $e->getMessage());
    }
}

// Destruir todas las variables de sesión
$_SESSION = array();

// Si se usa cookie de sesión, destruirla
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Redirigir al login
header('Location: ../index.php?logout=success');
exit;
?>
