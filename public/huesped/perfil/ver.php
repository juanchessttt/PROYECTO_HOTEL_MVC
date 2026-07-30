<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Huesped']);

$controller = new HuespedController($db);
$error = $controller->actualizarPerfil();
$usuario = $controller->miPerfil();
$actualizado = isset($_GET['actualizado']);

require BASE_PATH . '/views/huesped/perfil/ver.php';
