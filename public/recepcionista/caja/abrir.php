<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CajaController($db);

if ($controller->turnoActual()) {
    redirect('panel.php');
}

$error = $controller->abrirTurno();
$cerrado = isset($_GET['cerrado']);

require BASE_PATH . '/views/recepcionista/caja/abrir.php';