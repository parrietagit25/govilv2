<?php
/**
 * Instalación Completa de Golvil
 * Este script crea todas las tablas necesarias para el funcionamiento completo
 */

// Habilitar reporte de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Instalación Completa - Golvil</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        .info { color: #17a2b8; font-weight: bold; }
        .step { background: #f8f9fa; padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 4px solid #007bff; }
        .step h3 { margin-top: 0; color: #007bff; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 3px; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #1e7e34; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🚀 Instalación Completa de Golvil</h1>";

// Verificar si ya está instalado
if (file_exists('config/database.php')) {
    echo "<div class='step'>
            <h3>📋 Verificación de Instalación</h3>
            <p class='info'>✅ El archivo de configuración ya existe.</p>
            <p>¿Deseas continuar con la instalación completa de las tablas?</p>
            <a href='?force=1' class='btn btn-success'>Sí, Continuar</a>
            <a href='main.php' class='btn'>Ir al Dashboard</a>
          </div>";
    
    if (!isset($_GET['force'])) {
        echo "</div></body></html>";
        exit;
    }
}

echo "<div class='step'>
        <h3>🔧 Paso 1: Verificación del Sistema</h3>";

// Verificar PHP
$phpVersion = phpversion();
echo "<p><strong>Versión de PHP:</strong> <span class='" . (version_compare($phpVersion, '7.4.0') >= 0 ? 'success' : 'error') . "'>$phpVersion</span></p>";

// Verificar extensiones
$requiredExtensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
$missingExtensions = [];

foreach ($requiredExtensions as $ext) {
    if (!extension_loaded($ext)) {
        $missingExtensions[] = $ext;
    }
}

if (empty($missingExtensions)) {
    echo "<p class='success'>✅ Todas las extensiones requeridas están disponibles</p>";
} else {
    echo "<p class='error'>❌ Extensiones faltantes: " . implode(', ', $missingExtensions) . "</p>";
    echo "</div></div></body></html>";
    exit;
}

echo "</div>";

echo "<div class='step'>
        <h3>🗄️ Paso 2: Configuración de Base de Datos</h3>";

// Formulario de configuración
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbName = $_POST['db_name'] ?? 'golvil_db';
    $dbUser = $_POST['db_user'] ?? 'root';
    $dbPass = $_POST['db_pass'] ?? '';
    $dbPort = $_POST['db_port'] ?? '3306';
    
    // Probar conexión
    try {
        $dsn = "mysql:host=$dbHost;port=$dbPort;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "<p class='success'>✅ Conexión exitosa a MySQL</p>";
        
        // Crear base de datos si no existe
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<p class='success'>✅ Base de datos '$dbName' creada/verificada</p>";
        
        // Seleccionar la base de datos
        $pdo->exec("USE `$dbName`");
        
        // Crear archivo de configuración
        $configContent = "<?php
/**
 * Configuración de Base de Datos para Golvil
 * Archivo generado automáticamente por install_complete.php
 */

// Configuración de la base de datos
define('DB_HOST', '$dbHost');
define('DB_NAME', '$dbName');
define('DB_USER', '$dbUser');
define('DB_PASS', '$dbPass');
define('DB_PORT', '$dbPort');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'Golvil');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://' . \$_SERVER['HTTP_HOST'] . dirname(\$_SERVER['REQUEST_URI']));
define('HASH_COST', 12); // Costo para password_hash()

// Clase Database (Singleton)
class Database {
    private static \$instance = null;
    private \$pdo;
    
    private function __construct() {
        try {
            \$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            \$this->pdo = new PDO(\$dsn, DB_USER, DB_PASS);
            \$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            \$this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException \$e) {
            die('Error de conexión: ' . \$e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::\$instance === null) {
            self::\$instance = new self();
        }
        return self::\$instance;
    }
    
    public function getPdo() {
        return \$this->pdo;
    }
    
    public function query(\$sql, \$params = []) {
        \$stmt = \$this->pdo->prepare(\$sql);
        \$stmt->execute(\$params);
        return \$stmt;
    }
    
    public function fetch(\$sql, \$params = []) {
        \$stmt = \$this->query(\$sql, \$params);
        return \$stmt->fetch();
    }
    
    public function fetchAll(\$sql, \$params = []) {
        \$stmt = \$this->query(\$sql, \$params);
        return \$stmt->fetchAll();
    }
    
    public function lastInsertId() {
        return \$this->pdo->lastInsertId();
    }
}

// Funciones helper para compatibilidad
function getDB() {
    return Database::getInstance();
}

function dbQuery(\$sql, \$params = []) {
    return Database::getInstance()->query(\$sql, \$params);
}

function dbFetch(\$sql, \$params = []) {
    return Database::getInstance()->fetch(\$sql, \$params);
}

function dbFetchAll(\$sql, \$params = []) {
    return Database::getInstance()->fetchAll(\$sql, \$params);
}

function dbLastInsertId() {
    return Database::getInstance()->lastInsertId();
}
?>";
        
        // Crear directorio config si no existe
        if (!is_dir('config')) {
            mkdir('config', 0755, true);
        }
        
        file_put_contents('config/database.php', $configContent);
        echo "<p class='success'>✅ Archivo de configuración creado</p>";
        
        // Crear tablas
        echo "<div class='step'>
                <h3>🏗️ Paso 3: Creación de Tablas</h3>";
        
        // Tabla users
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('admin', 'user', 'manager') DEFAULT 'user',
            status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
            profile_image VARCHAR(255) DEFAULT NULL,
            phone VARCHAR(20) DEFAULT NULL,
            address TEXT DEFAULT NULL,
            session_token VARCHAR(64) DEFAULT NULL,
            last_login DATETIME DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            
            INDEX idx_username (username),
            INDEX idx_email (email),
            INDEX idx_status (status),
            INDEX idx_role (role),
            INDEX idx_created_at (created_at),
            INDEX idx_updated_at (updated_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "<p class='success'>✅ Tabla 'users' creada</p>";
        
        // Tabla login_logs
        $sql = "CREATE TABLE IF NOT EXISTS login_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            ip_address VARCHAR(45) NOT NULL,
            user_agent TEXT DEFAULT NULL,
            status ENUM('success', 'failed', 'blocked') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_status (status),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "<p class='success'>✅ Tabla 'login_logs' creada</p>";
        
        // Tabla user_sessions
        $sql = "CREATE TABLE IF NOT EXISTS user_sessions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            session_id VARCHAR(128) UNIQUE NOT NULL,
            ip_address VARCHAR(45) NOT NULL,
            user_agent TEXT DEFAULT NULL,
            last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_session_id (session_id),
            INDEX idx_last_activity (last_activity)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "<p class='success'>✅ Tabla 'user_sessions' creada</p>";
        
        // Tabla system_config
        $sql = "CREATE TABLE IF NOT EXISTS system_config (
            id INT AUTO_INCREMENT PRIMARY KEY,
            config_key VARCHAR(100) UNIQUE NOT NULL,
            config_value TEXT DEFAULT NULL,
            description TEXT DEFAULT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "<p class='success'>✅ Tabla 'system_config' creada</p>";
        
        // Tabla user_activity_log
        $sql = "CREATE TABLE IF NOT EXISTS user_activity_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            action VARCHAR(100) NOT NULL,
            details TEXT DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT NULL,
            user_agent TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_action (action),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "<p class='success'>✅ Tabla 'user_activity_log' creada</p>";
        
        // Insertar datos iniciales
        echo "<div class='step'>
                <h3>📊 Paso 4: Datos Iniciales</h3>";
        
        // Verificar si ya existe el usuario admin
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $adminExists = $stmt->fetchColumn() > 0;
        
        if (!$adminExists) {
            // Insertar usuario administrador
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT, ['cost' => 12]);
            $sql = "INSERT INTO users (username, password, email, full_name, role, status) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['admin', $adminPassword, 'admin@golvil.com', 'Administrador del Sistema', 'admin', 'active']);
            
            echo "<p class='success'>✅ Usuario administrador creado</p>";
            echo "<p><strong>Credenciales por defecto:</strong></p>";
            echo "<ul>";
            echo "<li><strong>Usuario:</strong> admin</li>";
            echo "<li><strong>Contraseña:</strong> admin123</li>";
            echo "</ul>";
        } else {
            echo "<p class='info'>ℹ️ Usuario administrador ya existe</p>";
        }
        
        // Insertar configuración del sistema
        $configs = [
            ['app_name', 'Golvil', 'Nombre de la aplicación'],
            ['app_version', '1.0.0', 'Versión de la aplicación'],
            ['maintenance_mode', 'false', 'Modo mantenimiento'],
            ['session_timeout', '3600', 'Tiempo de sesión en segundos'],
            ['max_login_attempts', '5', 'Máximo intentos de login'],
            ['password_min_length', '6', 'Longitud mínima de contraseña']
        ];
        
        foreach ($configs as $config) {
            $sql = "INSERT IGNORE INTO system_config (config_key, config_value, description) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($config);
        }
        
        echo "<p class='success'>✅ Configuración del sistema insertada</p>";
        
        echo "</div>";
        
        echo "<div class='step'>
                <h3>🎉 Instalación Completada</h3>
                <p class='success'>¡Golvil ha sido instalado exitosamente!</p>
                <p>Ahora puedes:</p>
                <ul>
                    <li><a href='index.php' class='btn btn-success'>🚀 Ir al Login</a></li>
                    <li><a href='main.php' class='btn'>📊 Ir al Dashboard</a></li>
                    <li><a href='usuarios.php' class='btn'>👥 Gestionar Usuarios</a></li>
                </ul>
                <p><strong>Nota:</strong> Recuerda eliminar este archivo de instalación por seguridad.</p>
              </div>";
        
    } catch (PDOException $e) {
        echo "<p class='error'>❌ Error de conexión: " . $e->getMessage() . "</p>";
        echo "<p>Verifica que:</p>";
        echo "<ul>";
        echo "<li>MySQL esté ejecutándose</li>";
        echo "<li>Las credenciales sean correctas</li>";
        echo "<li>El usuario tenga permisos para crear bases de datos</li>";
        echo "</ul>";
    }
} else {
    // Mostrar formulario
    echo "<form method='POST' action=''>
            <div style='margin-bottom: 15px;'>
                <label><strong>Host de MySQL:</strong></label><br>
                <input type='text' name='db_host' value='localhost' required style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px;'>
            </div>
            
            <div style='margin-bottom: 15px;'>
                <label><strong>Puerto MySQL:</strong></label><br>
                <input type='number' name='db_port' value='3306' required style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px;'>
            </div>
            
            <div style='margin-bottom: 15px;'>
                <label><strong>Nombre de la Base de Datos:</strong></label><br>
                <input type='text' name='db_name' value='golvil_db' required style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px;'>
            </div>
            
            <div style='margin-bottom: 15px;'>
                <label><strong>Usuario MySQL:</strong></label><br>
                <input type='text' name='db_user' value='root' required style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px;'>
            </div>
            
            <div style='margin-bottom: 15px;'>
                <label><strong>Contraseña MySQL:</strong></label><br>
                <input type='password' name='db_pass' style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px;'>
            </div>
            
            <button type='submit' class='btn btn-success'>🚀 Instalar Golvil</button>
          </form>";
}

echo "</div></body></html>";
?>
