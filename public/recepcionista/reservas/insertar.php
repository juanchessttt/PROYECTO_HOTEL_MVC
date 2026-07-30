<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$controller = new RecepcionistaReservaController($db);
$error = $controller->crear();

$datos = $controller->datosFormularioNueva();
extract($datos);
require BASE_PATH . '/views/recepcionista/reservas/form.php';
