<?php

declare(strict_types=1);

/**
 * ============================================================
 *  Arranque de la aplicación
 * ============================================================
 *  Este archivo es incluido por todas las vistas y por el
 *  dashboard. Se encarga de:
 *    1. Iniciar la sesión de forma segura.
 *    2. Registrar el autoloader de los modelos.
 *    3. Cargar la conexión y las funciones auxiliares.
 *    4. Calcular la URL base del proyecto.
 *    5. Entregar la conexión PDO en la variable $db.
 * ============================================================
 */

define('APP_NAME', 'BookManager');

/**
 * Cambiar a false al publicar en producción (InfinityFree).
 * Con false, los errores internos dejan de mostrarse al usuario.
 */
define('APP_DEBUG', true);

define('ROOT_PATH', dirname(__DIR__));

/* ------------------------------------------------------------
 * Sesión
 * ---------------------------------------------------------- */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);

    session_start();
}

/* ------------------------------------------------------------
 * Autoloader de los modelos (BookManager\Models\...)
 * ---------------------------------------------------------- */
spl_autoload_register(static function (string $clase): void {
    $prefijo = 'BookManager\\Models\\';

    if (!str_starts_with($clase, $prefijo)) {
        return;
    }

    $archivo = ROOT_PATH . '/models/' . substr($clase, strlen($prefijo)) . '.php';

    if (is_file($archivo)) {
        require_once $archivo;
    }
});

/* ------------------------------------------------------------
 * Dependencias base
 * ---------------------------------------------------------- */
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/functions.php';

/* ------------------------------------------------------------
 * URL base (funciona en la raíz del dominio o en subcarpetas)
 * ---------------------------------------------------------- */
$projectRoot  = str_replace('\\', '/', ROOT_PATH);
$documentRoot = isset($_SERVER['DOCUMENT_ROOT'])
    ? str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT']))
    : '';

$basePath = '';

if ($documentRoot !== '' && str_starts_with($projectRoot, $documentRoot)) {
    $basePath = substr($projectRoot, strlen($documentRoot));
}

define('BASE_URL', rtrim($basePath, '/'));

/* ------------------------------------------------------------
 * Conexión PDO compartida
 * ---------------------------------------------------------- */
try {
    $db = Database::getConnection();
} catch (Throwable $e) {
    http_response_code(500);

    $mensajeError = APP_DEBUG
        ? $e->getMessage()
        : 'No fue posible conectar con la base de datos.';

    require ROOT_PATH . '/includes/db-error.php';
    exit;
}
