<?php
/** Variables esperadas: $ajustes (array) */
$titulo = 'Ajustes de Inventario';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Ajustes de Inventario</h1></header>

    <nav class="page-header">
        <a href="listar.php" class="btn-warning">Volver a Contabilidad</a>
    </nav>

    <table>
        <thead>
            <tr>
                <th>Fecha</th><th>Producto</th><th>Cant. Anterior</th><th>Cant. Nueva</th>
                <th>Diferencia</th><th>Costo Ref.</th><th>Motivo</th><th>Registrado por</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ajustes as $a): ?>
                <?php $diferencia = (int) $a['cantidad_nueva'] - (int) $a['cantidad_anterior']; ?>
                <tr>
                    <td><?= e($a['fecha']) ?></td>
                    <td><?= e($a['nombre_producto']) ?></td>
                    <td><?= e($a['cantidad_anterior']) ?></td>
                    <td><?= e($a['cantidad_nueva']) ?></td>
                    <td><?= $diferencia >= 0 ? '+' . e($diferencia) : e($diferencia) ?></td>
                    <td><?= $a['costo_unitario_referencia'] !== null ? '$' . e(number_format((float) $a['costo_unitario_referencia'], 0)) : '-' ?></td>
                    <td><?= e($a['motivo']) ?></td>
                    <td><?= e($a['nombres']) ?> <?= e($a['apellidos']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($ajustes)): ?>
                <tr><td colspan="8">Todavía no hay ajustes de inventario registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>