<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$controller = new RecepcionistaReservaController($db);
$datos = $controller->listar();
extract($datos);

require BASE_PATH . '/views/recepcionista/reservas/listar.php';
