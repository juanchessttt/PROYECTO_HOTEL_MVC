<?php
require __DIR__ . '/../../core/bootstrap.php';
Auth::requireRole(['Huesped']);
require BASE_PATH . '/views/huesped/dashboard.php';
