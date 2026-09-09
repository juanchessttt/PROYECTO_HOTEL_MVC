<?php
/** Variables esperadas: $turnos (array) */
$titulo = 'Historial de Turnos';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Historial de Turnos</h1></header>

    <nav class="page-header">
        <a href="listar.php" class="btn-warning">Volver a Contabilidad</a>
    </nav>

    <table>
        <thead>
            <tr>
                <th>Recepcionista</th><th>Apertura</th><th>Cierre</th><th>Estado</th>
                <th>Base Efectivo</th><th>Base Transferencia</th>
                <th>Saldo Efectivo</th><th>Saldo Transferencia</th><th>Saldo Total</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($turnos as $t): ?>
                <tr>
                    <td><?= e($t['nombres']) ?> <?= e($t['apellidos']) ?></td>
                    <td><?= e($t['fecha_apertura']) ?></td>
                    <td><?= $t['fecha_cierre'] !== null ? e($t['fecha_cierre']) : '-' ?></td>
                    <td><?= e($t['estado']) ?></td>
                    <td>$<?= e(number_format((float) $t['base_efectivo'], 0)) ?></td>
                    <td>$<?= e(number_format((float) $t['base_transferencia'], 0)) ?></td>
                    <td>$<?= e(number_format($t['saldo_efectivo'], 0)) ?></td>
                    <td>$<?= e(number_format($t['saldo_transferencia'], 0)) ?></td>
                    <td>$<?= e(number_format($t['saldo_total'], 0)) ?></td>
                    <td><?= $t['observaciones_cierre'] !== null ? e($t['observaciones_cierre']) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($turnos)): ?>
                <tr><td colspan="10">Todavía no hay turnos registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>