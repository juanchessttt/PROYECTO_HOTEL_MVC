<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminInventarioController($db);
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    die('ID de inventario no especificado.');
}

$error = $controller->actualizar($id);
$item = $controller->obtenerParaEditar($id);

if (!$item) {
    die('El ítem solicitado no existe.');
}

$accion = 'editar.php?id=' . $id;
require BASE_PATH . '/views/admin/inventarios/form.php';
