<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$controller = new RecepcionistaReservaController($db);
$controller->actualizarEstado();
