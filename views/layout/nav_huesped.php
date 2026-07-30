<?php /* $rutaBase = ruta relativa hacia public/ */ ?>
<nav class="dashboard-menu">
    <ul>
        <li><a href="<?= e($rutaBase) ?>huesped/dashboard.php">Inicio</a></li>
        <li><a href="<?= e($rutaBase) ?>huesped/reservas/listar.php">Mis Reservas</a></li>
        <li><a href="<?= e($rutaBase) ?>huesped/facturas/listar.php">Mis Facturas</a></li>
        <li><a href="<?= e($rutaBase) ?>huesped/perfil/ver.php">Mi Perfil</a></li>
        <li><a href="<?= e($rutaBase) ?>logout.php">Cerrar Sesión (<?= e(Auth::nombre()) ?>)</a></li>
    </ul>
</nav>
