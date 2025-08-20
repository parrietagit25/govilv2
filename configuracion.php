<?php
/**
 * Página de Configuración - Golvil
 * Estado: En Construcción
 */

// Iniciar sesión
session_start();

// Habilitar reporte de errores para desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir funciones de utilidad
require_once 'includes/functions.php';

// Verificar si el usuario está autenticado
requireLogin();

// Verificar si el usuario es administrador
if (!isAdmin()) {
    header('Location: main.php');
    exit();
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
    <title>Configuración - Golvil</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Estilos personalizados -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Contenido principal -->
        <div class="main-content">
            <!-- Header -->
            <?php include 'includes/header.php'; ?>
            
            <!-- Contenido de la página -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0">
                                <i class="fas fa-cog text-primary me-2"></i>Configuración del Sistema
                            </h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="main.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Configuración</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                
                <!-- Mensaje de En Construcción -->
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="card shadow-lg border-0">
                            <div class="card-body text-center py-5">
                                <div class="construction-icon mb-4">
                                    <i class="fas fa-hard-hat fa-5x text-warning"></i>
                                </div>
                                
                                <h2 class="text-primary mb-3">🚧 En Construcción 🚧</h2>
                                
                                <p class="lead text-muted mb-4">
                                    La sección de <strong>Configuración del Sistema</strong> está siendo desarrollada.
                                </p>
                                
                                <div class="row text-start mb-4">
                                    <div class="col-md-6">
                                        <h5 class="text-info mb-3">
                                            <i class="fas fa-list-check me-2"></i>Funcionalidades Planificadas:
                                        </h5>
                                        <ul class="text-muted">
                                            <li>Configuración de parámetros del sistema</li>
                                            <li>Gestión de roles y permisos</li>
                                            <li>Configuración de base de datos</li>
                                            <li>Configuración de correo electrónico</li>
                                            <li>Respaldo y restauración</li>
                                            <li>Logs del sistema</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h5 class="text-success mb-3">
                                            <i class="fas fa-clock me-2"></i>Estado del Desarrollo:
                                        </h5>
                                        <div class="progress mb-3" style="height: 25px;">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" 
                                                 role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                25% Completado
                                            </div>
                                        </div>
                                        <p class="text-muted small">
                                            <i class="fas fa-calendar me-1"></i>
                                            Estimado de finalización: <strong>Próximamente</strong>
                                        </p>
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                
                                <div class="d-flex justify-content-center gap-3">
                                    <a href="main.php" class="btn btn-primary">
                                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                                    </a>
                                    <button class="btn btn-outline-secondary" onclick="window.history.back()">
                                        <i class="fas fa-undo me-2"></i>Volver Atrás
                                    </button>
                                </div>
                                
                                <div class="mt-4">
                                    <p class="text-muted small">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Para consultas sobre esta funcionalidad, contacta al administrador del sistema.
                                    </p>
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
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Scripts personalizados -->
    <script src="assets/js/dashboard.js"></script>
</body>
</html>
