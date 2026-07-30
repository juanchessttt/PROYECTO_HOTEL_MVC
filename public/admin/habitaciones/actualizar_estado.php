<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminHabitacionController($db);
$controller->actualizarEstado();
