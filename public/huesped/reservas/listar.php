<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Huesped']);

$controller = new HuespedController($db);
$reservas = $controller->misReservas();

require BASE_PATH . '/views/huesped/reservas/listar.php';
