<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CajaController($db);
$error = $controller->cerrarTurno();

require BASE_PATH . '/views/recepcionista/caja/error_cerrar.php';