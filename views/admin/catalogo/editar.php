<?php
/** Variables esperadas: $item (array), $error (string|null) */
$titulo = 'Editar Producto/Servicio';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Editar Producto/Servicio</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <p><strong>Tipo:</strong> <?= e($item['tipo']) ?></p>

        <form method="POST" action="insertar_editar.php">
            <?= csrf_field() ?>
            <input type="hidden" name="id_item" value="<?= e($item['id_item']) ?>">

            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($item['nombre']) ?>" required>

            <label for="precio">Precio</label>
            <input type="number" id="precio" name="precio" min="0" step="100" value="<?= e($item['precio']) ?>" required>

            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <option value="Activo" <?= $item['estado'] === 'Activo' ? 'selected' : '' ?>>Activo</option>
                <option value="Inactivo" <?= $item['estado'] === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
            </select>

            <button type="submit" class="btn">Guardar Cambios</button>
            <a href="listar.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>