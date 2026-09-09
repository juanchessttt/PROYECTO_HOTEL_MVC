<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminCatalogoController($db);
$error = $controller->editarProducto();

$idItem = (int) input($_POST, 'id_item', '0');
$item = $controller->buscarPorId($idItem);

require BASE_PATH . '/views/admin/catalogo/editar.php';