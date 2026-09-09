<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CajaController($db);
$error = $controller->registrarEntrada();
$productos = $controller->productosActivos();
$servicios = $controller->serviciosActivos();
$hospedajes = $controller->hospedajesActivosConSaldo();

require BASE_PATH . '/views/recepcionista/caja/entrada.php';