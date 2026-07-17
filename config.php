<?php
/**
 * CONFIGURACIÓN PRINCIPAL - PLATAFORMA ERP CONSTRUCTORA
 * Versión: 1.0
 * PHP 8.0+
 */

// Mostrar errores en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 0); // Cambiar a 0 en producción
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../storage/logs/php_errors.log');

// Zona horaria
date_default_timezone_set('America/Lima');

// ===== CONFIGURACIÓN DE BASE DE DATOS =====
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'erp_constructora');
define('DB_PORT', getenv('DB_PORT') ?: 3306);
define('DB_CHARSET', 'utf8mb4');

// ===== CONFIGURACIÓN DE LA APLICACIÓN =====
define('APP_NAME', 'ERP Constructora');
define('APP_VERSION', '1.0.0');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', APP_ENV === 'development');

// Rutas
define('BASE_URL', getenv('BASE_URL') ?: 'http://localhost/constructora-erp/public/');
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('CONFIG_PATH', ROOT_PATH . '/config');

// ===== CONFIGURACIÓN DE SEGURIDAD =====
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_NAME', 'erp_constructora');
define('SESSION_LIFETIME', 3600); // 1 hora

// ===== CONFIGURACIÓN DE ARCHIVOS =====
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_PATH', '/uploads/');

// ===== CONFIGURACIÓN DE CORREO =====
define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('MAIL_PORT', getenv('MAIL_PORT') ?: 587);
define('MAIL_USER', getenv('MAIL_USER') ?: '');
define('MAIL_PASS', getenv('MAIL_PASS') ?: '');
define('MAIL_FROM', getenv('MAIL_FROM') ?: 'noreply@constructora.pe');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'ERP Constructora');

// ===== INTEGRACIÓN SUNAT =====
define('SUNAT_API_URL', 'https://api.sunat.gob.pe');
define('SUNAT_API_KEY', getenv('SUNAT_API_KEY') ?: '');
define('SUNAT_CACHE_TIME', 86400); // 24 horas

// ===== CONFIGURACIÓN DE PAGOS (Opcional) =====
define('PAYMENT_GATEWAY', getenv('PAYMENT_GATEWAY') ?: 'manual');
define('CULQI_PUBLIC_KEY', getenv('CULQI_PUBLIC_KEY') ?: '');
define('CULQI_SECRET_KEY', getenv('CULQI_SECRET_KEY') ?: '');

// ===== INICIACIÓN DE SESIÓN =====
session_name(SESSION_NAME);
session_start();

// Regenerar ID de sesión en cada petición
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// ===== AUTOLOAD DE CLASES =====
spl_autoload_register(function ($class) {
    $path = APP_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

// Cargar helpers y funciones comunes
require_once CONFIG_PATH . '/helpers.php';

// ===== INICIALIZAR CONEXIÓN A BD =====
try {
    $GLOBALS['db'] = new Database();
    $GLOBALS['db']->connect();
} catch (Exception $e) {
    if (APP_DEBUG) {
        die('Error de conexión: ' . $e->getMessage());
    } else {
        die('Error de conexión a la base de datos. Contacte al administrador.');
    }
}

// ===== VERIFICAR INSTALACIÓN =====
if (!isset($_SESSION['user']) && basename($_SERVER['SCRIPT_FILENAME']) !== 'install.php') {
    $current_page = basename($_SERVER['SCRIPT_FILENAME']);
    if (!in_array($current_page, ['login.php', 'recover.php', 'register.php'])) {
        if (!is_file(ROOT_PATH . '/config/.installed')) {
            header('Location: ' . BASE_URL . 'install.php');
            exit;
        }
    }
}
