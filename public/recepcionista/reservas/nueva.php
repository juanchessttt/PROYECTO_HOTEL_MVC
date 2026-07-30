<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$controller = new RecepcionistaReservaController($db);
$datos = $controller->datosFormularioNueva();
extract($datos);
$error = null;

require BASE_PATH . '/views/recepcionista/reservas/form.php';
