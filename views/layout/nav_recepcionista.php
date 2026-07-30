<?php /* $rutaBase = ruta relativa hacia public/ */ ?>
<nav class="dashboard-menu">
    <ul>
        <li><a href="<?= e($rutaBase) ?>recepcionista/dashboard.php">Inicio</a></li>
        <li><a href="<?= e($rutaBase) ?>recepcionista/reservas/listar.php">Reservas</a></li>
        <li><a href="<?= e($rutaBase) ?>recepcionista/hospedajes/listar.php">Hospedajes</a></li>
        <li><a href="<?= e($rutaBase) ?>recepcionista/caja/abrir.php">Caja</a></li>
        <li><a href="<?= e($rutaBase) ?>recepcionista/catalogo/listar.php">Catálogo</a></li>
        <li><a href="<?= e($rutaBase) ?>logout.php">Cerrar Sesión (<?= e(Auth::nombre()) ?>)</a></li>
    </ul>
</nav>
