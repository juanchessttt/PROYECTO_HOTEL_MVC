<?php
$titulo = 'Error al Registrar Hospedaje';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>No se pudo registrar el hospedaje</h1></header>
    <p class="alerta-error"><?= e($error) ?></p>
    <a href="listar.php" class="btn-warning">Volver al listado</a>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>