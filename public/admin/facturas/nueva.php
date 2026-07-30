<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminFacturaController($db);
$reservas = $controller->reservasDisponibles();
$error = null;

require BASE_PATH . '/views/admin/facturas/form.php';
