<?php
require __DIR__ . '/../core/bootstrap.php';

$controller = new AuthController($db);
$controller->logout();
