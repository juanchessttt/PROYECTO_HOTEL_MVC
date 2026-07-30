<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$controller = new HospedajeController($db);
$hospedajes = $controller->listar();

require BASE_PATH . '/views/recepcionista/hospedajes/listar.php';