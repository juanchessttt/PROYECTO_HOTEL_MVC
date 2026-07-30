<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$error = null;
require BASE_PATH . '/views/recepcionista/hospedajes/elegir_fechas.php';