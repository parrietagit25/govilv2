<!-- Header -->
<header class="header">
    <div class="header-content">
        <div class="header-left">
            <button id="sidebarToggle" class="btn btn-link sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <nav class="breadcrumb-nav" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="main.php">Inicio</a>
                    </li>
                    <?php
                    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
                    $pageTitles = [
                        'main' => 'Dashboard',
                        'usuarios' => 'Gestión de Usuarios',
                        'configuracion' => 'Configuración',
                        'reportes' => 'Reportes',
                        'perfil' => 'Mi Perfil'
                    ];
                    
                    if (isset($pageTitles[$currentPage])) {
                        echo '<li class="breadcrumb-item active" aria-current="page">' . $pageTitles[$currentPage] . '</li>';
                    }
                    ?>
                </ol>
            </nav>
        </div>
        
        <div class="header-right">
            <div class="header-actions">
                <!-- Notificaciones -->
                <div class="dropdown">
                    <button class="btn btn-link position-relative" type="button" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            3
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
                        <li><h6 class="dropdown-header">Notificaciones</h6></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-plus text-success me-2"></i>Nuevo usuario registrado</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Intento de login fallido</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-info-circle text-info me-2"></i>Sistema actualizado</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center" href="#">Ver todas</a></li>
                    </ul>
                </div>
                
                <!-- Usuario -->
                <div class="dropdown">
                    <button class="btn btn-link d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="header-user-avatar me-2">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="header-user-info d-none d-md-block">
                            <div class="header-user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                            <div class="header-user-role"><?php echo ucfirst($_SESSION['role']); ?></div>
                        </div>
                        <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i>Mi Perfil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
