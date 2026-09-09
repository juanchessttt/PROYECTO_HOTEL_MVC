<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminCatalogoController($db);
$productos = $controller->listar();

require BASE_PATH . '/views/admin/catalogo/listar.php';