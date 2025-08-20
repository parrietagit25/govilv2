<?php
/**
 * Configuración de la base de datos para Golvil
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'golvil_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'Golvil');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/govilv2');

// Configuración de sesión
define('SESSION_NAME', 'golvil_session');
define('SESSION_LIFETIME', 3600); // 1 hora

// Configuración de seguridad
define('HASH_COST', 12); // Costo para password_hash()

/**
 * Clase para la conexión a la base de datos
 */
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new Exception("Error en la consulta: " . $e->getMessage());
        }
    }
    
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    public function commit() {
        return $this->connection->commit();
    }
    
    public function rollback() {
        return $this->connection->rollback();
    }
}

// Función helper para obtener la conexión
function getDB() {
    return Database::getInstance()->getConnection();
}

// Función helper para ejecutar consultas
function dbQuery($sql, $params = []) {
    return Database::getInstance()->query($sql, $params);
}

// Función helper para obtener una fila
function dbFetch($sql, $params = []) {
    return Database::getInstance()->fetch($sql, $params);
}

// Función helper para obtener todas las filas
function dbFetchAll($sql, $params = []) {
    return Database::getInstance()->fetchAll($sql, $params);
}

// Función helper para obtener el último ID insertado
function dbLastInsertId() {
    return Database::getInstance()->lastInsertId();
}
?>
