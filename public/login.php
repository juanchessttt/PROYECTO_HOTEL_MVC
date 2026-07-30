<?php
require __DIR__ . '/../core/bootstrap.php';

// Si ya inició sesión, no tiene sentido volver a mostrarle el login.
if (Auth::isLoggedIn()) {
    Auth::redirectToDashboard((string) Auth::rol());
}

$controller = new AuthController($db);
$error = $controller->login();
$registrado = isset($_GET['registrado']);

require BASE_PATH . '/views/auth/login.php';
