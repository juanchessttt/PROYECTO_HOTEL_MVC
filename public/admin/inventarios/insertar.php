<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminInventarioController($db);
$error = $controller->crear();

$item = null;
$accion = 'insertar.php';
require BASE_PATH . '/views/admin/inventarios/form.php';
