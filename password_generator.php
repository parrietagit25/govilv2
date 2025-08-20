<?php
/**
 * Generador de Contraseñas para Golvil
 */

// Habilitar reporte de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Función para generar contraseña
function generatePassword($length = 12, $includeUppercase = true, $includeLowercase = true, $includeNumbers = true, $includeSymbols = true) {
    $chars = '';
    
    if ($includeLowercase) {
        $chars .= 'abcdefghijklmnopqrstuvwxyz';
    }
    if ($includeUppercase) {
        $chars .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    }
    if ($includeNumbers) {
        $chars .= '0123456789';
    }
    if ($includeSymbols) {
        $chars .= '!@#$%^&*()_+-=[]{}|;:,.<>?';
    }
    
    if (empty($chars)) {
        return 'Debe seleccionar al menos un tipo de caracter';
    }
    
    $password = '';
    $charsLength = strlen($chars);
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, $charsLength - 1)];
    }
    
    return $password;
}

// Función para evaluar la fortaleza de la contraseña
function evaluatePasswordStrength($password) {
    $score = 0;
    $feedback = [];
    
    // Longitud
    if (strlen($password) >= 12) {
        $score += 2;
    } elseif (strlen($password) >= 8) {
        $score += 1;
    } else {
        $feedback[] = 'La contraseña es muy corta';
    }
    
    // Minúsculas
    if (preg_match('/[a-z]/', $password)) {
        $score += 1;
    } else {
        $feedback[] = 'Faltan letras minúsculas';
    }
    
    // Mayúsculas
    if (preg_match('/[A-Z]/', $password)) {
        $score += 1;
    } else {
        $feedback[] = 'Faltan letras mayúsculas';
    }
    
    // Números
    if (preg_match('/[0-9]/', $password)) {
        $score += 1;
    } else {
        $feedback[] = 'Faltan números';
    }
    
    // Símbolos
    if (preg_match('/[^a-zA-Z0-9]/', $password)) {
        $score += 1;
    } else {
        $feedback[] = 'Faltan símbolos especiales';
    }
    
    // Caracteres repetidos
    if (preg_match('/(.)\1{2,}/', $password)) {
        $score -= 1;
        $feedback[] = 'Hay caracteres repetidos consecutivos';
    }
    
    // Patrones comunes
    if (preg_match('/(123|abc|qwe|asd|zxc)/i', $password)) {
        $score -= 1;
        $feedback[] = 'Evita patrones secuenciales';
    }
    
    // Determinar nivel de fortaleza
    if ($score >= 5) {
        $strength = 'Muy Fuerte';
        $strengthClass = 'very-strong';
    } elseif ($score >= 4) {
        $strength = 'Fuerte';
        $strengthClass = 'strong';
    } elseif ($score >= 3) {
        $strength = 'Media';
        $strengthClass = 'medium';
    } elseif ($score >= 2) {
        $strength = 'Débil';
        $strengthClass = 'weak';
    } else {
        $strength = 'Muy Débil';
        $strengthClass = 'very-weak';
    }
    
    return [
        'score' => $score,
        'strength' => $strength,
        'strengthClass' => $strengthClass,
        'feedback' => $feedback
    ];
}

