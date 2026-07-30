<?php
/**
 * Punto único de arranque. Cada archivo en public/ hace:
 *      require __DIR__ . '/../core/bootstrap.php';
 * y con eso ya tiene conexión, helpers, Auth y todos los modelos/controladores.
 */

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0'); // en producción no mostramos errores crudos al usuario
ini_set('log_errors', '1');

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/database.php'; // crea $conn
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/Auth.php';
require_once BASE_PATH . '/core/helpers.php';

// "Autoload" simple de modelos y controladores (son pocos, no hace falta Composer).
foreach (glob(BASE_PATH . '/models/*.php') as $modelFile) {
    require_once $modelFile;
}
foreach (glob(BASE_PATH . '/controllers/*.php') as $controllerFile) {
    require_once $controllerFile;
}

Auth::start();

$db = new Database($conn);
