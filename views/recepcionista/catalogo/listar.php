<?php
/** Variables esperadas: $productos (array) */
$titulo = 'Catálogo de Productos y Servicios';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Catálogo de Productos y Servicios</h1></header>

    <nav class="page-header">
        <a href="crear.php" class="btn">Crear producto o servicio</a>
    </nav>

    <table>
        <thead>
            <tr><th>Nombre</th><th>Tipo</th><th>Precio</th><th>Existencias</th><th>Estado</th></tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= e($p['nombre']) ?></td>
                    <td><?= e($p['tipo']) ?></td>
                    <td>$<?= e(number_format((float) $p['precio'], 0)) ?></td>
                    <td><?= $p['existencias'] !== null ? e($p['existencias']) : '-' ?></td>
                    <td><?= e($p['estado']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($productos)): ?>
                <tr><td colspan="5">Todavía no hay productos ni servicios registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>