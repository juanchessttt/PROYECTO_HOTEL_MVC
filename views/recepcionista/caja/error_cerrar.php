<?php
$titulo = 'Error al Cerrar Turno';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>No se pudo cerrar el turno</h1></header>
    <p class="alerta-error"><?= e($error) ?></p>
    <a href="panel.php" class="btn-warning">Volver al panel</a>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>