<?php
/** Variables esperadas: $error (string|null) */
$titulo = 'Registrar Salida';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Registrar Salida</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="insertar_salida.php">
            <?= csrf_field() ?>

            <label>Tipo de Salida:</label>
            <select name="subtipo" id="subtipo" onchange="toggleSubtipo(this.value)" required>
                <option value="producto">Compra de Productos</option>
                <option value="gasto">Pago de Gasto</option>
            </select>

            <div id="camposProducto">
                <label for="id_item">Producto</label>
                <select id="id_item" name="id_item">
                    <option value="">-- Selecciona un producto --</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?= e($p['id_item']) ?>"><?= e($p['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" min="1">

                <label for="costo_unitario">Costo Unitario</label>
                <input type="number" id="costo_unitario" name="costo_unitario" min="0" step="100">
            </div>

            <div id="camposGasto" style="display:none;">
                <label for="monto">Monto Total</label>
                <input type="number" id="monto" name="monto" min="0" step="1000">
            </div>

            <label for="metodo_pago">Método de Pago</label>
            <select id="metodo_pago" name="metodo_pago" required>
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia</option>
            </select>
            
            <div id="campoConcepto" style="display:none;">
            <label for="concepto" id="labelConcepto">Concepto</label>
            <input type="text" id="concepto" name="concepto">
            </div>

            <button type="submit" class="btn">Registrar Salida</button>
            <a href="panel.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>

<script>
    function toggleSubtipo(valor) {
        document.getElementById('camposProducto').style.display = (valor === 'producto') ? 'block' : 'none';
        document.getElementById('camposGasto').style.display = (valor === 'gasto') ? 'block' : 'none';
        document.getElementById('campoConcepto').style.display = (valor === 'gasto') ? 'block' : 'none';
    }
</script>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>