<?php
/**
 * Encriptador de Contraseñas para Golvil
 */

// Habilitar reporte de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Función para encriptar contraseña
function encryptPassword($password, $algorithm = 'bcrypt', $cost = 12) {
    switch ($algorithm) {
        case 'bcrypt':
            return password_hash($password, PASSWORD_BCRYPT, ['cost' => $cost]);
        
        case 'argon2i':
            if (defined('PASSWORD_ARGON2I')) {
                return password_hash($password, PASSWORD_ARGON2I, [
                    'memory_cost' => 65536,
                    'time_cost' => 4,
                    'threads' => 3
                ]);
            } else {
                return 'Argon2i no está disponible en esta versión de PHP';
            }
        
        case 'argon2id':
            if (defined('PASSWORD_ARGON2ID')) {
                return password_hash($password, PASSWORD_ARGON2ID, [
                    'memory_cost' => 65536,
                    'time_cost' => 4,
                    'threads' => 3
                ]);
            } else {
                return 'Argon2id no está disponible en esta versión de PHP';
            }
        
        case 'sha256':
            return hash('sha256', $password);
        
        case 'sha512':
            return hash('sha512', $password);
        
        case 'md5':
            return md5($password);
        
        default:
            return password_hash($password, PASSWORD_DEFAULT);
    }
}

// Función para verificar si un hash es válido
function verifyPassword($password, $hash) {
    // Para bcrypt, argon2i y argon2id
    if (password_verify($password, $hash)) {
        return true;
    }
    
    // Para otros algoritmos, comparar directamente
    $algorithms = ['sha256', 'sha512', 'md5'];
    foreach ($algorithms as $algo) {
        if (hash($algo, $password) === $hash) {
            return true;
        }
    }
    
    return false;
}

// Función para obtener información del hash
function getHashInfo($hash) {
    $info = [
        'algorithm' => 'Desconocido',
        'cost' => 'N/A',
        'length' => strlen($hash),
        'recommended' => false
    ];
    
    if (password_get_info($hash)) {
        $passwordInfo = password_get_info($hash);
        $info['algorithm'] = $passwordInfo['algoName'];
        $info['cost'] = $passwordInfo['options']['cost'] ?? 'N/A';
        $info['recommended'] = in_array($passwordInfo['algo'], [PASSWORD_BCRYPT, PASSWORD_ARGON2I, PASSWORD_ARGON2ID]);
    } else {
        // Detectar algoritmo por longitud
        if (strlen($hash) === 32) {
            $info['algorithm'] = 'MD5';
        } elseif (strlen($hash) === 64) {
            $info['algorithm'] = 'SHA256';
        } elseif (strlen($hash) === 128) {
            $info['algorithm'] = 'SHA512';
        }
    }
    
    return $info;
}

