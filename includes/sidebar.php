<!-- Sidebar -->
<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center">
            <img src="img/logo.png" alt="Golvil Logo" class="sidebar-logo me-2">
            <h3 class="sidebar-title mb-0">Golvil</h3>
        </div>
        <button id="sidebarCollapse" class="btn btn-link d-md-none">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    
    <div class="sidebar-user">
        <div class="sidebar-user-info">
            <div class="sidebar-user-avatar">
                <i class="fas fa-user-circle fa-2x"></i>
            </div>
            <div class="sidebar-user-details">
                <div class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                <div class="sidebar-user-role"><?php echo ucfirst($_SESSION['role']); ?></div>
            </div>
        </div>
    </div>
    
    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a href="main.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'main.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt sidebar-icon"></i>
                <span class="sidebar-text">Dashboard</span>
            </a>
        </li>
        
                 <li class="sidebar-item">
             <a href="usuarios.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : ''; ?>">
                 <i class="fas fa-users sidebar-icon"></i>
                 <span class="sidebar-text">Usuarios</span>
             </a>
         </li>
         
         <!-- Menú de Mantenimiento -->
         <li class="sidebar-item">
             <a href="#" class="sidebar-link" data-bs-toggle="collapse" data-bs-target="#mantenimientoSubmenu" aria-expanded="false">
                 <i class="fas fa-tools sidebar-icon"></i>
                 <span class="sidebar-text">Mantenimiento</span>
                 <i class="fas fa-chevron-down sidebar-arrow ms-auto"></i>
             </a>
             <ul class="collapse sidebar-submenu" id="mantenimientoSubmenu">
                 <li class="sidebar-subitem">
                     <a href="proveedores.php" class="sidebar-sublink <?php echo basename($_SERVER['PHP_SELF']) == 'proveedores.php' ? 'active' : ''; ?>">
                         <i class="fas fa-truck sidebar-icon"></i>
                         <span class="sidebar-text">Proveedores</span>
                     </a>
                 </li>
                 <li class="sidebar-subitem">
                     <a href="clientes.php" class="sidebar-sublink <?php echo basename($_SERVER['PHP_SELF']) == 'clientes.php' ? 'active' : ''; ?>">
                         <i class="fas fa-building sidebar-icon"></i>
                         <span class="sidebar-text">Clientes</span>
                     </a>
                 </li>
                 <li class="sidebar-subitem">
                     <a href="telas.php" class="sidebar-sublink <?php echo basename($_SERVER['PHP_SELF']) == 'telas.php' ? 'active' : ''; ?>">
                         <i class="fas fa-tshirt sidebar-icon"></i>
                         <span class="sidebar-text">Telas</span>
                     </a>
                 </li>
                 <li class="sidebar-subitem">
                     <a href="productos.php" class="sidebar-sublink <?php echo basename($_SERVER['PHP_SELF']) == 'productos.php' ? 'active' : ''; ?>">
                         <i class="fas fa-box sidebar-icon"></i>
                         <span class="sidebar-text">Productos Terminados</span>
                     </a>
                 </li>
             </ul>
         </li>
         
         <!-- <li class="sidebar-item">
             <a href="orden_compra.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'orden_compra.php' ? 'active' : ''; ?>">
                 <i class="fas fa-shopping-cart sidebar-icon"></i>
                 <span class="sidebar-text">Orden de Compra</span>
             </a>
         </li> -->
         
         <!-- Menú de Gastos -->
         <li class="sidebar-item">
             <a href="#" class="sidebar-link" data-bs-toggle="collapse" data-bs-target="#gastosSubmenu" aria-expanded="false">
                 <i class="fas fa-money-bill-wave sidebar-icon"></i>
                 <span class="sidebar-text">Gastos</span>
                 <i class="fas fa-chevron-down sidebar-arrow ms-auto"></i>
             </a>
             <ul class="collapse sidebar-submenu" id="gastosSubmenu">
                 <li class="sidebar-subitem">
                     <a href="orden_compra.php" class="sidebar-sublink <?php echo basename($_SERVER['PHP_SELF']) == 'orden_compra.php' ? 'active' : ''; ?>">
                         <i class="fas fa-shopping-cart sidebar-icon"></i>
                         <span class="sidebar-text">Orden de Compra</span>
                     </a>
                 </li>
                 <li class="sidebar-subitem">
                     <a href="preorden_aduanas.php" class="sidebar-sublink <?php echo basename($_SERVER['PHP_SELF']) == 'preorden_aduanas.php' ? 'active' : ''; ?>">
                         <i class="fas fa-ship sidebar-icon"></i>
                         <span class="sidebar-text">Preorden Aduana</span>
                     </a>
                 </li>
                 <li class="sidebar-subitem">
                     <a href="servicios_aduanas.php" class="sidebar-sublink <?php echo basename($_SERVER['PHP_SELF']) == 'servicios_aduanas.php' ? 'active' : ''; ?>">
                         <i class="fas fa-passport sidebar-icon"></i>
                         <span class="sidebar-text">Servicios Aduana</span>
                     </a>
                 </li>
             </ul>
         </li>
           
           <?php if (isAdmin()): ?>
        <li class="sidebar-item">
            <a href="configuracion.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'configuracion.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog sidebar-icon"></i>
                <span class="sidebar-text">Configuración</span>
            </a>
        </li>
        
        <li class="sidebar-item">
            <a href="reportes.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'reportes.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar sidebar-icon"></i>
                <span class="sidebar-text">Reportes</span>
            </a>
        </li>
        <?php endif; ?>
        
        <li class="sidebar-divider"></li>
        
        <li class="sidebar-item">
            <a href="perfil.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'perfil.php' ? 'active' : ''; ?>">
                <i class="fas fa-user sidebar-icon"></i>
                <span class="sidebar-text">Mi Perfil</span>
            </a>
        </li>
        
        <li class="sidebar-item">
            <a href="auth/logout.php" class="sidebar-link sidebar-link-danger">
                <i class="fas fa-sign-out-alt sidebar-icon"></i>
                <span class="sidebar-text">Cerrar Sesión</span>
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <div class="sidebar-version">
            <small class="text-muted">v1.0.0</small>
        </div>
    </div>
</nav>

<!-- Overlay para móviles -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
