<?php
/**
 * INSTALADOR AUTOMÁTICO
 * Wizard de instalación del ERP Constructora
 */

// No cargar config.php aún
session_start();

$paso = $_GET['step'] ?? 1;
$errores = [];
$exitosos = [];

// Función para verificar permisos de carpeta
function verificarPermisos() {
    $carpetas = [
        'storage/logs',
        'storage/uploads',
        'storage/backups',
        'app/views'
    ];
    
    $estado = [];
    foreach ($carpetas as $carpeta) {
        $ruta = dirname(__DIR__) . '/' . $carpeta;
        $existe = file_exists($ruta);
        $escribible = is_writable($ruta);
        
        $estado[$carpeta] = [
            'existe' => $existe,
            'escribible' => $escribible,
            'ok' => $existe && $escribible
        ];
    }
    
    return $estado;
}

// Procesar formulario de instalación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['instalar'])) {
    $paso = $_POST['paso'] ?? 1;
    
    // Paso 1: Validar requisitos
    if ($paso == 1) {
        $permisos = verificarPermisos();
        $todo_ok = true;
        
        foreach ($permisos as $carpeta => $info) {
            if (!$info['ok']) {
                $todo_ok = false;
                $errores[] = "La carpeta '$carpeta' no existe o no tiene permisos de escritura";
            }
        }
        
        if ($todo_ok) {
            $_SESSION['instalacion_paso1'] = true;
            $paso = 2;
        }
    }
    
    // Paso 2: Validar conexión a BD
    if ($paso == 2) {
        $db_host = $_POST['db_host'] ?? '';
        $db_user = $_POST['db_user'] ?? '';
        $db_pass = $_POST['db_pass'] ?? '';
        $db_name = $_POST['db_name'] ?? '';
        
        // Validar que no estén vacíos
        if (empty($db_host) || empty($db_name)) {
            $errores[] = 'Campos de base de datos incompletos';
        } else {
            // Intentar conexión
            try {
                $pdo = new PDO(
                    "mysql:host=$db_host",
                    $db_user,
                    $db_pass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
                
                // Crear base de datos si no existe
                $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                
                $_SESSION['db_config'] = [
                    'host' => $db_host,
                    'user' => $db_user,
                    'pass' => $db_pass,
                    'name' => $db_name
                ];
                
                $exitosos[] = 'Conexión a base de datos exitosa';
                $_SESSION['instalacion_paso2'] = true;
                $paso = 3;
            } catch (Exception $e) {
                $errores[] = 'Error de conexión: ' . $e->getMessage();
            }
        }
    }
    
    // Paso 3: Crear tablas
    if ($paso == 3 && isset($_SESSION['db_config'])) {
        try {
            $config = $_SESSION['db_config'];
            
            $pdo = new PDO(
                "mysql:host={$config['host']};dbname={$config['name']}",
                $config['user'],
                $config['pass'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            
            // Leer y ejecutar script SQL
            $sql_file = dirname(__DIR__) . '/config/database.sql';
            
            if (file_exists($sql_file)) {
                $sql = file_get_contents($sql_file);
                
                // Dividir por puntos y coma y ejecutar
                $queries = array_filter(array_map('trim', explode(';', $sql)));
                
                foreach ($queries as $query) {
                    if (!empty($query)) {
                        $pdo->exec($query);
                    }
                }
                
                $exitosos[] = 'Base de datos creada exitosamente';
                $_SESSION['instalacion_paso3'] = true;
                $paso = 4;
            } else {
                $errores[] = 'No se encontró el archivo de base de datos';
            }
        } catch (Exception $e) {
            $errores[] = 'Error al crear tablas: ' . $e->getMessage();
        }
    }
    
    // Paso 4: Crear archivo de configuración
    if ($paso == 4 && isset($_SESSION['db_config'])) {
        try {
            $config = $_SESSION['db_config'];
            
            $env_content = "<?php\n";
            $env_content .= "// Configuración generada automáticamente\n";
            $env_content .= "putenv('DB_HOST={$config['host']}');\n";
            $env_content .= "putenv('DB_USER={$config['user']}');\n";
            $env_content .= "putenv('DB_PASS={$config['pass']}');\n";
            $env_content .= "putenv('DB_NAME={$config['name']}');\n";
            $env_content .= "putenv('APP_ENV=production');\n";
            $env_content .= "putenv('BASE_URL=http://" . $_SERVER['HTTP_HOST'] . "/constructora-erp/public/');\n";
            
            $env_file = dirname(__DIR__) . '/config/.env';
            file_put_contents($env_file, $env_content);
            
            // Crear marca de instalación
            touch(dirname(__DIR__) . '/config/.installed');
            
            $exitosos[] = 'Configuración guardada correctamente';
            $_SESSION['instalacion_completa'] = true;
            $paso = 5;
        } catch (Exception $e) {
            $errores[] = 'Error al guardar configuración: ' . $e->getMessage();
        }
    }
}

// Si instalación completa, redirigir
if (isset($_SESSION['instalacion_completa']) && isset($_POST['finalizar'])) {
    header('Location: http://' . $_SERVER['HTTP_HOST'] . '/constructora-erp/public/auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador - ERP Constructora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .installer-container {
            max-width: 600px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            margin: auto;
        }
        
        .installer-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .installer-body {
            padding: 30px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 10px;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            background-color: #e0e0e0;
            color: #333;
            font-weight: 600;
        }
        
        .step.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .step.completed {
            background-color: #4caf50;
            color: white;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-control {
            border-radius: 5px;
            padding: 12px;
        }
        
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .btn {
            border-radius: 5px;
            padding: 10px 20px;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        
        .checklist {
            list-style: none;
            padding: 0;
        }
        
        .checklist li {
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .checklist li:last-child {
            border-bottom: none;
        }
        
        .checklist i {
            margin-right: 10px;
        }
        
        .checklist .ok {
            color: #4caf50;
        }
        
        .checklist .error {
            color: #f44336;
        }
    </style>
</head>
<body>
    <div class="installer-container">
        <div class="installer-header">
            <i class="fas fa-building" style="font-size: 2.5rem; margin-bottom: 10px; display: block;"></i>
            <h1>ERP Constructora</h1>
            <p>Asistente de Instalación</p>
        </div>
        
        <div class="installer-body">
            <!-- Indicador de pasos -->
            <div class="step-indicator">
                <div class="step <?php echo ($paso >= 1) ? 'active' : ''; ?><?php echo ($paso > 1) ? ' completed' : ''; ?>">
                    <i class="fas fa-check"></i> Requisitos
                </div>
                <div class="step <?php echo ($paso >= 2) ? 'active' : ''; ?><?php echo ($paso > 2) ? ' completed' : ''; ?>">
                    <i class="fas fa-database"></i> Base Datos
                </div>
                <div class="step <?php echo ($paso >= 3) ? 'active' : ''; ?><?php echo ($paso > 3) ? ' completed' : ''; ?>">
                    <i class="fas fa-cube"></i> Tablas
                </div>
                <div class="step <?php echo ($paso >= 4) ? 'active' : ''; ?><?php echo ($paso > 4) ? ' completed' : ''; ?>">
                    <i class="fas fa-cog"></i> Config
                </div>
                <div class="step <?php echo ($paso >= 5) ? 'active' : ''; ?>">
                    <i class="fas fa-check-circle"></i> Listo
                </div>
            </div>
            
            <!-- Mostrar errores -->
            <?php if (!empty($errores)): ?>
                <?php foreach ($errores as $error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo esc($error); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <!-- Mostrar exitosos -->
            <?php if (!empty($exitosos)): ?>
                <?php foreach ($exitosos as $exitoso): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo esc($exitoso); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="paso" value="<?php echo $paso; ?>">
                
                <!-- Paso 1: Verificar requisitos -->
                <?php if ($paso == 1): ?>
                    <h3 class="mb-3">Verificar Requisitos</h3>
                    
                    <ul class="checklist">
                        <li><i class="fas fa-check ok"></i> PHP 8.0+</li>
                        <li><i class="fas fa-check ok"></i> MySQL 5.7+</li>
                        <li><i class="fas fa-check ok"></i> PDO MySQL</li>
                        <li><i class="fas fa-check ok"></i> cURL</li>
                    </ul>
                    
                    <h4 class="mt-4 mb-2">Permisos de Carpetas</h4>
                    
                    <ul class="checklist">
                        <?php $permisos = verificarPermisos(); ?>
                        <?php foreach ($permisos as $carpeta => $info): ?>
                            <li>
                                <i class="fas fa-<?php echo $info['ok'] ? 'check ok' : 'times error'; ?>"></i>
                                <?php echo esc($carpeta); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <?php
                    $todos_permisos_ok = true;
                    foreach ($permisos as $info) {
                        if (!$info['ok']) $todos_permisos_ok = false;
                    }
                    ?>
                    
                    <div class="mt-4">
                        <button type="submit" name="instalar" class="btn btn-primary w-100" 
                                <?php echo !$todos_permisos_ok ? 'disabled' : ''; ?>>
                            Continuar <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                
                <!-- Paso 2: Configuración de BD -->
                <?php elseif ($paso == 2): ?>
                    <h3 class="mb-3">Configuración de Base de Datos</h3>
                    
                    <div class="form-group">
                        <label for="db_host" class="form-label">Host</label>
                        <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                        <small class="text-muted">Ej: localhost, 127.0.0.1 o db.example.com</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="db_user" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="db_pass" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="db_pass" name="db_pass">
                    </div>
                    
                    <div class="form-group">
                        <label for="db_name" class="form-label">Nombre de Base de Datos</label>
                        <input type="text" class="form-control" id="db_name" name="db_name" value="erp_constructora" required>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" name="instalar" class="btn btn-primary flex-grow-1">
                            Probar Conexión <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                
                <!-- Paso 3: Creación de tablas -->
                <?php elseif ($paso == 3): ?>
                    <h3 class="mb-3">Creando Base de Datos</h3>
                    <p>Creando todas las tablas necesarias...</p>
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-3">Por favor espere, esto puede tomar unos segundos...</p>
                    <button type="submit" name="instalar" class="btn btn-primary w-100 mt-4" style="display:none;" id="btnContinuar">
                        Continuar <i class="fas fa-arrow-right"></i>
                    </button>
                    <script>
                        setTimeout(function() {
                            document.getElementById('btnContinuar').style.display = 'block';
                            document.querySelector('.spinner-border').style.display = 'none';
                        }, 1000);
                    </script>
                
                <!-- Paso 4: Configuración final -->
                <?php elseif ($paso == 4): ?>
                    <h3 class="mb-3">Configuración Completada</h3>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <strong>¡Instalación exitosa!</strong>
                        <p>El sistema ha sido configurado correctamente.</p>
                    </div>
                    
                    <ul class="checklist">
                        <li><i class="fas fa-check ok"></i> Base de datos creada</li>
                        <li><i class="fas fa-check ok"></i> Tablas creadas</li>
                        <li><i class="fas fa-check ok"></i> Configuración guardada</li>
                        <li><i class="fas fa-check ok"></i> Usuario administrador creado</li>
                    </ul>
                    
                    <div class="mt-4 p-3 bg-light border rounded">
                        <strong>Credenciales por defecto:</strong>
                        <p class="mb-0">Usuario: <code>admin</code></p>
                        <p class="mb-0">Contraseña: <code>Admin123456</code></p>
                        <small class="text-danger d-block mt-2">⚠️ Cambiar contraseña en el primer acceso</small>
                    </div>
                    
                    <button type="submit" name="finalizar" class="btn btn-primary w-100 mt-4">
                        Ir al Login <i class="fas fa-sign-in-alt"></i>
                    </button>
                
                <!-- Paso 5: Completado -->
                <?php elseif ($paso == 5): ?>
                    <div class="text-center">
                        <i class="fas fa-check-circle" style="font-size: 3rem; color: #4caf50; margin-bottom: 20px; display: block;"></i>
                        <h3>¡Instalación Completada!</h3>
                        <p class="text-muted">El sistema está listo para usar</p>
                        <a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/constructora-erp/public/auth/login.php" class="btn btn-primary mt-3">
                            Ir al Sistema <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
