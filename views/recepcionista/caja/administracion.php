<?php
/** Variables esperadas: $error (string|null) */
$titulo = 'Movimiento de Administración';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Movimiento de Administración</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="insertar_administracion.php">
            <?= csrf_field() ?>

            <label for="sentido">Tipo de Movimiento</label>
            <select id="sentido" name="sentido" required>
                <option value="Entrada">El Admin deja más base (Entrada)</option>
                <option value="Salida">El Admin retira dinero (Salida)</option>
            </select>

            <label for="metodo_pago">Método</label>
            <select id="metodo_pago" name="metodo_pago" required>
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia</option>
            </select>

            <label for="concepto">Concepto / Observación</label>
            <input type="text" id="concepto" name="concepto" required>

            <label for="monto">Monto</label>
            <input type="number" id="monto" name="monto" min="0" step="1000" required>

            <button type="submit" class="btn">Registrar Movimiento</button>
            <a href="panel.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>