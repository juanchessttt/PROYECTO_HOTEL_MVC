<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Huesped']);

$controller = new HuespedController($db);
$facturas = $controller->misFacturas();

require BASE_PATH . '/views/huesped/facturas/listar.php';
