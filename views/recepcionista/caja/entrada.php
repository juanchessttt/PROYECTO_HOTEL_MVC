<?php
/** Variables esperadas: $error (string|null), $productos (array) */
$titulo = 'Registrar Entrada';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Registrar Entrada</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="insertar_entrada.php">
            <?= csrf_field() ?>

            <label>Tipo de Entrada:</label>
            <select name="subtipo" id="subtipo" onchange="toggleSubtipo(this.value)" required>
                <option value="producto">Venta de Producto</option>
                <option value="servicio">Venta de Servicio</option>
                <option value="hospedaje">Pago de Hospedaje</option>
            </select>

            <div id="camposProducto">
                <label for="id_item">Producto</label>
                <select id="id_item" name="id_item">
                    <option value="">-- Selecciona un producto --</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?= e($p['id_item']) ?>"><?= e($p['nombre']) ?> ($<?= e(number_format((float) $p['precio'], 0)) ?>)</option>
                    <?php endforeach; ?>
                </select>

                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" min="1">
            </div>

            <div id="camposServicio" style="display:none;">
                <label for="id_item_servicio">Servicio</label>
                <select id="id_item_servicio" name="id_item_servicio">
                    <option value="">-- Selecciona un servicio --</option>
                    <?php foreach ($servicios as $s): ?>
                        <option value="<?= e($s['id_item']) ?>"><?= e($s['nombre']) ?> ($<?= e(number_format((float) $s['precio'], 0)) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div id="camposHospedaje" style="display:none;">
                <label for="id_hospedaje">Hospedaje</label>
                <select id="id_hospedaje" name="id_hospedaje">
                    <option value="">-- Selecciona un hospedaje --</option>
                    <?php foreach ($hospedajes as $h): ?>
                        <option value="<?= e($h['id_hospedaje']) ?>">
                            <?= e($h['nombres']) ?> <?= e($h['apellidos']) ?> — Saldo pendiente: $<?= e(number_format($h['saldo_pendiente'], 0)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="monto">Monto a Pagar</label>
                <input type="number" id="monto" name="monto" min="0" step="1000">
            </div>

            <label for="metodo_pago">Método de Pago</label>
            <select id="metodo_pago" name="metodo_pago" required>
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia</option>
            </select>

            <button type="submit" class="btn">Registrar Entrada</button>
            <a href="panel.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>

<script>
    function toggleSubtipo(valor) {
        document.getElementById('camposProducto').style.display = (valor === 'producto') ? 'block' : 'none';
        document.getElementById('camposServicio').style.display = (valor === 'servicio') ? 'block' : 'none';
        document.getElementById('camposHospedaje').style.display = (valor === 'hospedaje') ? 'block' : 'none';
    }
</script>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>