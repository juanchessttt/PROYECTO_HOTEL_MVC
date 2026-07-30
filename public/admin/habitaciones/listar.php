<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminHabitacionController($db);
$habitaciones = $controller->listar();

require BASE_PATH . '/views/admin/habitaciones/listar.php';
