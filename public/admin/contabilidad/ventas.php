<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

$fechaDesde = input($_GET, 'desde', date('Y-m-01'));
$fechaHasta = input($_GET, 'hasta', date('Y-m-d'));

$controller = new AdminContabilidadController($db);
$resumen = $controller->resumenVentas($fechaDesde, $fechaHasta);

require BASE_PATH . '/views/admin/contabilidad/ventas.php';