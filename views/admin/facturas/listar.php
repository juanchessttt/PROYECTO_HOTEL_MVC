<?php
/** Variables esperadas: $facturas */
$titulo = 'Facturación';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header">
        <h1>Facturación</h1>
        <nav><a href="nueva.php" class="btn">Generar Nueva Factura</a></nav>
    </header>

    <table>
        <thead>
            <tr><th>ID</th><th>Huésped</th><th>Fechas</th><th>Valor Total</th><th>Emisión</th><th>Estado</th><th>Observaciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($facturas as $f): ?>
            <tr>
                <td><?= e($f['id_factura']) ?></td>
                <td><?= e(trim(($f['nombres'] ?? '') . ' ' . ($f['apellidos'] ?? '')) ?: $f['nombre_huesped']) ?></td>
                <td><?= e($f['dia_entrada']) ?> a <?= e($f['dia_salida']) ?></td>
                <td>$<?= e(number_format((float) $f['valor_total'], 2)) ?></td>
                <td><?= e($f['fecha_emision']) ?></td>
                <td>
                    <form method="POST" action="actualizar_estado.php" class="estado-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_factura" value="<?= e($f['id_factura']) ?>">
                        <select name="estado">
                            <option value="Pendiente" <?= $f['estado'] === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="Pagada" <?= $f['estado'] === 'Pagada' ? 'selected' : '' ?>>Pagada</option>
                            <option value="Anulada" <?= $f['estado'] === 'Anulada' ? 'selected' : '' ?>>Anulada</option>
                        </select>
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
                <td><?= e($f['observaciones']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($facturas)): ?>
            <tr><td colspan="7">Aún no se han generado facturas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
