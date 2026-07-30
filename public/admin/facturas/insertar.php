<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminFacturaController($db);
$error = $controller->crear();

$reservas = $controller->reservasDisponibles();
require BASE_PATH . '/views/admin/facturas/form.php';
