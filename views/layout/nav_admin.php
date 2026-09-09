<?php /* $rutaBase = ruta relativa hacia public/ (ej: '../' o '../../') */ ?>
<nav class="dashboard-menu">
    <ul>
        <li><a href="<?= e($rutaBase) ?>admin/dashboard.php">Inicio</a></li>
        <li><a href="<?= e($rutaBase) ?>admin/habitaciones/listar.php">Habitaciones</a></li>
        <li><a href="<?= e($rutaBase) ?>admin/inventarios/listar.php">Inventario</a></li>
        <li><a href="<?= e($rutaBase) ?>admin/catalogo/listar.php">Catálogo</a></li>
        <li><a href="<?= e($rutaBase) ?>admin/usuarios/listar.php">Usuarios</a></li>
        <li><a href="<?= e($rutaBase) ?>admin/contabilidad/listar.php">Contabilidad</a></li>
        <li><a href="<?= e($rutaBase) ?>admin/facturas/listar.php">Facturas</a></li>
        <li><a href="<?= e($rutaBase) ?>logout.php">Cerrar Sesión (<?= e(Auth::nombre()) ?>)</a></li>
    </ul>
</nav>