// Procesar formulario
$encryptedPassword = '';
$hashInfo = null;
$verificationResult = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'encrypt';
    
    if ($action === 'encrypt') {
        $password = $_POST['password'] ?? '';
        $algorithm = $_POST['algorithm'] ?? 'bcrypt';
        $cost = (int)($_POST['cost'] ?? 12);
        
        if (empty($password)) {
            $error = 'Por favor, ingresa una contraseña para encriptar.';
        } else {
            $encryptedPassword = encryptPassword($password, $algorithm, $cost);
            if (!str_contains($encryptedPassword, 'no está disponible')) {
                $hashInfo = getHashInfo($encryptedPassword);
            }
        }
    } elseif ($action === 'verify') {
        $password = $_POST['verify_password'] ?? '';
        $hash = $_POST['hash'] ?? '';
        
        if (empty($password) || empty($hash)) {
            $error = 'Por favor, ingresa tanto la contraseña como el hash para verificar.';
        } else {
            $verificationResult = verifyPassword($password, $hash);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encriptador de Contraseñas - Golvil</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
        }
        h2 {
            color: #34495e;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2c3e50;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        .form-control:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .btn {
            background: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover {
            background: #2980b9;
        }
        .btn-primary {
            background: #27ae60;
        }
        .btn-primary:hover {
            background: #229954;
        }
        .btn-secondary {
            background: #95a5a6;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .btn-danger {
            background: #e74c3c;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
        .result-box {
            background: #f8f9fa;
            border: 2px solid #3498db;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
        }
        .hash-text {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin: 15px 0;
            word-break: break-all;
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #bdc3c7;
        }
        .hash-info {
            background: #e8f5e8;
            border: 1px solid #27ae60;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
        .hash-info h4 {
            margin: 0 0 10px 0;
            color: #27ae60;
        }
        .hash-info ul {
            margin: 0;
            padding-left: 20px;
        }
        .verification-result {
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }
        .verification-success {
            background: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
        }
        .verification-failure {
            background: #f8d7da;
            border: 1px solid #dc3545;
            color: #721c24;
        }
        .error-message {
            background: #f8d7da;
            border: 1px solid #dc3545;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
            color: #721c24;
        }
        .tabs {
            display: flex;
            border-bottom: 2px solid #3498db;
            margin-bottom: 20px;
        }
        .tab {
            padding: 12px 24px;
            background: #ecf0f1;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            border-radius: 5px 5px 0 0;
            margin-right: 5px;
        }
        .tab.active {
            background: #3498db;
            color: white;
        }
        .tab:hover {
            background: #bdc3c7;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .algorithm-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
        .algorithm-info h4 {
            margin: 0 0 10px 0;
            color: #856404;
        }
        .back-link {
            text-align: center;
            margin-top: 30px;
        }
        .back-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
        .copy-btn {
            background: #6c5ce7;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
        }
        .copy-btn:hover {
            background: #5f3dc4;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔒 Encriptador de Contraseñas</h1>
        
        <div class="tabs">
            <button class="tab active" onclick="showTab('encrypt')">🔐 Encriptar</button>
            <button class="tab" onclick="showTab('verify')">✅ Verificar</button>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Tab de Encriptación -->
        <div id="encrypt-tab" class="tab-content active">
            <h2>🔐 Encriptar Contraseña</h2>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="encrypt">
                
                <div class="form-group">
                    <label for="password">🔑 Contraseña a encriptar:</label>
                    <input type="password" name="password" id="password" class="form-control" required 
                           placeholder="Ingresa la contraseña que deseas encriptar">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="algorithm">🔧 Algoritmo de encriptación:</label>
                        <select name="algorithm" id="algorithm" class="form-control">
                            <option value="bcrypt">BCrypt (Recomendado)</option>
                            <option value="argon2i">Argon2i (Muy Seguro)</option>
                            <option value="argon2id">Argon2id (Más Seguro)</option>
                            <option value="sha256">SHA-256</option>
                            <option value="sha512">SHA-512</option>
                            <option value="md5">MD5 (No recomendado)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="cost">⚡ Costo (BCrypt):</label>
                        <input type="number" name="cost" id="cost" value="12" min="10" max="15" class="form-control">
                        <small>Mayor costo = más seguro pero más lento</small>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">🚀 Encriptar Contraseña</button>
            </form>
            
            <?php if ($encryptedPassword): ?>
                <h3>🔐 Contraseña Encriptada</h3>
                
                <div class="result-box">
                    <div class="hash-text">
                        <?php echo htmlspecialchars($encryptedPassword); ?>
                        <button class="copy-btn" onclick="copyToClipboard('<?php echo htmlspecialchars($encryptedPassword); ?>')">
                            📋 Copiar
                        </button>
                    </div>
                    
                    <?php if ($hashInfo): ?>
                        <div class="hash-info">
                            <h4>📊 Información del Hash:</h4>
                            <ul>
                                <li><strong>Algoritmo:</strong> <?php echo $hashInfo['algorithm']; ?></li>
                                <li><strong>Costo:</strong> <?php echo $hashInfo['cost']; ?></li>
                                <li><strong>Longitud:</strong> <?php echo $hashInfo['length']; ?> caracteres</li>
                                <li><strong>Recomendado:</strong> <?php echo $hashInfo['recommended'] ? '✅ Sí' : '❌ No'; ?></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="algorithm-info">
                <h4>💡 Información sobre Algoritmos:</h4>
                <ul>
                    <li><strong>BCrypt:</strong> Algoritmo estándar de la industria, muy seguro y configurable</li>
                    <li><strong>Argon2i/Argon2id:</strong> Algoritmos más modernos y seguros, resistentes a ataques con GPU</li>
                    <li><strong>SHA-256/512:</strong> Funciones hash criptográficas, pero no ideales para contraseñas</li>
                    <li><strong>MD5:</strong> Obsoleto y vulnerable, solo para compatibilidad</li>
                </ul>
            </div>
        </div>
        
        <!-- Tab de Verificación -->
        <div id="verify-tab" class="tab-content">
            <h2>✅ Verificar Contraseña</h2>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="verify">
                
                <div class="form-group">
                    <label for="verify_password">🔑 Contraseña en texto plano:</label>
                    <input type="password" name="verify_password" id="verify_password" class="form-control" required
                           placeholder="Ingresa la contraseña original">
                </div>
                
                <div class="form-group">
                    <label for="hash">🔐 Hash encriptado:</label>
                    <textarea name="hash" id="hash" class="form-control" rows="3" required
                              placeholder="Pega aquí el hash encriptado"></textarea>
                </div>
                
                <button type="submit" class="btn btn-secondary">🔍 Verificar Contraseña</button>
            </form>
            
            <?php if ($verificationResult !== null): ?>
                <h3>🔍 Resultado de la Verificación</h3>
                
                <div class="verification-result <?php echo $verificationResult ? 'verification-success' : 'verification-failure'; ?>">
                    <?php if ($verificationResult): ?>
                        ✅ ¡La contraseña coincide con el hash!
                    <?php else: ?>
                        ❌ La contraseña NO coincide con el hash
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="algorithm-info">
                <h4>💡 Cómo usar la verificación:</h4>
                <ul>
                    <li>Ingresa la contraseña original en texto plano</li>
                    <li>Pega el hash encriptado en el campo correspondiente</li>
                    <li>El sistema verificará si la contraseña coincide con el hash</li>
                    <li>Útil para verificar contraseñas existentes o probar hashes</li>
                </ul>
            </div>
        </div>
        
        <div class="back-link">
            <a href="main.php">← Volver al Dashboard</a> | 
            <a href="password_generator.php">🔑 Generar Contraseñas</a> | 
            <a href="usuarios.php">👥 Gestionar Usuarios</a>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            // Ocultar todos los tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Desactivar todos los botones de tab
            const tabButtons = document.querySelectorAll('.tab');
            tabButtons.forEach(btn => btn.classList.remove('active'));
            
            // Mostrar el tab seleccionado
            document.getElementById(tabName + '-tab').classList.add('active');
            
            // Activar el botón del tab seleccionado
            event.target.classList.add('active');
        }
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                // Cambiar temporalmente el texto del botón
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = '✅ ¡Copiado!';
                button.style.background = '#27ae60';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '#6c5ce7';
                }, 2000);
            }).catch(err => {
                alert('Error al copiar: ' + err);
            });
        }
        
        // Actualizar costo solo para BCrypt
        document.getElementById('algorithm').addEventListener('change', function() {
            const costField = document.getElementById('cost');
            if (this.value === 'bcrypt') {
                costField.disabled = false;
                costField.style.opacity = '1';
            } else {
                costField.disabled = true;
                costField.style.opacity = '0.5';
            }
        });
        
        // Inicializar estado del campo costo
        document.addEventListener('DOMContentLoaded', function() {
            const algorithm = document.getElementById('algorithm');
            const costField = document.getElementById('cost');
            if (algorithm.value !== 'bcrypt') {
                costField.disabled = true;
                costField.style.opacity = '0.5';
            }
        });
    </script>
</body>
</html>
