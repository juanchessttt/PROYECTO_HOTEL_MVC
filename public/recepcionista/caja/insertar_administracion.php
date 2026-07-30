<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CajaController($db);
$error = $controller->registrarAdministracion();

require BASE_PATH . '/views/recepcionista/caja/administracion.php';