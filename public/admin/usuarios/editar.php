<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminUsuarioController($db);
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    die('ID de usuario no especificado.');
}

$error = $controller->actualizar($id);
$usuario = $controller->obtenerParaEditar($id);

if (!$usuario) {
    die('El usuario solicitado no existe.');
}

$accion = 'editar.php?id=' . $id;
require BASE_PATH . '/views/admin/usuarios/form.php';
