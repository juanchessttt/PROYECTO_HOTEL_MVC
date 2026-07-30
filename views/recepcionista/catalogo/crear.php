<?php
/** Variables esperadas: $error (string|null) */
$titulo = 'Crear Producto';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Crear Producto</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="insertar.php">
            <?= csrf_field() ?>

            <label for="nombre">Nombre del Producto</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="precio">Precio de Venta</label>
            <input type="number" id="precio" name="precio" min="0" step="100" required>

            <button type="submit" class="btn">Crear Producto</button>
            <a href="listar.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>