<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminInventarioController($db);
$items = $controller->listar();

require BASE_PATH . '/views/admin/inventarios/listar.php';
