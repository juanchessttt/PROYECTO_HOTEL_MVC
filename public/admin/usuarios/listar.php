<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminUsuarioController($db);
$datos = $controller->listar();
extract($datos);

require BASE_PATH . '/views/admin/usuarios/listar.php';
