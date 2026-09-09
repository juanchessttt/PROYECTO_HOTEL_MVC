<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminContabilidadController($db);
$turnos = $controller->listarTurnos();

require BASE_PATH . '/views/admin/contabilidad/turnos.php';