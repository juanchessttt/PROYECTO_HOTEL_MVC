<?php
require __DIR__ . '/../../core/bootstrap.php';
Auth::requireRole(['Recepcionista']);
require BASE_PATH . '/views/recepcionista/dashboard.php';
