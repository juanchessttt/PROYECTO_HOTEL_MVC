<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$error = null;
require BASE_PATH . '/views/recepcionista/caja/administracion.php';