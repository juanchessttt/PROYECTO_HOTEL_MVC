<?php
/** Variables esperadas: $turno (array), $saldos (array), $movimientos (array) */
$titulo = 'Panel de Caja';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Panel de Caja</h1></header>

    <p>Turno abierto desde: <strong><?= e($turno['fecha_apertura']) ?></strong></p>

    <div class="saldos-caja">
        <div class="saldo-item">
            <label>Efectivo</label>
            <p>$<?= e(number_format($saldos['efectivo'], 0)) ?></p>
        </div>
        <div class="saldo-item">
            <label>Transferencias</label>
            <p>$<?= e(number_format($saldos['transferencia'], 0)) ?></p>
        </div>
        <div class="saldo-item">
            <label>Saldo Total</label>
            <p>$<?= e(number_format($saldos['saldo'], 0)) ?></p>
        </div>
    </div>

    <nav class="page-header">
        <a href="entrada.php" class="btn">Registrar Entrada</a>
        <a href="salida.php" class="btn">Registrar Salida</a>
        <a href="administracion.php" class="btn-warning">Movimiento de Administración</a>
    </nav>

    <table>
        <thead>
            <tr><th>Fecha</th><th>Tipo</th><th>Método</th><th>Concepto</th><th>Sentido</th><th>Monto</th></tr>
        </thead>
        <tbody>
        <?php foreach ($movimientos as $m): ?>
            <tr>
                <td><?= e($m['fecha']) ?></td>
                <td><?= e($m['tipo']) ?></td>
                <td><?= e($m['metodo_pago']) ?></td>
                <td><?= e($m['concepto']) ?></td>
                <td><?= e($m['sentido']) ?></td>
                <td>$<?= e(number_format((float) $m['monto'], 0)) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($movimientos)): ?>
            <tr><td colspan="6">Todavía no hay movimientos en este turno.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="form-container">
        <h3>Cerrar Turno</h3>
        <form method="POST" action="cerrar.php"
              onsubmit="return confirm('¿Confirmas el cierre del turno? Esta acción no se puede deshacer.');">
            <?= csrf_field() ?>
            <input type="hidden" name="id_turno" value="<?= e($turno['id_turno']) ?>">

            <label for="observaciones">Observaciones (opcional, ej. diferencias de caja)</label>
            <input type="text" id="observaciones" name="observaciones">

            <button type="submit" class="btn-warning">Cerrar Turno</button>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>