<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$habitacion = null;
$error = null;
$accion = 'insertar.php';

require BASE_PATH . '/views/admin/habitaciones/form.php';
