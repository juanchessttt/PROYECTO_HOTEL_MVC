<?php
/** Variables esperadas: $item (array|null), $error (string|null), $accion (string) */
$esEdicion = $item !== null;
$titulo = $esEdicion ? 'Editar Ítem de Inventario' : 'Nuevo Ítem de Inventario';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1><?= e($titulo) ?></h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="<?= e($accion) ?>">
            <?= csrf_field() ?>

            <label for="nombre">Nombre del ítem</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($item['nombre'] ?? '') ?>" required>

            <label for="referencia">Referencia</label>
            <input type="text" id="referencia" name="referencia" value="<?= e($item['referencia'] ?? '') ?>">

            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <option value="Disponible" <?= ($item['estado'] ?? '') === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="En uso" <?= ($item['estado'] ?? '') === 'En uso' ? 'selected' : '' ?>>En uso</option>
                <option value="Dañado" <?= ($item['estado'] ?? '') === 'Dañado' ? 'selected' : '' ?>>Dañado</option>
            </select>

            <button type="submit" class="btn"><?= $esEdicion ? 'Guardar Cambios' : 'Guardar Ítem' ?></button>
            <a href="listar.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
