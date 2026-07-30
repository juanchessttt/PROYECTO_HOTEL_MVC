<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminUsuarioController($db);
$error = $controller->crear();

// Si llegamos aquí es porque hubo un error de validación; volvemos a mostrar el formulario.
$usuario = null;
$accion = 'insertar.php';
require BASE_PATH . '/views/admin/usuarios/form.php';
