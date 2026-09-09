<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CajaController($db);
$productos = $controller->productosActivos();
$servicios = $controller->serviciosActivos();
$hospedajes = $controller->hospedajesActivosConSaldo();
$error = null;
require BASE_PATH . '/views/recepcionista/caja/entrada.php';