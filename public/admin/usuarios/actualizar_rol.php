<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminUsuarioController($db);
$controller->actualizarRol();
