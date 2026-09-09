<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminCatalogoController($db);
$idItem = (int) input($_GET, 'id_item', '0');
$item = $controller->buscarPorId($idItem);

if (!$item || $item['tipo'] !== 'Producto') {
    redirect('listar.php');
}

$error = null;
require BASE_PATH . '/views/admin/catalogo/ajuste.php';