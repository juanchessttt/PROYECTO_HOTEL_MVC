<?php
/** Variables esperadas: $productos (array) */
$titulo = 'Catálogo de Ventas';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Catálogo de Ventas</h1></header>

    <table>
        <thead>
            <tr><th>Nombre</th><th>Tipo</th><th>Precio</th><th>Existencias</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= e($p['nombre']) ?></td>
                    <td><?= e($p['tipo']) ?></td>
                    <td>$<?= e(number_format((float) $p['precio'], 0)) ?></td>
                    <td><?= $p['existencias'] !== null ? e($p['existencias']) : '-' ?></td>
                    <td><?= e($p['estado']) ?></td>
                    <td>
                        <a href="editar.php?id_item=<?= e($p['id_item']) ?>" class="btn">Editar</a>
                        <?php if ($p['tipo'] === 'Producto'): ?>
                            <a href="ajuste.php?id_item=<?= e($p['id_item']) ?>" class="btn">Ajustar</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($productos)): ?>
                <tr><td colspan="6">Todavía no hay productos ni servicios registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>