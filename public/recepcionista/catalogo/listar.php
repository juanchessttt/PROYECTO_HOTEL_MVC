<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CatalogoVentaController($db);
$productos = $controller->listar();

require BASE_PATH . '/views/recepcionista/catalogo/listar.php';