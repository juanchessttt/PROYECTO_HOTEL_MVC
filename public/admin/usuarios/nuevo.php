<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$usuario = null;
$error = null;
$accion = 'insertar.php';

require BASE_PATH . '/views/admin/usuarios/form.php';
