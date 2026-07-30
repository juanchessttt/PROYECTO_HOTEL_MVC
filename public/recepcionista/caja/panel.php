<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);

$controller = new CajaController($db);
$turno = $controller->turnoActual();

if (!$turno) {
    redirect('abrir.php');
}

$saldos = $controller->saldos((int) $turno['id_turno']);
$movimientos = $controller->movimientos((int) $turno['id_turno']);

require BASE_PATH . '/views/recepcionista/caja/panel.php';