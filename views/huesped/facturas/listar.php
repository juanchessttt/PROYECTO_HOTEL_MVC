<?php
/** Variables esperadas: $facturas */
$titulo = 'Mis Facturas';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_huesped.php';
?>
<main>
    <header class="page-header"><h1>Mis Facturas</h1></header>

    <table>
        <thead>
            <tr><th>ID</th><th>Estadía</th><th>Valor Total</th><th>Fecha de Emisión</th><th>Estado</th><th>Observaciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($facturas as $f): ?>
            <tr>
                <td><?= e($f['id_factura']) ?></td>
                <td><?= e($f['dia_entrada']) ?> a <?= e($f['dia_salida']) ?></td>
                <td>$<?= e(number_format((float) $f['valor_total'], 2)) ?></td>
                <td><?= e($f['fecha_emision']) ?></td>
                <td><?= e($f['estado']) ?></td>
                <td><?= e($f['observaciones']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($facturas)): ?>
            <tr><td colspan="6">Aún no tienes facturas generadas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
