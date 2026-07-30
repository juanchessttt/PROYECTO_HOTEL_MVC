<?php
/** Variables esperadas: $error (string|null), $cerrado (bool) */
$titulo = 'Abrir Turno de Caja';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Abrir Turno de Caja</h1></header>

    <?php if (!empty($cerrado)): ?>
        <p class="alerta-exito">El turno anterior se cerró correctamente.</p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="abrir.php">
            <?= csrf_field() ?>

            <label for="base_efectivo">Base en Efectivo</label>
            <input type="number" id="base_efectivo" name="base_efectivo" min="0" step="1000" value="0" required>

            <label for="base_transferencia">Base en Transferencia</label>
            <input type="number" id="base_transferencia" name="base_transferencia" min="0" step="1000" value="0" required>

            <button type="submit" class="btn">Abrir Turno</button>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>