<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminFacturaController($db);
$facturas = $controller->listar();

require BASE_PATH . '/views/admin/facturas/listar.php';
