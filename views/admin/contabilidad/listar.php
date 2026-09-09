<?php
$titulo = 'Contabilidad';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Contabilidad</h1></header>

    <nav class="page-header">
        <a href="turnos.php" class="btn">Historial de Turnos</a>
        <a href="#" class="btn" style="opacity:0.5; pointer-events:none;">Ventas por Período</a>
        <a href="ajustes.php" class="btn">Ajustes de Inventario</a>
        <a href="#" class="btn-warning" style="opacity:0.5; pointer-events:none;">Estado Financiero (Próximamente)</a>
    </nav>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>