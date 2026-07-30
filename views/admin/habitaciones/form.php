<?php
/** Variables esperadas: $habitacion (array|null), $error (string|null), $accion (string) */
$esEdicion = $habitacion !== null;
$titulo = $esEdicion ? 'Editar Habitación' : 'Nueva Habitación';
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

            <label for="habitacion">Número / Nombre de Habitación</label>
            <input type="text" id="habitacion" name="habitacion" value="<?= e($habitacion['habitacion'] ?? '') ?>" required>

            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <option value="Disponible" <?= ($habitacion['estado'] ?? '') === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="Ocupada" <?= ($habitacion['estado'] ?? '') === 'Ocupada' ? 'selected' : '' ?>>Ocupada</option>
                <option value="Sin pago" <?= ($habitacion['estado'] ??'') === 'Sin pago' ? 'selected' : '' ?>>Sin pago</option>
                <option value="Fuera de servicio" <?= ($habitacion['estado'] ?? '') === 'Fuera de servicio' ? 'selected' : '' ?>>Fuera de servicio</option>
            </select>
            <label for="precio_noche">Precio por noche (COP)</label>
            <input type="number" id="precio_noche" name="precio_noche" min="0" step="1000" value="<?= e($habitacion['precio_noche'] ?? '0') ?>" required>

            <button type="submit" class="btn"><?= $esEdicion ? 'Guardar Cambios' : 'Guardar Habitación' ?></button>
            <a href="listar.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
