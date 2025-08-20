<?php
/**
 * Dashboard principal de Golvil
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

// Obtener información del usuario
$currentUser = [
    'id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'],
    'full_name' => $_SESSION['full_name'],
    'email' => $_SESSION['email'],
    'role' => $_SESSION['role']
];

// Obtener estadísticas básicas con manejo de errores
$totalUsers = 0;
$activeUsers = 0;
$todayLogins = 0;
$totalProveedores = 0;
$totalClientes = 0;
$totalTelas = 0;
$totalProductos = 0;
$totalOrdenesCompra = 0;
$totalPreordenesAduana = 0;
$totalServiciosAduana = 0;

try {
    // Verificar que la base de datos esté disponible
    if (function_exists('dbFetch')) {
        $totalUsers = dbFetch("SELECT COUNT(*) as total FROM users")['total'] ?? 0;
        $activeUsers = dbFetch("SELECT COUNT(*) as total FROM users WHERE status = 'active'")['total'] ?? 0;
        $todayLogins = dbFetch("SELECT COUNT(*) as total FROM login_logs WHERE DATE(created_at) = CURDATE() AND status = 'success'")['total'] ?? 0;
        
        // Estadísticas de los módulos de mantenimiento
        $totalProveedores = dbFetch("SELECT COUNT(*) as total FROM proveedores")['total'] ?? 0;
        $totalClientes = dbFetch("SELECT COUNT(*) as total FROM clientes")['total'] ?? 0;
        $totalTelas = dbFetch("SELECT COUNT(*) as total FROM telas")['total'] ?? 0;
        $totalProductos = dbFetch("SELECT COUNT(*) as total FROM productos")['total'] ?? 0;
        
        // Estadísticas de los módulos de gastos
        $totalOrdenesCompra = dbFetch("SELECT COUNT(*) as total FROM orden_compra")['total'] ?? 0;
        $totalPreordenesAduana = 0; // Por ahora en 0 ya que la tabla no existe aún
        $totalServiciosAduana = 0; // Por ahora en 0 ya que la tabla no existe aún
    }
} catch (Exception $e) {
    // Log del error pero continuar
    error_log("Error obteniendo estadísticas: " . $e->getMessage());
    $totalUsers = 0;
    $activeUsers = 0;
    $todayLogins = 0;
    $totalProveedores = 0;
    $totalClientes = 0;
    $totalTelas = 0;
    $totalProductos = 0;
    $totalOrdenesCompra = 0;
    $totalPreordenesAduana = 0;
    $totalServiciosAduana = 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Golvil</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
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
            
            <!-- Contenido del dashboard -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0">Dashboard</h1>
                            <span class="text-muted">Bienvenido, <?php echo htmlspecialchars($currentUser['full_name']); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Tarjetas de estadísticas -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total de Usuarios
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalUsers; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Usuarios Activos
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $activeUsers; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Logins Hoy
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $todayLogins; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-sign-in-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Tu Rol
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo ucfirst($currentUser['role']); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tarjetas de módulos de mantenimiento -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            Proveedores
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalProveedores; ?></div>
                                        <div class="text-xs text-muted">Total registrados</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-truck fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-secondary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                            Clientes
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalClientes; ?></div>
                                        <div class="text-xs text-muted">Total registrados</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-building fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-dark shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                            Telas
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalTelas; ?></div>
                                        <div class="text-xs text-muted">Total registradas</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-tshirt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Productos
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalProductos; ?></div>
                                        <div class="text-xs text-muted">Total registrados</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-box fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tarjetas de módulos de gastos -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Ordenes de Compra
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalOrdenesCompra; ?></div>
                                        <div class="text-xs text-muted">Total registradas</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Preorden Aduana
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalPreordenesAduana; ?></div>
                                        <div class="text-xs text-muted">En desarrollo</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-ship fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Servicios Aduana
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalServiciosAduana; ?></div>
                                        <div class="text-xs text-muted">En desarrollo</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-passport fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Gastos
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalOrdenesCompra + $totalPreordenesAduana + $totalServiciosAduana; ?></div>
                                        <div class="text-xs text-muted">Módulos activos</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Gráfico de actividad reciente -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Actividad Reciente del Sistema</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="activityTable">
                                        <thead>
                                            <tr>
                                                <th>Usuario</th>
                                                <th>Acción</th>
                                                <th>IP</th>
                                                <th>Fecha</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            try {
                                                if (function_exists('dbFetchAll')) {
                                                    $recentActivity = dbFetchAll("
                                                        SELECT u.username, ll.status, ll.ip_address, ll.created_at
                                                        FROM login_logs ll
                                                        JOIN users u ON ll.user_id = u.id
                                                        ORDER BY ll.created_at DESC
                                                        LIMIT 10
                                                    ");
                                                    
                                                    if ($recentActivity && count($recentActivity) > 0) {
                                                        foreach ($recentActivity as $activity) {
                                                            $statusClass = $activity['status'] === 'success' ? 'text-success' : 'text-danger';
                                                            $statusIcon = $activity['status'] === 'success' ? 'fa-check-circle' : 'fa-times-circle';
                                                            echo "<tr>";
                                                            echo "<td>" . htmlspecialchars($activity['username']) . "</td>";
                                                            echo "<td><i class='fas {$statusIcon} {$statusClass}'></i> " . ucfirst($activity['status']) . "</td>";
                                                            echo "<td>" . htmlspecialchars($activity['ip_address']) . "</td>";
                                                            echo "<td>" . date('d/m/Y H:i', strtotime($activity['created_at'])) . "</td>";
                                                            echo "</tr>";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='4' class='text-center text-muted'>No hay actividad reciente</td></tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='4' class='text-center text-muted'>Base de datos no disponible</td></tr>";
                                                }
                                            } catch (Exception $e) {
                                                echo "<tr><td colspan='4' class='text-center text-muted'>Error al cargar actividad: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información de módulos de mantenimiento -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4 modules-summary">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Resumen de Módulos de Mantenimiento</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-primary mb-3">
                                            <i class="fas fa-truck me-2"></i>Proveedores
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Total:</strong> <?php echo $totalProveedores; ?> proveedores registrados
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Gestiona la información de proveedores, contactos y servicios</small>
                                        </p>
                                        <a href="proveedores.php" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-cog me-1"></i>Gestionar Proveedores
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="text-secondary mb-3">
                                            <i class="fas fa-building me-2"></i>Clientes
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Total:</strong> <?php echo $totalClientes; ?> clientes registrados
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Administra la base de datos de clientes y sus preferencias</small>
                                        </p>
                                        <a href="clientes.php" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-cog me-1"></i>Gestionar Clientes
                                        </a>
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-dark mb-3">
                                            <i class="fas fa-tshirt me-2"></i>Telas
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Total:</strong> <?php echo $totalTelas; ?> telas registradas
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Controla el inventario de telas y materiales disponibles</small>
                                        </p>
                                        <a href="telas.php" class="btn btn-sm btn-outline-dark">
                                            <i class="fas fa-cog me-1"></i>Gestionar Telas
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="text-info mb-3">
                                            <i class="fas fa-box me-2"></i>Productos Terminados
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Total:</strong> <?php echo $totalProductos; ?> productos registrados
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Administra el catálogo de productos terminados</small>
                                        </p>
                                        <a href="productos.php" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-cog me-1"></i>Gestionar Productos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información de módulos de gastos -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4 modules-summary">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Resumen de Módulos de Gastos</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-warning mb-3">
                                            <i class="fas fa-shopping-cart me-2"></i>Orden de Compra
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Total:</strong> <?php echo $totalOrdenesCompra; ?> órdenes registradas
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Gestiona las órdenes de compra y sus costos asociados</small>
                                        </p>
                                        <a href="orden_compra.php" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-cog me-1"></i>Gestionar Órdenes
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="text-primary mb-3">
                                            <i class="fas fa-ship me-2"></i>Preorden Aduana
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Estado:</strong> En desarrollo
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Gestiona preórdenes y trámites aduaneros</small>
                                        </p>
                                        <a href="preorden_aduanas.php" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>Ver Módulo
                                        </a>
                                    </div>
                                </div>
                                
                                <hr class="my-4">
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-success mb-3">
                                            <i class="fas fa-passport me-2"></i>Servicios Aduana
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Estado:</strong> En desarrollo
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Administra servicios y agentes aduaneros</small>
                                        </p>
                                        <a href="servicios_aduanas.php" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-eye me-1"></i>Ver Módulo
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="text-info mb-3">
                                            <i class="fas fa-money-bill-wave me-2"></i>Control de Gastos
                                        </h6>
                                        <p class="text-muted mb-2">
                                            <strong>Total Módulos:</strong> 3 módulos de gastos
                                        </p>
                                        <p class="text-muted mb-3">
                                            <small>Sistema integrado para control de costos operativos</small>
                                        </p>
                                        <div class="d-flex gap-2">
                                            <a href="orden_compra.php" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-chart-pie me-1"></i>Dashboard
                                            </a>
                                        </div>
                                    </div>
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
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Scripts personalizados -->
    <script src="assets/js/dashboard.js"></script>
</body>
</html>
