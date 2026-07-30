<?php
/** Variables esperadas: $reservas (candidatas a facturar), $error (string|null) */
$titulo = 'Generar Factura';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Generar Factura</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <?php if (empty($reservas)): ?>
            <p>No hay reservas confirmadas o convertidas listas para facturar.</p>
        <?php else: ?>
            <form method="POST" action="insertar.php">
                <?= csrf_field() ?>

                <label for="id_reserva">Reserva</label>
                <select id="id_reserva" name="id_reserva" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($reservas as $r): ?>
                        <option value="<?= e($r['id_reserva']) ?>">
                            #<?= e($r['id_reserva']) ?> —
                            <?= e(trim(($r['nombres'] ?? '') . ' ' . ($r['apellidos'] ?? '')) ?: $r['nombre_huesped']) ?>
                            (<?= e($r['dia_entrada']) ?> a <?= e($r['dia_salida']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="valor_total">Valor Total</label>
                <input type="number" id="valor_total" name="valor_total" min="0" step="0.01" required>

                <label for="observaciones">Observaciones</label>
                <input type="text" id="observaciones" name="observaciones" placeholder="Opcional">

                <button type="submit" class="btn">Generar Factura</button>
                <a href="listar.php" class="btn-warning">Cancelar</a>
            </form>
        <?php endif; ?>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
