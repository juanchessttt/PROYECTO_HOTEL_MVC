<?php
/** Variables esperadas: $hospedajes */
$titulo = 'Hospedajes Activos';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header">
        <h1>Hospedajes Activos</h1>
        <nav><a href="elegir_fechas.php" class="btn">Nuevo Hospedaje Directo</a></nav>
    </header>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Huésped</th><th>Teléfono</th>
                <th>Check-in</th><th>Check-out Estimado</th><th>Valor Total</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($hospedajes as $hos): ?>
            <tr>
                <td><?= e($hos['id_hospedaje']) ?></td>
                <td><?= e($hos['nombres'] . ' ' . $hos['apellidos']) ?></td>
                <td><?= e($hos['telefono']) ?></td>
                <td><?= e($hos['checkin']) ?></td>
                <td><?= e($hos['checkout_estimado']) ?></td>
                <td>$<?= e(number_format((float) $hos['valor_total'], 0)) ?></td>
                <td>
                    <form method="POST" action="checkout.php" class="estado-form"
                          onsubmit="return confirm('¿Confirmas el checkout de este hospedaje?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_hospedaje" value="<?= e($hos['id_hospedaje']) ?>">
                        <button type="submit">Hacer Checkout</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($hospedajes)): ?>
            <tr><td colspan="7">No hay hospedajes activos en este momento.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>