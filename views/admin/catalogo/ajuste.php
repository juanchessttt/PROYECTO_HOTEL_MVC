<?php
/** Variables esperadas: $item (array), $error (string|null) */
$titulo = 'Ajuste de Inventario';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Ajuste de Inventario</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <p><strong>Producto:</strong> <?= e($item['nombre']) ?></p>
        <p><strong>Existencias actuales:</strong> <?= e($item['existencias']) ?></p>

        <form method="POST" action="insertar_ajuste.php">
            <?= csrf_field() ?>
            <input type="hidden" name="id_item" value="<?= e($item['id_item']) ?>">

            <label for="cantidad_nueva">Cantidad Nueva (correcta)</label>
            <input type="number" id="cantidad_nueva" name="cantidad_nueva" min="0" required>

            <label for="motivo">Motivo del Ajuste</label>
            <input type="text" id="motivo" name="motivo" required placeholder="Ej: producto dañado, conteo físico">

            <button type="submit" class="btn">Registrar Ajuste</button>
            <a href="listar.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>