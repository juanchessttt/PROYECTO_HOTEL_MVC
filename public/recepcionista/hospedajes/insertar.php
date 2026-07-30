<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$controller = new HospedajeController($db);
$error = $controller->crear();

require BASE_PATH . '/views/recepcionista/hospedajes/error_insertar.php';