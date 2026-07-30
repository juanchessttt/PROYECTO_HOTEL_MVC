<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminHabitacionController($db);
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    die('ID de habitación no especificado.');
}

$error = $controller->actualizar($id);
$habitacion = $controller->obtenerParaEditar($id);

if (!$habitacion) {
    die('La habitación solicitada no existe.');
}

$accion = 'editar.php?id=' . $id;
require BASE_PATH . '/views/admin/habitaciones/form.php';
