<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$controller = new AdminContabilidadController($db);
$ajustes = $controller->listarAjustes();

require BASE_PATH . '/views/admin/contabilidad/ajustes.php';