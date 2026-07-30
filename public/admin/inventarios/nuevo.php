<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$item = null;
$error = null;
$accion = 'insertar.php';

require BASE_PATH . '/views/admin/inventarios/form.php';
