<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminHabitacionController($db);
$error = $controller->crear();

$habitacion = null;
$accion = 'insertar.php';
require BASE_PATH . '/views/admin/habitaciones/form.php';
