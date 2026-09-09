<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Admin']);

require BASE_PATH . '/views/admin/contabilidad/listar.php';