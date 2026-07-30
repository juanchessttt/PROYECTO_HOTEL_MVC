<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CajaController($db);
$error = $controller->registrarSalida();
$productos = $controller->productosActivos();

require BASE_PATH . '/views/recepcionista/caja/salida.php';