// Generar contraseña si se solicita
$generatedPassword = '';
$passwordStrength = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $length = (int)($_POST['length'] ?? 12);
    $includeUppercase = isset($_POST['uppercase']);
    $includeLowercase = isset($_POST['lowercase']);
    $includeNumbers = isset($_POST['numbers']);
    $includeSymbols = isset($_POST['symbols']);
    
    $generatedPassword = generatePassword($length, $includeUppercase, $includeLowercase, $includeNumbers, $includeSymbols);
    
    if (!str_contains($generatedPassword, 'Debe seleccionar')) {
        $passwordStrength = evaluatePasswordStrength($generatedPassword);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Contraseñas - Golvil</title>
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
            max-width: 800px;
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
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 15px 0;
        }
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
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
        .password-display {
            background: #f8f9fa;
            border: 2px solid #3498db;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
            font-family: 'Courier New', monospace;
        }
        .password-text {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin: 15px 0;
            word-break: break-all;
        }
        .strength-meter {
            margin: 20px 0;
        }
        .strength-bar {
            height: 20px;
            border-radius: 10px;
            background: #ecf0f1;
            overflow: hidden;
            margin: 10px 0;
        }
        .strength-fill {
            height: 100%;
            transition: width 0.3s, background 0.3s;
        }
        .strength-fill.very-weak { background: #e74c3c; width: 20%; }
        .strength-fill.weak { background: #f39c12; width: 40%; }
        .strength-fill.medium { background: #f1c40f; width: 60%; }
        .strength-fill.strong { background: #2ecc71; width: 80%; }
        .strength-fill.very-strong { background: #27ae60; width: 100%; }
        .strength-text {
            text-align: center;
            font-weight: bold;
            margin: 10px 0;
        }
        .feedback {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
        .feedback ul {
            margin: 0;
            padding-left: 20px;
        }
        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .option-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        .option-card h4 {
            margin: 0 0 10px 0;
            color: #495057;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Generador de Contraseñas</h1>
        
        <form method="POST" action="">
            <h2>⚙️ Configuración</h2>
            
            <div class="form-group">
                <label for="length">📏 Longitud de la contraseña:</label>
                <input type="number" name="length" id="length" value="12" min="6" max="50" class="form-control">
            </div>
            
            <div class="form-group">
                <label>🔤 Tipos de caracteres:</label>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" name="lowercase" id="lowercase" checked>
                        <label for="lowercase">Letras minúsculas (a-z)</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="uppercase" id="uppercase" checked>
                        <label for="uppercase">Letras mayúsculas (A-Z)</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="numbers" id="numbers" checked>
                        <label for="numbers">Números (0-9)</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="symbols" id="symbols" checked>
                        <label for="symbols">Símbolos especiales (!@#$%^&*)</label>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">🚀 Generar Contraseña</button>
        </form>
        
        <?php if ($generatedPassword): ?>
            <h2>🔑 Contraseña Generada</h2>
            
            <div class="password-display">
                <div class="password-text"><?php echo htmlspecialchars($generatedPassword); ?></div>
                
                <button class="btn btn-secondary" onclick="copyToClipboard()">📋 Copiar al Portapapeles</button>
                <button class="btn btn-primary" onclick="generateNew()">🔄 Generar Nueva</button>
            </div>
            
            <?php if ($passwordStrength): ?>
                <div class="strength-meter">
                    <h3>📊 Análisis de Fortaleza</h3>
                    
                    <div class="strength-bar">
                        <div class="strength-fill <?php echo $passwordStrength['strengthClass']; ?>"></div>
                    </div>
                    
                    <div class="strength-text">
                        Nivel: <?php echo $passwordStrength['strength']; ?> 
                        (Puntuación: <?php echo $passwordStrength['score']; ?>/6)
                    </div>
                    
                    <?php if (!empty($passwordStrength['feedback'])): ?>
                        <div class="feedback">
                            <strong>💡 Recomendaciones:</strong>
                            <ul>
                                <?php foreach ($passwordStrength['feedback'] as $tip): ?>
                                    <li><?php echo htmlspecialchars($tip); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="options-grid">
            <div class="option-card">
                <h4>🔒 Contraseñas Seguras</h4>
                <p>Genera contraseñas seguras para tus usuarios del sistema</p>
            </div>
            <div class="option-card">
                <h4>⚡ Personalizable</h4>
                <p>Ajusta la longitud y tipos de caracteres según tus necesidades</p>
            </div>
            <div class="option-card">
                <h4>📊 Análisis</h4>
                <p>Evalúa la fortaleza de las contraseñas generadas</p>
            </div>
        </div>
        
        <div class="back-link">
            <a href="main.php">← Volver al Dashboard</a> | 
            <a href="usuarios.php">👥 Gestionar Usuarios</a>
        </div>
    </div>
    
    <script>
        function copyToClipboard() {
            const passwordText = document.querySelector('.password-text').textContent;
            navigator.clipboard.writeText(passwordText).then(() => {
                // Cambiar temporalmente el texto del botón
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = '✅ ¡Copiado!';
                button.style.background = '#27ae60';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '#95a5a6';
                }, 2000);
            }).catch(err => {
                alert('Error al copiar: ' + err);
            });
        }
        
        function generateNew() {
            // Recargar la página para generar una nueva contraseña
            location.reload();
        }
        
        // Validar que al menos un tipo de caracter esté seleccionado
        document.querySelector('form').addEventListener('submit', function(e) {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            let checked = false;
            
            checkboxes.forEach(checkbox => {
                if (checkbox.checked) checked = true;
            });
            
            if (!checked) {
                e.preventDefault();
                alert('Debes seleccionar al menos un tipo de caracter para generar la contraseña.');
            }
        });
    </script>
</body>
</html>
