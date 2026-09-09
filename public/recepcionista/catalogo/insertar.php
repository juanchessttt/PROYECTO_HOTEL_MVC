<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CatalogoVentaController($db);
$error = $controller->crearItem();

require BASE_PATH . '/views/recepcionista/catalogo/crear.php';