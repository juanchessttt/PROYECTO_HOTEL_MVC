<?php
require __DIR__ . '/../core/bootstrap.php';

$controller = new AuthController($db);
$error = $controller->registrar();

require BASE_PATH . '/views/auth/registro.php';
